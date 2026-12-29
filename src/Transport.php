<?php

declare(strict_types=1);

namespace Easner;

/** @internal Sends every call, and tries again when that is safe. */
final class Transport
{
    private const BASE_DELAY = 0.5;
    private const MAX_DELAY = 8.0;
    /** A longer Retry-After is thrown, not waited for: a request should not hang for minutes. */
    private const MAX_RETRY_AFTER = 60.0;

    /** @param \Closure(float): void $sleep */
    public function __construct(
        #[\SensitiveParameter] private readonly string $apiKey,
        private readonly string $baseUrl,
        private readonly float $timeout,
        private readonly int $maxRetries,
        private readonly HttpClient $http,
        private readonly \Closure $sleep,
    ) {
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     */
    public function call(
        string $method,
        string $path,
        ?string $id = null,
        array $query = [],
        ?array $body = null,
        bool $idempotent = false,
        ?string $idempotencyKey = null,
        bool $needsKey = false,
        bool $authenticated = true,
    ): EasnerObject {
        [$value, $meta] = $this->send($method, $path, $id, $query, $body, $idempotent, $idempotencyKey, $needsKey, $authenticated);
        return EasnerObject::answer($value, $meta);
    }

    /** @param array<string, mixed> $query */
    public function list(string $method, string $path, array $query = []): ListObject
    {
        [$value, $meta] = $this->send($method, $path, query: $query);
        $filters = array_diff_key($query, ['starting_after' => true, 'ending_before' => true]);
        return ListObject::answer($value, $meta)->withNext(
            fn (string $after): ListObject => $this->list($method, $path, [...$filters, 'starting_after' => $after]),
        );
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     * @return array{\stdClass, ResponseMeta}
     */
    private function send(
        string $method,
        string $path,
        ?string $id = null,
        array $query = [],
        ?array $body = null,
        bool $idempotent = false,
        ?string $idempotencyKey = null,
        bool $needsKey = false,
        bool $authenticated = true,
    ): array {
        if (str_contains($path, '{id}')) {
            if ($id === null || $id === '') {
                throw new \InvalidArgumentException('id is required');
            }
            $path = str_replace('{id}', rawurlencode($id), $path);
        }
        $given = [];
        foreach ($query as $name => $value) {
            if ($value !== null) {
                $given[$name] = is_bool($value) ? ($value ? 'true' : 'false') : (string) $value;
            }
        }
        $url = $this->baseUrl . $path . ($given ? '?' . http_build_query($given) : '');

        $idempotencyKey = $idempotencyKey !== null && trim($idempotencyKey) !== '' ? $idempotencyKey : null;
        if ($needsKey && $idempotencyKey === null) {
            throw new \InvalidArgumentException('This call needs your own idempotency key, so a repeat never pays twice');
        }
        $key = $idempotent ? ($idempotencyKey ?? self::uuid()) : null;
        // Reading is always safe to repeat. A POST is repeated only when the server answers the same key without doing it twice.
        $retryable = $method === 'GET' || $idempotent;

        $headers = ['Accept' => 'application/json', 'User-Agent' => 'easner-php/' . Easner::VERSION];
        if ($authenticated) {
            $headers['Authorization'] = 'Bearer ' . $this->apiKey;
        }
        if ($key !== null) {
            $headers['Idempotency-Key'] = $key;
        }
        $payload = null;
        if ($body !== null) {
            $payload = json_encode((object) $body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
            $headers['Content-Type'] = 'application/json';
        }

        for ($retries = 0; ; ) {
            try {
                $response = $this->http->send($method, $url, $headers, $payload, $this->timeout);
            } catch (ConnectionException $cause) {
                // It may or may not have reached Easner, so only a call that is safe to repeat is sent again.
                if ($retryable && $retries < $this->maxRetries) {
                    ($this->sleep)(self::backoff(++$retries));
                    continue;
                }
                throw new EasnerException($cause->getMessage(), 'connection_error', 'connection_error', new ResponseMeta(0, $key, null, $retries), previous: $cause);
            }

            $meta = new ResponseMeta($response->status, $key, $response->headers['request-id'] ?? $response->headers['x-request-id'] ?? null, $retries);
            $parsed = json_decode($response->body);
            if ($response->status >= 200 && $response->status < 300) {
                return $parsed instanceof \stdClass ? [$parsed, $meta] : throw self::unexpected($meta);
            }

            $retryAfter = self::retryAfter($response->headers['retry-after'] ?? null);
            $error = self::error($parsed, $meta, $retryAfter);
            $transient = $response->status === 429 || $response->status >= 500 || $error->errorCode === 'idempotency_in_progress';
            $tooLong = $retryAfter !== null && $retryAfter > self::MAX_RETRY_AFTER;
            if ($retryable && $transient && !$tooLong && $retries < $this->maxRetries) {
                $retries++;
                ($this->sleep)($retryAfter ?? self::backoff($retries));
                continue;
            }
            throw $error;
        }
    }

    private static function error(mixed $parsed, ResponseMeta $meta, ?float $retryAfter): EasnerException
    {
        $error = $parsed instanceof \stdClass ? ($parsed->error ?? null) : null;
        if (!$error instanceof \stdClass || !is_string($error->code ?? null) || $error->code === '') {
            return self::unexpected($meta, $retryAfter);
        }
        $fields = null;
        if (is_array($error->fields ?? null)) {
            $fields = [];
            foreach ($error->fields as $field) {
                if (is_string($field->name ?? null) && is_string($field->message ?? null)) {
                    $fields[] = ['name' => $field->name, 'message' => $field->message];
                }
            }
        }
        $type = is_string($error->type ?? null) && $error->type !== '' ? $error->type : match (true) {
            $meta->status === 401 => 'authentication',
            $meta->status === 403 => 'permission',
            $meta->status === 404 => 'not_found',
            $meta->status === 429 => 'rate_limit',
            $meta->status >= 500 => 'api_error',
            default => 'invalid_request',
        };
        $message = is_string($error->message ?? null) && $error->message !== '' ? $error->message : "Request failed with status {$meta->status}";
        return new EasnerException($message, $type, $error->code, $meta, $fields, $retryAfter);
    }

    private static function unexpected(ResponseMeta $meta, ?float $retryAfter = null): EasnerException
    {
        return new EasnerException("Easner returned an unexpected response (HTTP {$meta->status}).", 'api_error', 'unexpected_response', $meta, null, $retryAfter);
    }

    /** Seconds, from a number or an HTTP date. Null when absent or unreadable. */
    private static function retryAfter(?string $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (preg_match('/^\d+(\.\d+)?$/', $value)) {
            return (float) $value;
        }
        $at = strtotime($value);
        return $at === false ? null : max(0.0, (float) ($at - time()));
    }

    private static function backoff(int $attempt): float
    {
        $longest = min(self::MAX_DELAY, self::BASE_DELAY * 2 ** ($attempt - 1));
        return $longest / 2 + (random_int(0, 1000) / 1000) * $longest / 2;
    }

    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}

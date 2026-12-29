<?php

declare(strict_types=1);

namespace Easner;

final class CurlHttpClient implements HttpClient
{
    private ?\CurlHandle $handle = null;

    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): HttpResponse
    {
        // One handle, so calls after the first reuse the connection.
        $curl = $this->handle ??= curl_init();
        curl_reset($curl);
        $answered = [];
        $lines = [];
        foreach ($headers as $name => $value) {
            $lines[] = $name . ': ' . $value;
        }
        $options = [
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $lines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT_MS => (int) ceil($timeout * 1000),
            CURLOPT_HEADERFUNCTION => static function ($_, string $line) use (&$answered): int {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $answered[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return strlen($line);
            },
        ];
        if ($body !== null) {
            $options[CURLOPT_POSTFIELDS] = $body;
        } elseif ($method === 'POST') {
            $options[CURLOPT_POSTFIELDS] = '';
        }
        curl_setopt_array($curl, $options);
        $text = curl_exec($curl);
        if (!is_string($text)) {
            throw new ConnectionException(
                curl_errno($curl) === CURLE_OPERATION_TIMEDOUT
                    ? "Request timed out after {$timeout} seconds."
                    : 'Could not reach Easner: ' . curl_error($curl),
            );
        }
        return new HttpResponse((int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE), $answered, $text);
    }
}

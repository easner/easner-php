<?php

declare(strict_types=1);

namespace Easner;

/** Every failed call throws this. $errorCode says what went wrong: https://docs.easner.com/errors */
final class EasnerException extends \RuntimeException
{
    public readonly int $status;

    /**
     * @param list<array{name: string, message: string}>|null $fields Each value that is wrong.
     * @param float|null $retryAfter Seconds to wait before trying again, when Easner says.
     */
    public function __construct(
        string $message,
        public readonly string $errorType,
        public readonly string $errorCode,
        public readonly ResponseMeta $meta,
        public readonly ?array $fields = null,
        public readonly ?float $retryAfter = null,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $meta->status, $previous);
        $this->status = $meta->status;
    }
}

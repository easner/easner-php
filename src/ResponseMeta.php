<?php

declare(strict_types=1);

namespace Easner;

/** What happened to a request: its status, the ids to quote to support, and how often it was sent again. */
final class ResponseMeta
{
    public function __construct(
        /** HTTP status. 0 when no answer arrived. */
        public readonly int $status,
        /** The Idempotency-Key that was sent, or null. */
        public readonly ?string $idempotencyKey,
        public readonly ?string $requestId,
        public readonly int $retries,
    ) {
    }
}

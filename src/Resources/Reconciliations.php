<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class Reconciliations
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Check your ledger against Easner's. Scope: `payees.read`.
     *
     * @param array{complete?: bool, payees: list<array{reference?: string, payee?: string, owed: int}>} $params
     *   - complete: True when `payees` is your whole ledger.
     *   - payees: The people in your ledger, 1 to 5,000. List each person once.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/reconciliations', body: $params);
    }
}

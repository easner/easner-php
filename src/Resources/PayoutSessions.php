<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class PayoutSessions
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Create a payout session. Scope: `payouts.write`.
     *
     * @param array{payee: mixed, source: 'payee_balance'|'platform_balance', amount?: int} $params
     *   - payee: A payee id or { reference, email, name, country }.
     *   - source: `payee_balance` pays from what you credited. `platform_balance` pays an amount you pass, with no credit needed.
     *   - amount: Whole cents. Required when source is platform_balance.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/payout_sessions', body: $params);
    }
}

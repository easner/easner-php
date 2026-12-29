<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class TestHelpers
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Fund the test balance. Scope: `payees.write`.
     *
     * @param array{amount: int} $params
     *   - amount: Whole cents.
     *
     * @throws \Easner\EasnerException
     */
    public function fundBalance(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/test/fund', body: $params);
    }

    /**
     * Settle test payouts. Scope: `payees.write`.
     *
     * @throws \Easner\EasnerException
     */
    public function settlePayouts(): EasnerObject
    {
        return $this->transport->call('POST', '/test/settle');
    }

    /**
     * Approve a test link. Scope: `payees.write`.
     *
     * @throws \Easner\EasnerException
     */
    public function approveLink(string $id): EasnerObject
    {
        return $this->transport->call('POST', '/test/payees/{id}/approve_link', id: $id);
    }

    /**
     * Unlink a test payee. Scope: `payees.write`.
     *
     * @throws \Easner\EasnerException
     */
    public function unlinkPayee(string $id): EasnerObject
    {
        return $this->transport->call('POST', '/test/payees/{id}/unlink', id: $id);
    }
}

<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Payouts
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List payouts. Scope: `payees.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string, payee?: string} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *   - payee: A payee id (`pye_…`). Keeps only that payee.
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/payouts', query: $params);
    }

    /**
     * Create a payout. Scope: `payouts.write`.
     *
     * @param array{payee: string, amount: int, source: 'payee_balance'|'platform_balance', income_type?: 'royalties'|'services'|'other_income'} $params
     *   - payee: The payee to pay, starting `pye_`. They must have connected an Easner account.
     *   - amount: Whole cents, USD.
     *   - source: `payee_balance` pays from what you credited. `platform_balance` pays an amount you pass, with no credit needed.
     *   - income_type: What kind of income it is, for tax: `royalties`, `services` or `other_income`. Leave it out to use the payee's default.
     * @param string $idempotencyKey Your own key for this payment run. Use the same one if you send it again.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, string $idempotencyKey): EasnerObject
    {
        return $this->transport->call('POST', '/payouts', body: $params, idempotent: true, idempotencyKey: $idempotencyKey, needsKey: true);
    }

    /**
     * Pay many payees. Scope: `payouts.write`.
     *
     * @param array{count: int, total: int, payouts: list<array{payee: string, amount: int, source: 'payee_balance'|'platform_balance', income_type?: 'royalties'|'services'|'other_income'}>} $params
     *   - count: The number of payouts sent. Must match.
     *   - total: The sum of every `amount`, in cents. Must match.
     *   - payouts: The payouts to make, 1 to 1,000. Each one succeeds or fails on its own.
     * @param string $idempotencyKey Your own key for this payment run. Use the same one if you send it again.
     *
     * @throws \Easner\EasnerException
     */
    public function createBatch(array $params, string $idempotencyKey): EasnerObject
    {
        return $this->transport->call('POST', '/payouts/batch', body: $params, idempotent: true, idempotencyKey: $idempotencyKey, needsKey: true);
    }

    /**
     * Retrieve a payout. Scope: `payees.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/payouts/{id}', id: $id);
    }

    /**
     * Retrieve payout limits. Scope: `payees.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function limits(): EasnerObject
    {
        return $this->transport->call('GET', '/payout_limits');
    }
}

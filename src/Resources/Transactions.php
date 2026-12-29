<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Transactions
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List transactions. Scope: `accounts.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{account?: string, customer?: string, type?: 'transfer'|'deposit'|'onramp'|'chain'|'checkout', direction?: 'in'|'out', limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string} $params
     *   - account: Only this account's activity (`acct_…`).
     *   - customer: Only this customer's activity (`cus_…`).
     *   - type: Only this type of movement.
     *   - direction: Only money coming in (`in`) or going out (`out`).
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/transactions', query: $params);
    }

    /**
     * Retrieve a transaction. Scope: `accounts.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/transactions/{id}', id: $id);
    }
}

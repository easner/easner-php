<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Accounts
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List accounts. Scope: `accounts.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string, customer?: string} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *   - customer: A banking customer id (`cus_`).
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/accounts', query: $params);
    }

    /**
     * Create an account. Scope: `accounts.write`.
     *
     * @param array{currency: string, customer: string} $params
     *   - currency: A 3 to 5 letter code, for example USD, EUR or USDC.
     *   - customer: A banking customer id (`cus_`) in this mode.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/accounts', body: $params);
    }

    /**
     * Retrieve an account. Scope: `accounts.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/accounts/{id}', id: $id);
    }

    /**
     * Retrieve deposit instructions. Scope: `accounts.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function depositInstructions(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/accounts/{id}/deposit_instructions', id: $id);
    }

    /**
     * List deposit addresses. Scope: `accounts.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function depositAddresses(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/accounts/{id}/deposit_addresses', id: $id);
    }

    /**
     * Create a card onramp session. Scope: `accounts.write`.
     *
     * @param array{amount: int, currency?: string, return_url?: string} $params
     *   - amount: Amount in cents, above zero.
     *   - currency: Defaults to the account currency.
     *   - return_url: Where the customer returns after the hosted page. Must be a full https address.
     *
     * @throws \Easner\EasnerException
     */
    public function createOnrampSession(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/accounts/{id}/onramp_sessions', id: $id, body: $params);
    }
}

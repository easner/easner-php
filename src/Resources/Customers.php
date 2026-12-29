<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Customers
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List customers. Scope: `accounts.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string} $params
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
        return $this->transport->list('GET', '/customers', query: $params);
    }

    /**
     * Create a customer. Scope: `accounts.write`.
     *
     * @param array{type?: 'individual'|'business', email?: string, name?: string, external_id?: string} $params
     *   - type: A person goes through KYC and a company through KYB, and the two can be offered different corridors. Fixed after create.
     *   - email: Lower-cased on save. Starts the wallet owner.
     *   - name: The customer's full name, or the company's name. It is used for verification and on test bank details.
     *   - external_id: Your own id for the customer, like `user_42`. It does not have to be unique.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params = []): EasnerObject
    {
        return $this->transport->call('POST', '/customers', body: $params);
    }

    /**
     * Retrieve a customer. Scope: `accounts.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/customers/{id}', id: $id);
    }

    /**
     * Start customer verification. Scope: `accounts.write`.
     *
     * @param array{return_url?: string} $params
     *   - return_url: Where the customer returns after verification. Must be a full https address (http is allowed for localhost).
     *
     * @throws \Easner\EasnerException
     */
    public function startVerification(string $id, array $params = []): EasnerObject
    {
        return $this->transport->call('POST', '/customers/{id}/verification', id: $id, body: $params);
    }
}

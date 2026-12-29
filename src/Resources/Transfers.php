<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Transfers
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List transfers. Scope: `accounts.read`. Loop over autoPagingIterator() to walk every page.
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
        return $this->transport->list('GET', '/transfers', query: $params);
    }

    /**
     * Create a transfer. Scope: `transfers.write`.
     *
     * @param array{quote?: string, source?: string, destination?: string, amount?: int, currency?: string, authorization?: 'email'|'session'} $params
     *   - quote: A quote id (`qt_`). With a quote, the amount and currency come from it.
     *   - source: The source account id (`acct_`).
     *   - destination: The destination id (`dest_`).
     *   - amount: Amount in cents. Needed without a quote.
     *   - currency: The currency to send, which must match the source account. Defaults to `USD`, and a quote sets its own.
     *   - authorization: How the customer reaches the authorize step in live. `email` (default): Easner emails them a link. `session`: no link is emailed, and you open the step in your own app with `POST /v1/transfers/:id/authorization_sessions`.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/transfers', body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Retrieve a transfer. Scope: `accounts.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/transfers/{id}', id: $id);
    }

    /**
     * Confirm a transfer.
     *
     * @param array{client_secret?: string, code?: string} $params
     *   - client_secret: The transfer authorize secret (`easner_ta_…`), when not sent as the bearer.
     *   - code: The 6-digit code emailed to the customer. Needed in live, not in test.
     *
     * @throws \Easner\EasnerException
     */
    public function confirm(string $id, array $params = []): EasnerObject
    {
        return $this->transport->call('POST', '/transfers/{id}/confirm', id: $id, body: $params, authenticated: false);
    }

    /**
     * Email the customer an authorization code.
     *
     * @param array{client_secret?: string} $params
     *   - client_secret: The transfer authorize secret (`easner_ta_…`), when not sent as the bearer.
     *
     * @throws \Easner\EasnerException
     */
    public function sendCode(string $id, array $params = []): EasnerObject
    {
        return $this->transport->call('POST', '/transfers/{id}/code', id: $id, body: $params, authenticated: false);
    }

    /**
     * Open the authorize step in your own app. Scope: `transfers.write`.
     *
     * @throws \Easner\EasnerException
     */
    public function createAuthorizationSession(string $id): EasnerObject
    {
        return $this->transport->call('POST', '/transfers/{id}/authorization_sessions', id: $id);
    }

    /**
     * Cancel a transfer. Scope: `transfers.write`.
     *
     * @throws \Easner\EasnerException
     */
    public function cancel(string $id): EasnerObject
    {
        return $this->transport->call('POST', '/transfers/{id}/cancel', id: $id);
    }
}

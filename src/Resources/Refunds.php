<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Refunds
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List refunds. Scope: `checkout.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, payment?: string, checkout_session?: string} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - payment: A payment id (`payments` UUID).
     *   - checkout_session: A checkout session id (`cs_…`).
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/refunds', query: $params);
    }

    /**
     * Create a refund. Scope: `refunds.write`.
     *
     * @param array{payment?: string, checkout_session?: string, amount?: int, reason?: 'duplicate'|'fraudulent'|'requested_by_customer'} $params
     *   - payment: The payment id (UUID). Send this or `checkout_session`.
     *   - checkout_session: The checkout session id. Send this or `payment`.
     *   - amount: Amount in cents. Omit for the rest of the payment.
     *   - reason: Why you are refunding: `duplicate`, `fraudulent` or `requested_by_customer`. It comes back on the refund.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/refunds', body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }
}

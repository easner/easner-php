<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Subscriptions
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List subscriptions. Scope: `checkout.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string, status?: 'active'|'trialing'|'ending'|'paused'|'past_due'|'incomplete'|'canceled', customer?: string} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *   - status: Keeps the subscriptions in this state.
     *   - customer: A checkout customer id (UUID).
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/subscriptions', query: $params);
    }

    /**
     * Retrieve a subscription. Scope: `checkout.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/subscriptions/{id}', id: $id);
    }

    /**
     * Change seats or price. Scope: `checkout`.
     *
     * @param array{quantity?: int, price?: string, proration?: 'create'|'none', effective?: 'now'|'period_end'} $params
     *   - quantity: The new number of seats, not the change. It must be within the price's minimum and maximum.
     *   - price: A recurring catalog price of the same product, in the same currency.
     *   - proration: `create` bills or credits the difference for the rest of the period. `none` does neither.
     *   - effective: `now` applies at once. `period_end` applies at the next renewal, with no difference to bill or credit.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function update(string $id, array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/subscriptions/{id}', id: $id, body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Preview a seat or price change. Scope: `checkout.read`.
     *
     * @param array{quantity?: int, price?: string, proration?: 'create'|'none', effective?: 'now'|'period_end'} $params
     *   - quantity: The new number of seats to price. Send this, `price` or both.
     *   - price: The id of a recurring price of the same product to move to. Send this, `quantity` or both.
     *   - proration: `create` bills or credits the difference for the rest of the period. `none` does neither.
     *   - effective: `now` applies at once. `period_end` applies at the next renewal, with no difference to bill or credit.
     *
     * @throws \Easner\EasnerException
     */
    public function preview(string $id, array $params = []): EasnerObject
    {
        return $this->transport->call('GET', '/subscriptions/{id}/preview', id: $id, query: $params);
    }

    /**
     * Cancel a subscription. Scope: `checkout`.
     *
     * @param array{at: 'period_end'|'now', refund_unused?: false} $params
     *   - at: `period_end` keeps access until the period ends, then stops. `now` stops it at once.
     *   - refund_unused: Must be false or left out. True is refused.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function cancel(string $id, array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/subscriptions/{id}/cancel', id: $id, body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Pause a subscription. Scope: `checkout`.
     *
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function pause(string $id, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/subscriptions/{id}/pause', id: $id, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Resume a subscription. Scope: `checkout`.
     *
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function resume(string $id, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/subscriptions/{id}/resume', id: $id, idempotent: true, idempotencyKey: $idempotencyKey);
    }
}

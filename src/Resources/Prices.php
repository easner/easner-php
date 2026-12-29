<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Prices
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List prices. Scope: `checkout.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string, active?: bool, product?: string} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *   - active: Filter on the active state: `true` for active, `false` for archived or closed. Anything else is `400`.
     *   - product: A product id (UUID).
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/prices', query: $params);
    }

    /**
     * Create a price. Scope: `checkout`.
     *
     * @param array{product: string, unit_amount?: int, currency?: string, interval?: 'day'|'week'|'month'|'year'|'none', interval_count?: int, trial_days?: int, per_seat?: bool, min_quantity?: int, max_quantity?: int, tiers_mode?: 'graduated'|'volume', tiers?: list<array{up_to: int|null, unit_amount: int}>, active?: bool} $params
     *   - product: A product id of this mode.
     *   - unit_amount: Whole cents, above zero.
     *   - currency: Three letters, like `usd`.
     *   - interval: How often to charge. Leave it out, or send `none`, for a one-time price.
     *   - interval_count: Every N periods. Up to 365 days, 52 weeks, 12 months, or 1 year.
     *   - trial_days: Free days before the first charge. Recurring prices only.
     *   - per_seat: Recurring only. True makes unit_amount the price for each seat.
     *   - min_quantity: Per-seat only. The fewest seats a customer can have.
     *   - max_quantity: Per-seat only. The most seats a customer can buy. Default 10,000.
     *   - tiers_mode: Per-seat only, with tiers. graduated bills each seat at the price of its own band. volume bills every seat at the price of the band the whole team lands in.
     *   - tiers: Per-seat only. The price per seat by team size. Send these instead of unit_amount. The last band has up_to null.
     *   - active: Send false to make the price archived.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/prices', body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Retrieve a price. Scope: `checkout.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/prices/{id}', id: $id);
    }

    /**
     * Archive or restore a price. Scope: `checkout`.
     *
     * @param array{active: bool} $params
     *   - active: False archives the price. True restores it.
     *
     * @throws \Easner\EasnerException
     */
    public function update(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/prices/{id}', id: $id, body: $params);
    }
}

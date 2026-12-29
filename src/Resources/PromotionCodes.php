<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class PromotionCodes
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List promotion codes. Scope: `checkout.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string, active?: bool} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *   - active: Filter on the active state: `true` for active, `false` for archived or closed. Anything else is `400`.
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/promotion_codes', query: $params);
    }

    /**
     * Create a promotion code. Scope: `checkout`.
     *
     * @param array{code: string, percent_off?: float, amount_off?: int, currency?: string, duration?: 'once'|'forever'|'repeating', duration_in_months?: int, max_redemptions?: int, expires_at?: string, active?: bool} $params
     *   - code: 3 to 40 letters, numbers, dashes or underscores. Stored in capitals.
     *   - percent_off: Send this or amount_off.
     *   - amount_off: Whole cents. Send with currency. Send this or percent_off.
     *   - currency: Required with amount_off.
     *   - duration: How long it lasts: `once` (the first payment), `repeating` (some months) or `forever` (every payment).
     *   - duration_in_months: Repeating codes only.
     *   - max_redemptions: How many times it can be used in all. Leave it out for no limit.
     *   - expires_at: Must be in the future.
     *   - active: Send false to make the code switched off.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/promotion_codes', body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Retrieve a promotion code. Scope: `checkout.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/promotion_codes/{id}', id: $id);
    }

    /**
     * Turn a promotion code on or off. Scope: `checkout`.
     *
     * @param array{active: bool} $params
     *   - active: False switches the code off at once. True switches it back on.
     *
     * @throws \Easner\EasnerException
     */
    public function update(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/promotion_codes/{id}', id: $id, body: $params);
    }
}

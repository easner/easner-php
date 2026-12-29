<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Discounts
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List customer discounts. Scope: `checkout.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string, customer_email?: string, active?: bool} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *   - customer_email: Keeps the discounts of this email. Capitals do not matter.
     *   - active: `true` for discounts that are on, `false` for those switched off.
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/discounts', query: $params);
    }

    /**
     * Grant a discount to an email. Scope: `checkout`.
     *
     * @param array{customer_email: string, percent_off?: float, amount_off?: int, currency?: string, duration?: 'once'|'repeating'|'forever', duration_in_months?: int, active?: bool} $params
     *   - customer_email: Who gets the discount. Capitals do not matter.
     *   - percent_off: The percentage off, to two decimals. Send this or `amount_off`.
     *   - amount_off: Whole cents to take off. Send this with `currency`, or send `percent_off`.
     *   - currency: Three letters. Needed with `amount_off`. It applies only to checkouts in this currency.
     *   - duration: How long it lasts: `once` (the first payment), `repeating` (some months) or `forever` (every payment).
     *   - duration_in_months: How many months. Needed with `repeating`, and refused otherwise.
     *   - active: Leave it out. A new discount always starts switched on.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/discounts', body: $params);
    }

    /**
     * Retrieve a discount. Scope: `checkout.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/discounts/{id}', id: $id);
    }

    /**
     * Switch a discount on or off. Scope: `checkout`.
     *
     * @param array{active: bool} $params
     *   - active: False switches the discount off for new checkouts. True switches it back on.
     *
     * @throws \Easner\EasnerException
     */
    public function update(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/discounts/{id}', id: $id, body: $params);
    }
}

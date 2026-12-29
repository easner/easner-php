<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Destinations
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List destinations. Scope: `accounts.read`. Loop over autoPagingIterator() to walk every page.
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
        return $this->transport->list('GET', '/destinations', query: $params);
    }

    /**
     * Create a destination. Scope: `accounts.write`.
     *
     * @param array{type: 'bank'|'mobile_money'|'wallet', customer?: string, details?: array<string, mixed>} $params
     *   - type: How the recipient is paid: `bank`, `mobile_money` or `wallet`.
     *   - customer: A banking customer id (`cus_`).
     *   - details: The rail details for the type: account numbers, phone, wallet address. Free form, checked when you make a quote. A US bank also needs the holder's `address_line1`, `city`, `state` and `postal_code`.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/destinations', body: $params);
    }
}

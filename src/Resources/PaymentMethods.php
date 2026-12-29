<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\ListObject;
use Easner\Transport;

final class PaymentMethods
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List payment methods. Scope: `accounts.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{customer?: string, limit?: int, starting_after?: string, ending_before?: string} $params
     *   - customer: A `cus_` id. A person and a company can be offered different corridors. Without it, the business catalog.
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/payment_methods', query: $params);
    }
}

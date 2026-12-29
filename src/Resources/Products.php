<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Products
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List products. Scope: `checkout.read`. Loop over autoPagingIterator() to walk every page.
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
        return $this->transport->list('GET', '/products', query: $params);
    }

    /**
     * Create a product. Scope: `checkout`.
     *
     * @param array{name: string, description?: string, image_url?: string, tax_code?: string, active?: bool} $params
     *   - name: The name customers see, up to 200 characters.
     *   - description: A short text customers see, up to 1,000 characters.
     *   - image_url: A full https address.
     *   - tax_code: A tax code like txcd_10000000.
     *   - active: Send false to make the product archived.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/products', body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Retrieve a product. Scope: `checkout.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/products/{id}', id: $id);
    }

    /**
     * Update a product. Scope: `checkout`.
     *
     * @param array{name?: string, description?: string, active?: bool} $params
     *   - name: The new name, up to 200 characters.
     *   - description: The new description, up to 1,000 characters. An empty text removes it.
     *   - active: False archives the product. True restores it.
     *
     * @throws \Easner\EasnerException
     */
    public function update(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/products/{id}', id: $id, body: $params);
    }
}

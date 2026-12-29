<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class WebhookEndpoints
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List webhook endpoints. Scope: `webhooks.manage`. Loop over autoPagingIterator() to walk every page.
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
        return $this->transport->list('GET', '/webhook_endpoints', query: $params);
    }

    /**
     * Create a webhook endpoint. Scope: `webhooks.manage`.
     *
     * @param array{url: string, enabled_events: list<'checkout.completed'|'checkout.async_succeeded'|'checkout.failed'|'payment.available'|'subscription.created'|'subscription.updated'|'subscription.canceled'|'subscription.payment_failed'|'subscription.trial_ending'|'refund.created'|'refund.updated'|'refund.failed'|'dispute.created'|'dispute.updated'|'dispute.closed'|'account.updated'|'customer.created'|'customer.updated'|'transfer.created'|'transfer.completed'|'transfer.failed'|'transaction.created'|'payee.linked'|'payee.unlinked'|'payee.relinked'|'payee.link_confirmation_required'|'payee.balance.updated'|'payee.restricted'|'payee.tax_form.updated'|'credit.available'|'payout.created'|'payout.held'|'payout.waiting_for_funds'|'payout.waiting_for_limit'|'payout.waiting_for_tax_form'|'payout.completed'|'payout.failed'>} $params
     *   - url: A full https address.
     *   - enabled_events: The events to send to this endpoint. At least one.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/webhook_endpoints', body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Update a webhook endpoint. Scope: `webhooks.manage`.
     *
     * @param array{url?: string, enabled_events?: list<'checkout.completed'|'checkout.async_succeeded'|'checkout.failed'|'payment.available'|'subscription.created'|'subscription.updated'|'subscription.canceled'|'subscription.payment_failed'|'subscription.trial_ending'|'refund.created'|'refund.updated'|'refund.failed'|'dispute.created'|'dispute.updated'|'dispute.closed'|'account.updated'|'customer.created'|'customer.updated'|'transfer.created'|'transfer.completed'|'transfer.failed'|'transaction.created'|'payee.linked'|'payee.unlinked'|'payee.relinked'|'payee.link_confirmation_required'|'payee.balance.updated'|'payee.restricted'|'payee.tax_form.updated'|'credit.available'|'payout.created'|'payout.held'|'payout.waiting_for_funds'|'payout.waiting_for_limit'|'payout.waiting_for_tax_form'|'payout.completed'|'payout.failed'>, disabled?: bool} $params
     *   - url: The new https address.
     *   - enabled_events: The new list of events. It replaces the old list.
     *   - disabled: True stops deliveries. False turns them back on.
     *
     * @throws \Easner\EasnerException
     */
    public function update(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/webhook_endpoints/{id}', id: $id, body: $params);
    }

    /**
     * Delete a webhook endpoint. Scope: `webhooks.manage`.
     *
     * @throws \Easner\EasnerException
     */
    public function delete(string $id): EasnerObject
    {
        return $this->transport->call('DELETE', '/webhook_endpoints/{id}', id: $id);
    }
}

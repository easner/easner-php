<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class CheckoutSessions
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List checkout sessions. Scope: `checkout.read`. Loop over autoPagingIterator() to walk every page.
     *
     * @param array{limit?: int, starting_after?: string, ending_before?: string, 'created[gte]'?: string, 'created[lte]'?: string, status?: 'open'|'processing'|'complete'|'expired'|'failed', customer?: string, payment_link?: string} $params
     *   - limit: Whole number from 1 to 100. Default 20. Anything else is `400` `invalid_request`.
     *   - starting_after: The id of the last item you have. Returns the items after it: the next page.
     *   - ending_before: The id of the first item you have. Returns the page just before it. Send one cursor or the other, not both. Checkout sessions, payments and subscriptions refuse it with `400`.
     *   - created[gte]: Keeps the items created at or after this time. Unix seconds, or an ISO 8601 date.
     *   - created[lte]: Keeps the items created at or before this time. Unix seconds, or an ISO 8601 date.
     *   - status: Keeps the sessions in this state.
     *   - customer: A checkout customer id (UUID).
     *   - payment_link: A payment link id, in the UUID form the list returns as `payment_link`.
     *
     * @throws \Easner\EasnerException
     */
    public function list(array $params = []): ListObject
    {
        return $this->transport->list('GET', '/checkout/sessions', query: $params);
    }

    /**
     * Create a checkout session. Scope: `checkout`.
     *
     * @param array{mode?: 'payment'|'subscription', amount?: int, currency?: string, line_items?: list<array{price?: string, name?: string, description?: string, amount?: int, quantity?: int, image_url?: string, adjustable_quantity?: array{enabled?: bool, minimum?: int, maximum?: int}}>, customer?: string, customer_email?: string, customer_name?: string, customer_image_url?: string, recurring?: array{interval?: 'day'|'week'|'month'|'year', interval_count?: int}, interval?: 'day'|'week'|'month'|'year', interval_count?: int, trial_days?: int, payment_method_collection?: 'always'|'if_required', trial_end_behavior?: 'pause'|'cancel', allow_promotion_codes?: bool, automatic_tax?: bool|array{enabled?: bool}, collect?: array{address?: 'none'|'billing'|'shipping', phone?: bool, terms_url?: string, custom_fields?: list<array<string, mixed>>, shipping_countries?: list<string>}, success_url?: string, cancel_url?: string, expires_in?: int, metadata?: array<string, mixed>} $params
     *   - mode: `payment` charges once. `subscription` charges on a schedule. A recurring catalog price sets `subscription` for you.
     *   - amount: Amount in cents, for one line without line_items.
     *   - currency: Three letters, like `usd`. A catalog price must be in this currency.
     *   - line_items: What the customer is buying, up to 20 lines. Leave it out to charge one `amount`.
     *   - customer: A checkout customer id of this mode.
     *   - customer_email: The customer's email. Send it when you know it: a discount for this email then applies by itself.
     *   - customer_name: Shown on the portal and on the payment. When you send it, the payer cannot change it in the portal. Omit it to leave a name they entered themselves.
     *   - customer_image_url: An https address of the customer's photo. The portal shows it. Send it again when the photo changes. Omit it to keep the last one. Anything that is not https is ignored.
     *   - recurring: Subscription billing. Needed for subscription mode without a catalog price.
     *   - interval: Older form of recurring.interval.
     *   - interval_count: Older form of `recurring.interval_count`.
     *   - trial_days: Subscription mode only.
     *   - payment_method_collection: `if_required` starts a trial without a card. Needs `mode: subscription` and a trial.
     *   - trial_end_behavior: With `payment_method_collection: if_required`, what happens when the trial ends and no card was added.
     *   - allow_promotion_codes: False hides the promotion code field. Leave it out to follow your Checkout settings.
     *   - automatic_tax: True works out tax at checkout, and asks for a billing address. Default false.
     *   - collect: A key left out follows your Checkout settings.
     *   - success_url: A full https address on an allowed website. {CHECKOUT_SESSION_ID} is replaced with the session id (cs_…) before the browser is sent there.
     *   - cancel_url: Where the customer goes if they leave without paying. A full https address on an allowed website.
     *   - expires_in: Seconds until the session expires.
     *   - metadata: String values only. Returned on the session and on checkout webhooks.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/checkout/sessions', body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Retrieve a checkout session. Scope: `checkout.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/checkout/sessions/{id}', id: $id);
    }
}

<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\Transport;

/** Every resource, as a property of the client. */
trait HasResources
{
    public readonly Customers $customers;
    public readonly CheckoutCustomers $checkoutCustomers;
    public readonly Discounts $discounts;
    public readonly Accounts $accounts;
    public readonly PaymentMethods $paymentMethods;
    public readonly Destinations $destinations;
    public readonly Quotes $quotes;
    public readonly Transfers $transfers;
    public readonly Transactions $transactions;
    public readonly Checkout $checkout;
    public readonly Payees $payees;
    public readonly Credits $credits;
    public readonly Payouts $payouts;
    public readonly PartnerSessions $partnerSessions;
    public readonly PartnerGrants $partnerGrants;
    public readonly LinkSessions $linkSessions;
    public readonly PayoutSessions $payoutSessions;
    public readonly PayeeEntries $payeeEntries;
    public readonly TestHelpers $testHelpers;
    public readonly Reconciliations $reconciliations;
    public readonly Refunds $refunds;
    public readonly CustomerPortal $customerPortal;
    public readonly Payments $payments;
    public readonly Subscriptions $subscriptions;
    public readonly ApiKeys $apiKeys;
    public readonly WebhookEndpoints $webhookEndpoints;
    public readonly Products $products;
    public readonly Prices $prices;
    public readonly PromotionCodes $promotionCodes;

    private function setResources(Transport $transport): void
    {
        $this->customers = new Customers($transport);
        $this->checkoutCustomers = new CheckoutCustomers($transport);
        $this->discounts = new Discounts($transport);
        $this->accounts = new Accounts($transport);
        $this->paymentMethods = new PaymentMethods($transport);
        $this->destinations = new Destinations($transport);
        $this->quotes = new Quotes($transport);
        $this->transfers = new Transfers($transport);
        $this->transactions = new Transactions($transport);
        $this->checkout = new Checkout($transport);
        $this->payees = new Payees($transport);
        $this->credits = new Credits($transport);
        $this->payouts = new Payouts($transport);
        $this->partnerSessions = new PartnerSessions($transport);
        $this->partnerGrants = new PartnerGrants($transport);
        $this->linkSessions = new LinkSessions($transport);
        $this->payoutSessions = new PayoutSessions($transport);
        $this->payeeEntries = new PayeeEntries($transport);
        $this->testHelpers = new TestHelpers($transport);
        $this->reconciliations = new Reconciliations($transport);
        $this->refunds = new Refunds($transport);
        $this->customerPortal = new CustomerPortal($transport);
        $this->payments = new Payments($transport);
        $this->subscriptions = new Subscriptions($transport);
        $this->apiKeys = new ApiKeys($transport);
        $this->webhookEndpoints = new WebhookEndpoints($transport);
        $this->products = new Products($transport);
        $this->prices = new Prices($transport);
        $this->promotionCodes = new PromotionCodes($transport);
    }
}

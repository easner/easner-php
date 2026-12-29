<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\ListObject;
use Easner\Transport;

final class Payees
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * List payees. Scope: `payees.read`. Loop over autoPagingIterator() to walk every page.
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
        return $this->transport->list('GET', '/payees', query: $params);
    }

    /**
     * Create a payee. Scope: `payees.write`.
     *
     * @param array{reference: string, name?: string, email?: string, country?: string, income_type?: 'royalties'|'services'|'other_income'} $params
     *   - reference: Your own id for this person.
     *   - name: Their name.
     *   - email: Their email, for your records. It does not decide which Easner account is paid.
     *   - country: Two letter country code.
     *   - income_type: What kind of income it is, for tax: `royalties`, `services` or `other_income`. Used when a credit or payout does not name one.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/payees', body: $params);
    }

    /**
     * Retrieve a payee. Scope: `payees.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function retrieve(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/payees/{id}', id: $id);
    }

    /**
     * Change a payee. Scope: `payees.write`.
     *
     * @param array{name?: string|null, email?: string|null, country?: string|null, income_type?: 'royalties'|'services'|'other_income'|null} $params
     *   - name: The new name. Send null to clear it.
     *   - email: The new email. Send null to clear it.
     *   - country: Two letter country code.
     *   - income_type: The new default: `royalties`, `services` or `other_income`. Send null to use your program's default.
     *
     * @throws \Easner\EasnerException
     */
    public function update(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/payees/{id}', id: $id, body: $params);
    }

    /**
     * Retrieve a payee balance. Scope: `payees.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function balance(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/payees/{id}/balance', id: $id);
    }

    /**
     * Retrieve a payee tax form. Scope: `payees.tax_forms.read`.
     *
     * @throws \Easner\EasnerException
     */
    public function taxForm(string $id): EasnerObject
    {
        return $this->transport->call('GET', '/payees/{id}/tax_form', id: $id);
    }
}

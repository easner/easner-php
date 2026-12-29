<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class Credits
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Add earnings to a payee. Scope: `payees.credit`.
     *
     * @param array{amount: int, reference: string, income_type?: 'royalties'|'services'|'other_income', available_at?: string, description?: string} $params
     *   - amount: Whole cents, USD.
     *   - reference: Your own id for this credit. A retry with the same reference adds nothing.
     *   - income_type: What kind of income it is, for tax: `royalties`, `services` or `other_income`. Leave it out to use the payee's default.
     *   - available_at: The credit stays on hold until then.
     *   - description: A note for this credit, up to 500 characters.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function create(string $id, array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/payees/{id}/credits', id: $id, body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }

    /**
     * Add earnings to many payees. Scope: `payees.credit`.
     *
     * @param array{count: int, total: int, credits: list<array{payee: string, amount: int, reference: string, income_type?: 'royalties'|'services'|'other_income', available_at?: string, description?: string}>} $params
     *   - count: The number of credits sent. Must match.
     *   - total: The sum of every `amount`, in cents. Must match.
     *   - credits: The credits to add, 1 to 1,000.
     * @param string $idempotencyKey Your own key for this payment run. Use the same one if you send it again.
     *
     * @throws \Easner\EasnerException
     */
    public function createBatch(array $params, string $idempotencyKey): EasnerObject
    {
        return $this->transport->call('POST', '/credits/batch', body: $params, idempotent: true, idempotencyKey: $idempotencyKey, needsKey: true);
    }

    /**
     * Reverse a credit. Scope: `payees.credit`.
     *
     * @param array{reference: string, amount?: int} $params
     *   - reference: Your own id for this reversal. A retry with the same reference takes nothing more.
     *   - amount: Whole cents. Omit for the rest of the credit.
     * @param string|null $idempotencyKey One key for each order or request. The library makes one when you leave it out.
     *
     * @throws \Easner\EasnerException
     */
    public function reverse(string $id, array $params, ?string $idempotencyKey = null): EasnerObject
    {
        return $this->transport->call('POST', '/credits/{id}/reversals', id: $id, body: $params, idempotent: true, idempotencyKey: $idempotencyKey);
    }
}

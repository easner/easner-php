<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class Quotes
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Create a quote. Scope: `transfers.write`.
     *
     * @param array{amount: int, currency?: string, receive_currency?: string, source: string, destination: string, application_fee?: array{bps?: int, fixed?: int}} $params
     *   - amount: Amount in cents, above zero.
     *   - currency: The send currency.
     *   - receive_currency: The currency the destination receives. Defaults to the send currency.
     *   - source: The source account id (`acct_`).
     *   - destination: The destination id (`dest_`).
     *   - application_fee: Your own fee on this quote (Developer mode). Each field replaces your saved default for this quote, within the limits Easner set for your business: a fee above them is refused with `application_fee_over_cap`.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/quotes', body: $params);
    }
}

<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class CustomerPortalSessions
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Create a customer portal session. Scope: `checkout`.
     *
     * @param array{customer?: string, customer_email?: string, return_url?: string, customer_image_url?: string} $params
     *   - customer: A checkout customer id (UUID). Send this or `customer_email`.
     *   - customer_email: The customer's email. Send this or `customer`.
     *   - return_url: Where the customer goes back to. Must be on an allowed website.
     *   - customer_image_url: An https address of the customer's photo. The portal shows it. Send it again when the photo changes. Omit it to keep the last one. Anything that is not https is ignored.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/customer_portal/sessions', body: $params);
    }
}

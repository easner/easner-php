<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class CheckoutPublishableKeys
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Validate a publishable key.
     *
     * @throws \Easner\EasnerException
     */
    public function validate(string $key): EasnerObject
    {
        return $this->transport->call('GET', '/checkout/publishable-keys/validate', query: ['key' => $key], authenticated: false);
    }
}

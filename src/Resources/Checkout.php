<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\Transport;

final class Checkout
{
    public readonly CheckoutSessions $sessions;
    public readonly CheckoutPublishableKeys $publishableKeys;

    /** @internal Use the client. */
    public function __construct(Transport $transport)
    {
        $this->sessions = new CheckoutSessions($transport);
        $this->publishableKeys = new CheckoutPublishableKeys($transport);
    }
}

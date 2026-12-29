<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\Transport;

final class CustomerPortal
{
    public readonly CustomerPortalSessions $sessions;

    /** @internal Use the client. */
    public function __construct(Transport $transport)
    {
        $this->sessions = new CustomerPortalSessions($transport);
    }
}

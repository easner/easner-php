<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class PartnerGrants
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Revoke a partner grant.
     *
     * @param array{access_token: string} $params
     *   - access_token: The `easner_sk_…` token to give up. It stops working at once.
     *
     * @throws \Easner\EasnerException
     */
    public function revoke(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/partner_grants/revoke', body: $params);
    }
}

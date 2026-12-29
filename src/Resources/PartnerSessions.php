<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class PartnerSessions
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Start Connect with Easner.
     *
     * @param array{code_challenge: string, state: string, redirect_uri: string, scopes?: list<string>} $params
     *   - code_challenge: The S256 challenge of a `code_verifier` you make and keep on your server.
     *   - state: A random value you make. Check that it comes back unchanged.
     *   - redirect_uri: Where the browser goes after approval. It must be on your app's list.
     *   - scopes: What your app asks to do, such as `payees.read`. Leave it out to ask for everything your app is allowed.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/partner_sessions', body: $params);
    }

    /**
     * Redeem a Connect with Easner session.
     *
     * @param array{code_verifier: string, code: string} $params
     *   - code_verifier: The verifier behind the `code_challenge` you sent.
     *   - code: The one-time `code` from the return URL.
     *
     * @throws \Easner\EasnerException
     */
    public function redeem(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/partner_sessions/{id}/redeem', id: $id, body: $params);
    }
}

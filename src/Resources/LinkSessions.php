<?php

// Made by scripts/api-libraries/build.mjs from dev-docs/openapi.yaml. Do not edit: change the spec and run it again.

declare(strict_types=1);

namespace Easner\Resources;

use Easner\EasnerObject;
use Easner\Transport;

final class LinkSessions
{
    /** @internal Use the client. */
    public function __construct(private readonly Transport $transport)
    {
    }

    /**
     * Create a link session. Scope: `payees.write`.
     *
     * @param array{payee: mixed, code_challenge: string, state: string, redirect_uri: string} $params
     *   - payee: A payee id or { reference, email, name, country }.
     *   - code_challenge: The S256 challenge of a `code_verifier` you make and keep on your server.
     *   - state: A random value you make, 8 to 255 characters. Check that it comes back unchanged.
     *   - redirect_uri: Where the browser goes when the person is done. It gets `code` and `state` in the query.
     *
     * @throws \Easner\EasnerException
     */
    public function create(array $params): EasnerObject
    {
        return $this->transport->call('POST', '/link_sessions', body: $params);
    }

    /**
     * Redeem a link session. Scope: `payees.write`.
     *
     * @param array{code_verifier: string, code: string} $params
     *   - code_verifier: The verifier behind the `code_challenge` you sent.
     *   - code: The `code` from the return URL.
     *
     * @throws \Easner\EasnerException
     */
    public function redeem(string $id, array $params): EasnerObject
    {
        return $this->transport->call('POST', '/link_sessions/{id}/redeem', id: $id, body: $params);
    }

    /**
     * Confirm a held link. Scope: `payees.write`.
     *
     * @throws \Easner\EasnerException
     */
    public function confirm(string $id): EasnerObject
    {
        return $this->transport->call('POST', '/link_sessions/{id}/confirm', id: $id);
    }
}

<?php

declare(strict_types=1);

namespace Easner;

interface HttpClient
{
    /**
     * Sends one request, without following redirects.
     *
     * @param array<string, string> $headers
     * @throws ConnectionException when it does not get through
     */
    public function send(string $method, string $url, array $headers, ?string $body, float $timeout): HttpResponse;
}

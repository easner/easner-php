<?php

declare(strict_types=1);

namespace Easner;

use Easner\Resources\HasResources;

/**
 * The Easner API client. Each resource is a property, and each method is one API call:
 *
 *     $easner = new Easner\Easner(getenv('EASNER_SECRET_KEY'));
 *     $session = $easner->checkout->sessions->create(['amount' => 2400, 'success_url' => 'https://yoursite.com/thanks']);
 */
final class Easner
{
    use HasResources;

    /** Sent as User-Agent. */
    public const VERSION = '1.0.0';
    public const DEFAULT_BASE_URL = 'https://api.easner.com/v1';

    /**
     * @param string $apiKey Your secret key (`easner_sk_…`), or your app's key (`easner_ppa_…`) for Connect with Easner.
     * @param string $baseUrl Only for tests.
     * @param float $timeout Seconds to wait for each try.
     * @param int $maxRetries How many times to try again after a dropped connection, a 429 or a 5xx, only for calls that are safe to repeat.
     * @param HttpClient|null $httpClient Sends one request. Give your own to use another HTTP library, or in tests.
     * @param (\Closure(float): void)|null $sleep Waits between tries, in seconds.
     */
    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        string $baseUrl = self::DEFAULT_BASE_URL,
        float $timeout = 30.0,
        int $maxRetries = 2,
        ?HttpClient $httpClient = null,
        ?\Closure $sleep = null,
    ) {
        if (trim($apiKey) === '') {
            throw new \InvalidArgumentException('Pass your secret key: new Easner($apiKey)');
        }
        if ($maxRetries < 0) {
            throw new \InvalidArgumentException('maxRetries must be 0 or more');
        }
        if ($timeout <= 0) {
            throw new \InvalidArgumentException('timeout must be above 0');
        }
        $this->setResources(new Transport(
            $apiKey,
            rtrim($baseUrl, '/'),
            $timeout,
            $maxRetries,
            $httpClient ?? new CurlHttpClient(),
            $sleep ?? static function (float $seconds): void {
                usleep((int) round($seconds * 1_000_000));
            },
        ));
    }
}

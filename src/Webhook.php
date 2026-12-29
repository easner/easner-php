<?php

declare(strict_types=1);

namespace Easner;

final class Webhook
{
    /**
     * Checks an `easner-signature` header against the body exactly as it arrived: `file_get_contents('php://input')`.
     * Returns false for a wrong secret, a changed body, a malformed header, or one more than 5 minutes old.
     */
    public static function verifySignature(string $rawBody, ?string $header, #[\SensitiveParameter] string $secret, int $tolerance = 300): bool
    {
        if ($header === null || $secret === '') {
            return false;
        }
        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $header) as $part) {
            [$name, $value] = array_pad(explode('=', trim($part), 2), 2, '');
            if ($name === 't' && $timestamp === null) {
                $timestamp = $value;
            } elseif ($name === 'v1') {
                $signatures[] = $value;
            }
        }
        if ($timestamp === null || !preg_match('/^\d{1,15}$/D', $timestamp) || abs(time() - (int) $timestamp) > $tolerance) {
            return false;
        }
        $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);
        $matched = false;
        foreach ($signatures as $signature) {
            if (hash_equals($expected, strtolower($signature))) {
                $matched = true;
            }
        }
        return $matched;
    }

    /**
     * Checks the signature and returns the event.
     *
     * @throws EasnerException with the code `invalid_signature` when it is not from Easner: answer 400 then
     */
    public static function constructEvent(string $rawBody, ?string $header, #[\SensitiveParameter] string $secret, int $tolerance = 300): EasnerObject
    {
        $meta = new ResponseMeta(0, null, null, 0);
        if (!self::verifySignature($rawBody, $header, $secret, $tolerance)) {
            throw new EasnerException('The webhook signature does not match.', 'invalid_request', 'invalid_signature', $meta);
        }
        $event = json_decode($rawBody);
        if (!$event instanceof \stdClass) {
            throw new EasnerException('The webhook body is not JSON.', 'invalid_request', 'invalid_signature', $meta);
        }
        return EasnerObject::wrap($event);
    }
}

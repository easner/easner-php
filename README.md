# Easner for PHP

Take payments with Checkout, give users their own accounts, and pay the people on your platform. Use it on your server only: it holds your secret key.

```bash
composer require easner/easner-php
```

PHP 8.1 or newer, with the curl extension.

## Create a checkout

```php
<?php
use Easner\Easner;

$easner = new Easner(getenv("EASNER_SECRET_KEY"));

$session = $easner->checkout->sessions->create([
    "line_items" => [["name" => "House blend, 1 kg", "amount" => 2400, "quantity" => 2]],
    "success_url" => "https://yoursite.com/thanks",
    "metadata" => ["order_id" => "ord_1042"],
], idempotencyKey: "checkout-ord_1042");
echo $session->url;
```

Every call in the [API reference](https://docs.easner.com/reference) has a method.

## Errors

```php
<?php
use Easner\EasnerException;

try {
    $easner->refunds->create(["checkout_session" => "cs_test_…"]);
} catch (EasnerException $error) {
    echo $error->errorCode, $error->getMessage(), $error->meta->requestId;
}
```

`code` says what went wrong, and [Errors](https://docs.easner.com/errors) says what to do.

## Trying again

The library tries again up to twice when the connection drops, or Easner answers `429` or `5xx`. It only does this when a repeat can’t happen twice: reading, and calls that take an `Idempotency-Key`. Anything else fails at once, and you decide.

Creating a payout or a batch needs your own `idempotencyKey`. Use the same one if you send it again, so nobody is paid twice.

## Lists

```php
<?php
foreach ($easner->payments->list(["limit" => 100])->autoPagingIterator() as $payment) {
    echo $payment->id;
}
```

## Webhooks

```php
<?php
use Easner\Webhook;

// The body exactly as it arrived.
$event = Webhook::constructEvent(
    file_get_contents("php://input"),
    $_SERVER["HTTP_EASNER_SIGNATURE"] ?? null,
    getenv("EASNER_WEBHOOK_SECRET"),
);
if ($event->type === "checkout.completed") {
    echo $event->data->metadata->order_id;
}
```

It fails with the code `invalid_signature` when the message is not from Easner. Answer `400` then.

## Examples

A shop, a subscription site and a marketplace: https://github.com/easner/examples

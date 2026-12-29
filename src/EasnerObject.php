<?php

declare(strict_types=1);

namespace Easner;

/**
 * An answer from Easner. Read a field as `$session->url` or `$session['url']`.
 *
 * @implements \ArrayAccess<string, mixed>
 */
class EasnerObject implements \ArrayAccess, \JsonSerializable
{
    /**
     * @internal
     * @param array<string, mixed> $values
     */
    final public function __construct(private readonly array $values, private readonly ?ResponseMeta $meta = null)
    {
    }

    /** The status, request id, idempotency key and number of retries. */
    public function meta(): ResponseMeta
    {
        return $this->meta ?? throw new \LogicException('Only an answer has meta, not an object inside it');
    }

    public function __get(string $name): mixed
    {
        if (!array_key_exists($name, $this->values)) {
            trigger_error("This object has no '{$name}'. It has: " . implode(', ', array_keys($this->values)), E_USER_WARNING);
            return null;
        }
        return $this->values[$name];
    }

    public function __isset(string $name): bool
    {
        return isset($this->values[$name]);
    }

    public function __set(string $name, mixed $value): void
    {
        throw new \LogicException('An answer from Easner cannot be changed');
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->values[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->__get((string) $offset);
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        throw new \LogicException('An answer from Easner cannot be changed');
    }

    public function offsetUnset(mixed $offset): void
    {
        throw new \LogicException('An answer from Easner cannot be changed');
    }

    /** @return array<string, mixed> Plain arrays, all the way down. */
    public function toArray(): array
    {
        return array_map(self::plain(...), $this->values);
    }

    public function jsonSerialize(): mixed
    {
        return (object) $this->values;
    }

    private static function plain(mixed $value): mixed
    {
        return match (true) {
            $value instanceof self => $value->toArray(),
            is_array($value) => array_map(self::plain(...), $value),
            default => $value,
        };
    }

    /** @internal Decoded JSON (objects as stdClass) to what the caller reads. */
    public static function wrap(mixed $value): mixed
    {
        return match (true) {
            $value instanceof \stdClass => new self(array_map(self::wrap(...), get_object_vars($value))),
            is_array($value) => array_map(self::wrap(...), $value),
            default => $value,
        };
    }

    /** @internal */
    public static function answer(\stdClass $value, ResponseMeta $meta): static
    {
        return new static(array_map(self::wrap(...), get_object_vars($value)), $meta);
    }
}

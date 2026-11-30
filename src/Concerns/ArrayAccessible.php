<?php

declare(strict_types=1);

namespace IdealPostcodes\Concerns;

use BadMethodCallException;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Read-only array access and JSON serialisation over `toArray()`.
 *
 * @template TArray of array
 *
 * @mixin ResponseContract<TArray>
 */
trait ArrayAccessible
{
    public function offsetExists(mixed $offset): bool
    {
        return array_key_exists($offset, $this->toArray());
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->toArray()[$offset]; // @phpstan-ignore offsetAccess.notFound
    }

    public function offsetSet(mixed $offset, mixed $value): never
    {
        throw new BadMethodCallException('Response objects are read-only.');
    }

    public function offsetUnset(mixed $offset): never
    {
        throw new BadMethodCallException('Response objects are read-only.');
    }

    /**
     * @return TArray
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    // Hydration never throws: the types are the spec's promise to PHPStan and IDEs, and
    // these helpers pass through whatever the API sent when it breaks that promise.

    /**
     * Hydrate an object or union from its array form; anything else passes through.
     *
     * @template TIn of array
     * @template TOut
     *
     * @param  TIn|null  $value
     * @param  callable(TIn): TOut  $from
     * @return ($value is null ? null : TOut)
     */
    private static function object(mixed $value, callable $from): mixed
    {
        return is_array($value) ? $from($value) : $value; // @phpstan-ignore function.alreadyNarrowedType, return.type
    }

    /**
     * Map a list; anything else passes through.
     *
     * @template TIn
     * @template TOut
     *
     * @param  list<TIn>  $value
     * @param  callable(TIn): TOut  $map
     * @return list<TOut>
     */
    private static function map(mixed $value, callable $map): mixed
    {
        return is_array($value) ? array_map($map, $value) : $value; // @phpstan-ignore function.alreadyNarrowedType, return.type
    }

    /**
     * An object's array form; anything else passes through.
     *
     * @template TShape of array<mixed>
     *
     * @param  ResponseContract<TShape>  $value
     * @return TShape
     */
    private static function export(mixed $value): mixed
    {
        return $value instanceof ResponseContract ? $value->toArray() : $value; // @phpstan-ignore instanceof.alwaysTrue, return.type
    }

    /**
     * A list of objects in array form; anything else passes through.
     *
     * @template TShape of array<mixed>
     *
     * @param  list<ResponseContract<TShape>>  $value
     * @return list<TShape>
     */
    private static function exportList(mixed $value): mixed
    {
        return is_array($value) ? array_map(static fn (mixed $item): mixed => $item instanceof ResponseContract ? $item->toArray() : $item, $value) : $value; // @phpstan-ignore function.alreadyNarrowedType, instanceof.alwaysTrue, return.type
    }

    // The scalar helpers convert as PHP's weak typing does, and only where nothing is lost.

    /**
     * An integer field sent as a whole float or numeric string, converted. `2.5` stays raw.
     *
     * @return int
     */
    private static function int(mixed $value): mixed
    {
        $number = is_string($value) && is_numeric($value) ? $value + 0 : $value;
        if (is_int($number)) {
            return $number;
        }

        return is_float($number) && is_finite($number) && $number === (float) (int) $number ? (int) $number : $value; // @phpstan-ignore return.type
    }

    /**
     * A number field sent as an integer or numeric string, converted.
     *
     * @return float
     */
    private static function float(mixed $value): mixed
    {
        return is_int($value) || (is_string($value) && is_numeric($value)) ? (float) $value : $value; // @phpstan-ignore return.type
    }

    /**
     * A string field sent as a number, converted. A bool stays raw.
     *
     * @return string
     */
    private static function string(mixed $value): mixed
    {
        return is_int($value) || is_float($value) ? (string) $value : $value; // @phpstan-ignore return.type
    }

    /**
     * Whether a decoded object looks like one `oneOf` variant: each
     * discriminating field holds one of its values and every listed key is
     * present.
     *
     * @param  array<string, mixed>  $value
     * @param  array<string, list<scalar|null>>  $enums
     * @param  list<string>  $required
     */
    private static function matches(array $value, array $enums, array $required): bool
    {
        foreach ($enums as $key => $allowed) {
            if (! array_key_exists($key, $value) || ! in_array($value[$key], $allowed, true)) {
                return false;
            }
        }

        foreach ($required as $key) {
            if (! array_key_exists($key, $value)) {
                return false;
            }
        }

        return true;
    }
}

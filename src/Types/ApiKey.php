<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Key
 *
 * @phpstan-import-type AvailableContextArray from AvailableContext
 * @phpstan-type ApiKeyArray array{contexts: list<AvailableContextArray>, context: string|'', available: bool}
 *
 * @implements ResponseContract<ApiKeyArray>
 */
final class ApiKey implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * A list of available contexts for a key
         *
         * @var list<AvailableContext>
         */
        public readonly mixed $contexts,
        /**
         * Returns current context if it is in the list of available contexts for this key.
         *
         * @var string|''
         */
        public readonly mixed $context,
        /**
         * Determines whether the key can be used by the requesting agent.
         *
         * @var bool
         */
        public readonly mixed $available,
    ) {}

    /**
     * @param  ApiKeyArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            contexts: self::map($attributes['contexts'] ?? [], static fn ($item) => self::object($item, AvailableContext::from(...))),
            context: $attributes['context'] ?? null,
            available: $attributes['available'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'contexts' => self::exportList($this->contexts),
            'context' => $this->context,
            'available' => $this->available,
        ];
    }
}

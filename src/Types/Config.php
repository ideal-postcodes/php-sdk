<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Config Object
 *
 * @phpstan-type ConfigArray array{updatedAt: string, createdAt: string, name: string, payload: string}
 *
 * @implements ResponseContract<ConfigArray>
 */
final class Config implements ResponseContract
{
    /** @use ArrayAccessible<ConfigArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Timestamp for when the config was last updated
         *
         * @var string
         */
        public readonly mixed $updatedAt,
        /**
         * Timestamp for when the config was created
         *
         * @var string
         */
        public readonly mixed $createdAt,
        /**
         * A unique name to identify the configuration payload
         *
         * @var string
         */
        public readonly mixed $name,
        /**
         * A serialised payload of up to `65536` characters
         *
         * @var string
         */
        public readonly mixed $payload,
    ) {}

    /**
     * @param  ConfigArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            updatedAt: self::string($attributes['updatedAt'] ?? null),
            createdAt: self::string($attributes['createdAt'] ?? null),
            name: self::string($attributes['name'] ?? null),
            payload: self::string($attributes['payload'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'updatedAt' => $this->updatedAt,
            'createdAt' => $this->createdAt,
            'name' => $this->name,
            'payload' => $this->payload,
        ];
    }
}

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * AvailableContext
 *
 * @phpstan-type AvailableContextArray array{iso_3: string, iso_2: string, description: string, emoji: string, rgeo: bool}
 *
 * @implements ResponseContract<AvailableContextArray>
 */
final class AvailableContext implements ResponseContract
{
    /** @use ArrayAccessible<AvailableContextArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * 3-letter ISO code
         *
         * @var string
         */
        public readonly mixed $iso3,
        /**
         * 2-letter ISO code
         *
         * @var string
         */
        public readonly mixed $iso2,
        /**
         * Country descriptor to show in an address autocomplete widget
         *
         * @var string
         */
        public readonly mixed $description,
        /**
         * Emoji text icon
         *
         * @var string
         */
        public readonly mixed $emoji,
        /**
         * Indicates availability of reverse geolocation search
         *
         * @var bool
         */
        public readonly mixed $rgeo,
    ) {}

    /**
     * @param  AvailableContextArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            iso3: self::string($attributes['iso_3'] ?? null),
            iso2: self::string($attributes['iso_2'] ?? null),
            description: self::string($attributes['description'] ?? null),
            emoji: self::string($attributes['emoji'] ?? null),
            rgeo: $attributes['rgeo'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'iso_3' => $this->iso3,
            'iso_2' => $this->iso2,
            'description' => $this->description,
            'emoji' => $this->emoji,
            'rgeo' => $this->rgeo,
        ];
    }
}

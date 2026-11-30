<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Place Suggestion
 *
 * Represents a possible place given an autocomplete query.
 *
 * @phpstan-type PlaceSuggestionArray array{id: string, name: string, descriptive_name: string, country_iso: string}
 *
 * @implements ResponseContract<PlaceSuggestionArray>
 */
final class PlaceSuggestion implements ResponseContract
{
    /** @use ArrayAccessible<PlaceSuggestionArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Unique identifier for place
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Place name
         *
         * @var string
         */
        public readonly mixed $name,
        /**
         * Longer form description of the place.
         *
         * @var string
         */
        public readonly mixed $descriptiveName,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var string
         */
        public readonly mixed $countryIso,
    ) {}

    /**
     * @param  PlaceSuggestionArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            name: self::string($attributes['name'] ?? null),
            descriptiveName: self::string($attributes['descriptive_name'] ?? null),
            countryIso: self::string($attributes['country_iso'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'descriptive_name' => $this->descriptiveName,
            'country_iso' => $this->countryIso,
        ];
    }
}

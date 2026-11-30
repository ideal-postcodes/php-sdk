<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * PlaceResponseResult
 *
 * @phpstan-import-type PlaceSuggestionArray from PlaceSuggestion
 * @phpstan-type PlaceResultArray array{hits: list<PlaceSuggestionArray>}
 *
 * @implements ResponseContract<PlaceResultArray>
 */
final class PlaceResult implements ResponseContract
{
    /** @use ArrayAccessible<PlaceResultArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * List of up to 10 matching places
         *
         * @var list<PlaceSuggestion>
         */
        public readonly mixed $hits,
    ) {}

    /**
     * @param  PlaceResultArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            hits: self::map($attributes['hits'] ?? [], static fn ($item) => self::object($item, self::hydrateHit(...))),
        );
    }

    public function toArray(): array
    {
        return [
            'hits' => self::exportList($this->hits),
        ];
    }

    /**
     * @param  PlaceSuggestionArray  $value
     */
    private static function hydrateHit(array $value): PlaceSuggestion
    {
        /** @var PlaceSuggestionArray $variant */
        $variant = $value;

        return PlaceSuggestion::from($variant);
    }
}

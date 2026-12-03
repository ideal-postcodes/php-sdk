<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * AutocompleteResponseResult
 *
 * @phpstan-import-type AddressSuggestionArray from AddressSuggestion
 * @phpstan-import-type UkAddressSuggestionArray from UkAddressSuggestion
 * @phpstan-type AutocompleteResultArray array{hits: list<UkAddressSuggestionArray|AddressSuggestionArray>}
 *
 * @implements ResponseContract<AutocompleteResultArray>
 */
final class AutocompleteResult implements ResponseContract
{
    /** @use ArrayAccessible<AutocompleteResultArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * UK hits (the default `GBR` context) take the UK Address Suggestion shape, with `udprn`, optional `umprn` and populated `urls`. Hits in other contexts take the Address Suggestion shape, whose `urls` is empty.
         *
         * @var list<UkAddressSuggestion|AddressSuggestion>
         */
        public readonly mixed $hits,
    ) {}

    /**
     * @param  AutocompleteResultArray  $attributes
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
     * @param  UkAddressSuggestionArray|AddressSuggestionArray  $value
     */
    private static function hydrateHit(array $value): UkAddressSuggestion|AddressSuggestion
    {
        if (self::matches($value, [], ['id', 'suggestion', 'udprn', 'urls'])) {
            /** @var UkAddressSuggestionArray $variant */
            $variant = $value;

            return UkAddressSuggestion::from($variant);
        }

        /** @var AddressSuggestionArray $variant */
        $variant = $value;

        return AddressSuggestion::from($variant);
    }
}

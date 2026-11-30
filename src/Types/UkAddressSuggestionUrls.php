<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * URLs
 *
 * @phpstan-type UkAddressSuggestionUrlsArray array{udprn: string, umprn?: string}
 *
 * @implements ResponseContract<UkAddressSuggestionUrlsArray>
 */
final class UkAddressSuggestionUrls implements ResponseContract
{
    /** @use ArrayAccessible<UkAddressSuggestionUrlsArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * URL to retrieve the entire details for a given address suggestion by the UDPRN
         *
         * @var string
         */
        public readonly mixed $udprn,
        /**
         * Optionally returned field, to retrieve the entire details for a suggested Multiple Residence household
         *
         * @var string|null
         */
        public readonly mixed $umprn,
    ) {}

    /**
     * @param  UkAddressSuggestionUrlsArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            udprn: self::string($attributes['udprn'] ?? null),
            umprn: self::string($attributes['umprn'] ?? null),
        );
    }

    public function toArray(): array
    {
        $array = [
            'udprn' => $this->udprn,
        ];

        if ($this->umprn !== null) {
            $array['umprn'] = $this->umprn;
        }

        return $array;
    }
}

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Invalid Phone Number Object
 *
 * @phpstan-type InvalidPhoneNumberArray array{valid: false, national_format: null|null, international_format: null|null, iso_country: null|null, iso_country_2: null|null, country: null|null, current_carrier?: null|null, original_carrier?: null|null}
 *
 * @implements ResponseContract<InvalidPhoneNumberArray>
 */
final class InvalidPhoneNumber implements ResponseContract
{
    /** @use ArrayAccessible<InvalidPhoneNumberArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * `false`: the number cannot be parsed or is not a valid phone number. Every other field is null
         *
         * @var false
         */
        public readonly mixed $valid,
        /**
         * Phone number formatted to local standard
         *
         * @var null
         */
        public readonly mixed $nationalFormat,
        /**
         * Phone number formatted to international standard
         *
         * @var null
         */
        public readonly mixed $internationalFormat,
        /**
         * Country code in 3-letter ISO format
         *
         * @var null
         */
        public readonly mixed $isoCountry,
        /**
         * Country code in 2-letter ISO format
         *
         * @var null
         */
        public readonly mixed $isoCountry2,
        /**
         * Full country name
         *
         * @var null
         */
        public readonly mixed $country,
        /**
         * Representation of current phone carrier information like network code, name, country, network type
         *
         * @var null
         */
        public readonly mixed $currentCarrier,
        /**
         * Representation of original phone carrier information like network code, name, country, network type
         *
         * @var null
         */
        public readonly mixed $originalCarrier,
    ) {}

    /**
     * @param  InvalidPhoneNumberArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            valid: $attributes['valid'] ?? null,
            nationalFormat: $attributes['national_format'] ?? null,
            internationalFormat: $attributes['international_format'] ?? null,
            isoCountry: $attributes['iso_country'] ?? null,
            isoCountry2: $attributes['iso_country_2'] ?? null,
            country: $attributes['country'] ?? null,
            currentCarrier: $attributes['current_carrier'] ?? null,
            originalCarrier: $attributes['original_carrier'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'valid' => $this->valid,
            'national_format' => $this->nationalFormat,
            'international_format' => $this->internationalFormat,
            'iso_country' => $this->isoCountry,
            'iso_country_2' => $this->isoCountry2,
            'country' => $this->country,
        ];
    }
}

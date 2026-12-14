<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Phone Number Object
 *
 * @phpstan-import-type CarrierArray from Carrier
 * @phpstan-type PhoneNumberArray array{valid: true, national_format: string, international_format: string, iso_country: string, iso_country_2: string, country: string, current_carrier: CarrierArray|null, original_carrier: CarrierArray|null}
 *
 * @implements ResponseContract<PhoneNumberArray>
 */
final class PhoneNumber implements ResponseContract
{
    /** @use ArrayAccessible<PhoneNumberArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * `true`: the number is a valid phone number, described by the other fields
         *
         * @var true
         */
        public readonly mixed $valid,
        /**
         * Phone number formatted to local standard
         *
         * @var string
         */
        public readonly mixed $nationalFormat,
        /**
         * Phone number formatted to international standard
         *
         * @var string
         */
        public readonly mixed $internationalFormat,
        /**
         * Country code in 3-letter ISO format
         *
         * @var string
         */
        public readonly mixed $isoCountry,
        /**
         * Country code in 2-letter ISO format
         *
         * @var string
         */
        public readonly mixed $isoCountry2,
        /**
         * Full country name
         *
         * @var string
         */
        public readonly mixed $country,
        /**
         * Representation of current phone carrier information like network code, name, country, network type
         *
         * @var Carrier|null
         */
        public readonly mixed $currentCarrier,
        /**
         * Representation of original phone carrier information like network code, name, country, network type
         *
         * @var Carrier|null
         */
        public readonly mixed $originalCarrier,
    ) {}

    /**
     * @param  PhoneNumberArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            valid: $attributes['valid'] ?? null,
            nationalFormat: self::string($attributes['national_format'] ?? null),
            internationalFormat: self::string($attributes['international_format'] ?? null),
            isoCountry: self::string($attributes['iso_country'] ?? null),
            isoCountry2: self::string($attributes['iso_country_2'] ?? null),
            country: self::string($attributes['country'] ?? null),
            currentCarrier: self::object($attributes['current_carrier'] ?? null, Carrier::from(...)),
            originalCarrier: self::object($attributes['original_carrier'] ?? null, Carrier::from(...)),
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
            'current_carrier' => $this->currentCarrier === null ? null : self::export($this->currentCarrier),
            'original_carrier' => $this->originalCarrier === null ? null : self::export($this->originalCarrier),
        ];
    }
}

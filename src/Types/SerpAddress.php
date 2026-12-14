<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Canada Post Validated Address
 *
 * A Canadian address matched against Canada Post address data, refreshed monthly.
 *
 * Conventions:
 *
 * - Returned only for a matched address. The record has no stable identifier.
 * - Values are upper case ASCII as Canada Post data spells them. Accents are not returned (`MONTREAL`), and French street types and directions come back in English form after the street name (`NOTRE-DAME ST E`).
 * - No field is null. A value not present is an empty string `""`.
 * - Validation corrects and assigns postal codes, but a matched address with a correct postal code can still carry the municipality as submitted.
 *
 * @phpstan-type SerpAddressArray array{dataset: 'serp', country: 'Canada', country_iso: 'CAN', country_iso_2: 'CA', address_line: string, last_line: string, municipality: string, province_code: string, postal_code: string, civic_number: string, unit_number: string, street_name: string, street_type: string, street_direction: string, codes: list<'postal_code_assigned'|'postal_code_corrected'|'municipality_changed'|'province_changed'|'street_corrected'>}
 *
 * @implements ResponseContract<SerpAddressArray>
 */
final class SerpAddress implements ResponseContract
{
    /** @use ArrayAccessible<SerpAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Identifies the address as validated against Canada Post data
         *
         * @var 'serp'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Canada'
         */
        public readonly mixed $country,
        /**
         * 3-letter country code (ISO 3166-1)
         *
         * @var 'CAN'
         */
        public readonly mixed $countryIso,
        /**
         * 2-letter country code (ISO 3166-1)
         *
         * @var 'CA'
         */
        public readonly mixed $countryIso2,
        /**
         * Standardised delivery address line: civic number and street (`100 QUEEN ST W`). A unit number submitted on the first address line stays on this line.
         *
         * @var string
         */
        public readonly mixed $addressLine,
        /**
         * Standardised last line: municipality, province code and postal code (`TORONTO ON M5H 2N2`).
         *
         * @var string
         */
        public readonly mixed $lastLine,
        /**
         * Municipality.
         *
         * @var string
         */
        public readonly mixed $municipality,
        /**
         * Two letter province or territory code (`ON`).
         *
         * @var string
         */
        public readonly mixed $provinceCode,
        /**
         * Postal code, with a space between the forward sortation area and the local delivery unit (`M5H 2N2`).
         *
         * @var string
         */
        public readonly mixed $postalCode,
        /**
         * Civic number.
         *
         * @var string
         */
        public readonly mixed $civicNumber,
        /**
         * Unit or suite number.
         *
         * @var string
         */
        public readonly mixed $unitNumber,
        /**
         * Street name.
         *
         * @var string
         */
        public readonly mixed $streetName,
        /**
         * Street type (`ST`, `AVE`).
         *
         * @var string
         */
        public readonly mixed $streetType,
        /**
         * Street direction following the street name (`W`).
         *
         * @var string
         */
        public readonly mixed $streetDirection,
        /**
         * What validation changed or added. Empty array `[]` when nothing changed.
         *
         * @var list<'postal_code_assigned'|'postal_code_corrected'|'municipality_changed'|'province_changed'|'street_corrected'>
         */
        public readonly mixed $codes,
    ) {}

    /**
     * @param  SerpAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            dataset: $attributes['dataset'] ?? null,
            country: $attributes['country'] ?? null,
            countryIso: $attributes['country_iso'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
            addressLine: self::string($attributes['address_line'] ?? null),
            lastLine: self::string($attributes['last_line'] ?? null),
            municipality: self::string($attributes['municipality'] ?? null),
            provinceCode: self::string($attributes['province_code'] ?? null),
            postalCode: self::string($attributes['postal_code'] ?? null),
            civicNumber: self::string($attributes['civic_number'] ?? null),
            unitNumber: self::string($attributes['unit_number'] ?? null),
            streetName: self::string($attributes['street_name'] ?? null),
            streetType: self::string($attributes['street_type'] ?? null),
            streetDirection: self::string($attributes['street_direction'] ?? null),
            codes: $attributes['codes'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'dataset' => $this->dataset,
            'country' => $this->country,
            'country_iso' => $this->countryIso,
            'country_iso_2' => $this->countryIso2,
            'address_line' => $this->addressLine,
            'last_line' => $this->lastLine,
            'municipality' => $this->municipality,
            'province_code' => $this->provinceCode,
            'postal_code' => $this->postalCode,
            'civic_number' => $this->civicNumber,
            'unit_number' => $this->unitNumber,
            'street_name' => $this->streetName,
            'street_type' => $this->streetType,
            'street_direction' => $this->streetDirection,
            'codes' => $this->codes,
        ];
    }
}

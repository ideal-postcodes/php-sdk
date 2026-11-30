<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Belgium FOD BOSA Address
 *
 * A Belgian address from BeSt Address, the open address register published by FOD BOSA (Federal Public Service Policy and Support), covering Flanders, Wallonia and the Brussels Capital Region. Each address carries its street, house number and, where one exists, box number, the municipality (`municipality_id` is the NIS code), `postcode`, `region_code` and coordinates in both WGS84 (`epsg_4326_*`, mirrored as numeric `latitude` and `longitude`) and Belgian Lambert 72 (`epsg_31370_*`, in metres). Street, municipality and post town names come in Dutch, French and German. FOD BOSA publishes around 6.6 million current addresses and refreshes them weekly.
 *
 * Conventions:
 *
 * - One record per address point per language. The API emits an address once for each language in which it has a street name, or, for the few rows with no street name in any language, each language in which it has a municipality name. A bilingual Brussels address therefore exists as both a Dutch and a French record, sharing `address_id` but differing in `id`, `language` and `line_1`. `id` is `fodbosa_` followed by `address_id`, `street_id`, `municipality_id` and the language code, pipe separated (`fodbosa_1000000|3048|21007|fr`). The resolve endpoints read the trailing language code to find the record.
 * - Every property is always present. A value the register does not hold is an empty string `""`, never null. `latitude` and `longitude` are empty strings when the WGS84 pair does not parse.
 * - `line_1` is the street name and `house_number` joined by a space, with the box number appended after ` - ` and prefixed `bus` in Dutch and German or `boîte` in French: `rue Rodenbach 5 - boîte bt08`. Absent parts are dropped with their separator. There are no further address lines.
 * - `streetname_*` and `municipality_name_*` keep FOD BOSA's casing. `postname_*` is title cased because the register supplies it in upper case (`GENT` becomes `Gent`). The street name inside `line_1` is normalised further: double quotes and a trailing parenthetical are removed, and in French the leading street type is lower cased, so a `streetname_fr` of `Rue Rodenbach` appears in `line_1` as `rue Rodenbach`.
 * - Only `current` addresses are indexed. The register's `proposed`, `retired` and `rejected` records, around 7% of the file, are not served.
 * - FOD BOSA re-surveys address points between vintages, so a coordinate can move by a metre or so between weekly refreshes.
 *
 * @phpstan-type FodbosaAddressArray array{id: string, dataset: 'fodbosa', country: 'Belgium', country_iso: 'BEL', country_iso_2: 'BE', language: 'de'|'fr'|'nl', address: string, line_1: string, latitude: string|float|int, longitude: string|float|int, epsg_31370_x: string, epsg_31370_y: string, epsg_4326_lat: string, epsg_4326_lon: string, address_id: string, box_number: string, house_number: string, municipality_id: string, municipality_name_de: string, municipality_name_fr: string, municipality_name_nl: string, postcode: string, postname_fr: string, postname_nl: string, street_id: string, streetname_de: string, streetname_fr: string, streetname_nl: string, region_code: string, status: string}
 *
 * @implements ResponseContract<FodbosaAddressArray>
 */
final class FodbosaAddress implements ResponseContract
{
    /** @use ArrayAccessible<FodbosaAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Dataset the address originates from.
         *
         * @var 'fodbosa'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Belgium'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'BEL'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'BE'
         */
        public readonly mixed $countryIso2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'de'|'fr'|'nl'
         */
        public readonly mixed $language,
        /**
         * House number, duplicated from `house_number` for consistency with other datasets. It does not identify the address on its own: boxes on the same number differ only by `box_number`.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * First address line. Street name, house number and, where present, box number, rendered in the address language.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * The latitude of the address or postcode (WGS84).
         *
         * @var string|float
         */
        public readonly mixed $latitude,
        /**
         * The longitude of the address or postcode (WGS84).
         *
         * @var string|float
         */
        public readonly mixed $longitude,
        /**
         * X coordinate of the address in the BD72 / Belgian Lambert 72 (EPSG:31370) coordinate system.
         *
         * @var string
         */
        public readonly mixed $epsg31370X,
        /**
         * Y coordinate of the address in the BD72 / Belgian Lambert 72 (EPSG:31370) coordinate system.
         *
         * @var string
         */
        public readonly mixed $epsg31370Y,
        /**
         * Latitude of the address in the WGS84 (EPSG:4326) coordinate system. String form of `latitude`.
         *
         * @var string
         */
        public readonly mixed $epsg4326Lat,
        /**
         * Longitude of the address in the WGS84 (EPSG:4326) coordinate system. String form of `longitude`.
         *
         * @var string
         */
        public readonly mixed $epsg4326Lon,
        /**
         * Address local identifier assigned by the data supplier.
         *
         * @var string
         */
        public readonly mixed $addressId,
        /**
         * Box or apartment number.
         *
         * @var string
         */
        public readonly mixed $boxNumber,
        /**
         * House number.
         *
         * @var string
         */
        public readonly mixed $houseNumber,
        /**
         * Municipality local identifier (NIS code) assigned by the data supplier.
         *
         * @var string
         */
        public readonly mixed $municipalityId,
        /**
         * Municipality name in German.
         *
         * @var string
         */
        public readonly mixed $municipalityNameDe,
        /**
         * Municipality name in French.
         *
         * @var string
         */
        public readonly mixed $municipalityNameFr,
        /**
         * Municipality name in Dutch.
         *
         * @var string
         */
        public readonly mixed $municipalityNameNl,
        /**
         * Postal code. 4 digits, first digit non-zero.
         *
         * @var string
         */
        public readonly mixed $postcode,
        /**
         * Post town name in French.
         *
         * @var string
         */
        public readonly mixed $postnameFr,
        /**
         * Post town name in Dutch.
         *
         * @var string
         */
        public readonly mixed $postnameNl,
        /**
         * Street local identifier assigned by the data supplier.
         *
         * @var string
         */
        public readonly mixed $streetId,
        /**
         * Street name in German.
         *
         * @var string
         */
        public readonly mixed $streetnameDe,
        /**
         * Street name in French.
         *
         * @var string
         */
        public readonly mixed $streetnameFr,
        /**
         * Street name in Dutch.
         *
         * @var string
         */
        public readonly mixed $streetnameNl,
        /**
         * ISO 3166-2 code of the region in which the address is located. One of `BE-BRU` (Brussels Capital Region), `BE-VLG` (Flanders) or `BE-WAL` (Wallonia).
         *
         * @var string
         */
        public readonly mixed $regionCode,
        /**
         * Address lifecycle status assigned by the data supplier. Only `current` addresses are indexed and served, so this is always `current`. The supplier's remaining codes (`proposed`, `reserved`, `retired`, `rejected`) are filtered out.
         *
         * @var string
         */
        public readonly mixed $status,
    ) {}

    /**
     * @param  FodbosaAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            country: $attributes['country'] ?? null,
            countryIso: $attributes['country_iso'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
            language: $attributes['language'] ?? null,
            address: self::string($attributes['address'] ?? null),
            line1: self::string($attributes['line_1'] ?? null),
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            epsg31370X: self::string($attributes['epsg_31370_x'] ?? null),
            epsg31370Y: self::string($attributes['epsg_31370_y'] ?? null),
            epsg4326Lat: self::string($attributes['epsg_4326_lat'] ?? null),
            epsg4326Lon: self::string($attributes['epsg_4326_lon'] ?? null),
            addressId: self::string($attributes['address_id'] ?? null),
            boxNumber: self::string($attributes['box_number'] ?? null),
            houseNumber: self::string($attributes['house_number'] ?? null),
            municipalityId: self::string($attributes['municipality_id'] ?? null),
            municipalityNameDe: self::string($attributes['municipality_name_de'] ?? null),
            municipalityNameFr: self::string($attributes['municipality_name_fr'] ?? null),
            municipalityNameNl: self::string($attributes['municipality_name_nl'] ?? null),
            postcode: self::string($attributes['postcode'] ?? null),
            postnameFr: self::string($attributes['postname_fr'] ?? null),
            postnameNl: self::string($attributes['postname_nl'] ?? null),
            streetId: self::string($attributes['street_id'] ?? null),
            streetnameDe: self::string($attributes['streetname_de'] ?? null),
            streetnameFr: self::string($attributes['streetname_fr'] ?? null),
            streetnameNl: self::string($attributes['streetname_nl'] ?? null),
            regionCode: self::string($attributes['region_code'] ?? null),
            status: self::string($attributes['status'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'dataset' => $this->dataset,
            'country' => $this->country,
            'country_iso' => $this->countryIso,
            'country_iso_2' => $this->countryIso2,
            'language' => $this->language,
            'address' => $this->address,
            'line_1' => $this->line1,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'epsg_31370_x' => $this->epsg31370X,
            'epsg_31370_y' => $this->epsg31370Y,
            'epsg_4326_lat' => $this->epsg4326Lat,
            'epsg_4326_lon' => $this->epsg4326Lon,
            'address_id' => $this->addressId,
            'box_number' => $this->boxNumber,
            'house_number' => $this->houseNumber,
            'municipality_id' => $this->municipalityId,
            'municipality_name_de' => $this->municipalityNameDe,
            'municipality_name_fr' => $this->municipalityNameFr,
            'municipality_name_nl' => $this->municipalityNameNl,
            'postcode' => $this->postcode,
            'postname_fr' => $this->postnameFr,
            'postname_nl' => $this->postnameNl,
            'street_id' => $this->streetId,
            'streetname_de' => $this->streetnameDe,
            'streetname_fr' => $this->streetnameFr,
            'streetname_nl' => $this->streetnameNl,
            'region_code' => $this->regionCode,
            'status' => $this->status,
        ];
    }
}

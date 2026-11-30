<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * HERE Address
 *
 * An address from HERE Technologies' map data, covering 230 countries and territories across twelve regional datasets named in `dataset`. Each address carries its address lines, house number (`address`), street name, HERE's administrative hierarchy (`order1_name`, `order2_name`, `order8_name`, `builtup_name`), a postal code where the country has one, display and delivery coordinates and, where HERE holds them, the building, unit, level and unit name. Depth varies by country, from building level down to region level only. HERE refreshes the data quarterly.
 *
 * Conventions:
 *
 * - A record is one of four kinds, named after the dataset in `id`: `ap` an address point, `ar` an address range, `poi` a point of interest, `loc` a locality. Postal Addressing records are `pap` and `par`.
 * - `id` is the dataset, the kind, HERE's key and the language code. A range id carries a further segment holding the interpolated house number (`herewe_ar|74024700!27769096|8|de`).
 * - Text fields are empty strings, never null. Coordinates are empty strings when absent.
 * - Only `line_1` and `line_2` are ever populated. `line_1` is the building name line where the record has one, otherwise the street line. Ranges, points of interest and localities produce at most one line.
 * - Casing is as HERE ships it. Only the Postal Addressing fields are title cased.
 * - `language` is the ISO 639-1 code for the record. A street named in more than one language yields one record per language, identical but for the language segment of `id`.
 *
 * @phpstan-type HereAddressArray array{id: string, country_iso: string, dataset: 'herewe'|'heret'|'heresa'|'hereo'|'herena'|'heremeas'|'heremea'|'herem'|'herei'|'herehk'|'hereee'|'hereap', language: string, line_1: string, line_2: string, line_3: string, line_4: string, line_5: string, address: string, delivery_latitude: string|float|int, delivery_longitude: string|float|int, building_name: string, latitude: string|float|int, longitude: string|float|int, street_name: string, postal_code: string, order1_name: string, order2_name: string, order8_name: string, builtup_name: string, poi_name: string, building_unit_name: string, level_name: string, unit_name: string, suppl_address_info: string, building_grp_name: string}
 *
 * @implements ResponseContract<HereAddressArray>
 */
final class HereAddress implements ResponseContract
{
    /** @use ArrayAccessible<HereAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Three character country code based on ISO Standard 3166.
         *
         * @var string
         */
        public readonly mixed $countryIso,
        /**
         * HERE regional dataset the address was sourced from.
         *
         * @var 'herewe'|'heret'|'heresa'|'hereo'|'herena'|'heremeas'|'heremea'|'herem'|'herei'|'herehk'|'hereee'|'hereap'
         */
        public readonly mixed $dataset,
        /**
         * ISO 639-1 language code of the record, mapped down from HERE's three-letter code. Taken from the address point, the road for a range, the point of interest or the administrative place for a locality.
         *
         * @var string
         */
        public readonly mixed $language,
        /**
         * First address line.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line.
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Third address line. Always the empty string `""` for HERE records, which produce at most two lines.
         *
         * @var string
         */
        public readonly mixed $line3,
        /**
         * Fourth address line. Always the empty string `""` for HERE records, which produce at most two lines.
         *
         * @var string
         */
        public readonly mixed $line4,
        /**
         * Fifth address line. Always the empty string `""` for HERE records, which produce at most two lines.
         *
         * @var string
         */
        public readonly mixed $line5,
        /**
         * Address / House Number uniquely identifying the address along the specified road link.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * @var string|float
         */
        public readonly mixed $deliveryLatitude,
        /**
         * @var string|float
         */
        public readonly mixed $deliveryLongitude,
        /**
         * Name of the Building to which the Point Address is associated.
         *
         * @var string
         */
        public readonly mixed $buildingName,
        /**
         * @var string|float
         */
        public readonly mixed $latitude,
        /**
         * @var string|float
         */
        public readonly mixed $longitude,
        /**
         * The full spelling of the street name, including Prefix, Base Name, Suffix, Street Type, and Direction on Sign.
         *
         * @var string
         */
        public readonly mixed $streetName,
        /**
         * Full postal code; could be numeric or alphanumeric postal code.
         *
         * @var string
         */
        public readonly mixed $postalCode,
        /**
         * Identifies the highest administrative level in which a country can be subdivided.
         *
         * @var string
         */
        public readonly mixed $order1Name,
        /**
         * Identifies an intermediate administrative level of a country and is a sub-division of an Order-1 area. Only countries with a five (or more) level administrative hierarchy have Order-2 administrative levels defined. This feature can be used for destination selection and map display.
         *
         * @var string
         */
        public readonly mixed $order2Name,
        /**
         * Identifies the lowest level of the country's administrative hierarchy that is present country-wide. (No gaps exist in the coverage.)
         *
         * @var string
         */
        public readonly mixed $order8Name,
        /**
         * Identifies the lowest administrative level for a country. This level does not cover the entire country, (as opposed to the Order-8 Area level which does cover the entire country). This feature should be used in conjunction with Zone and Order-8 Area for destination selection. The Built-up Area polygon, as published in RDF_CARTO, can also be used for map display.
         *
         * @var string
         */
        public readonly mixed $builtupName,
        /**
         * Name of the point of interest. Populated for point of interest records only.
         *
         * @var string
         */
        public readonly mixed $poiName,
        /**
         * Name of the Building associated with a Micro Point Address.
         *
         * @var string
         */
        public readonly mixed $buildingUnitName,
        /**
         * Name of floor or level within a building associated with a Micro Point Address.
         *
         * @var string
         */
        public readonly mixed $levelName,
        /**
         * Name of the unit (suite, etc) associated with a Micro Point Address.
         *
         * @var string
         */
        public readonly mixed $unitName,
        /**
         * Additional address or building information.
         *
         * @var string
         */
        public readonly mixed $supplAddressInfo,
        /**
         * Name of the group of buildings with which the address is associated.
         *
         * @var string
         */
        public readonly mixed $buildingGrpName,
    ) {}

    /**
     * @param  HereAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            countryIso: self::string($attributes['country_iso'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            language: self::string($attributes['language'] ?? null),
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            line3: self::string($attributes['line_3'] ?? null),
            line4: self::string($attributes['line_4'] ?? null),
            line5: self::string($attributes['line_5'] ?? null),
            address: self::string($attributes['address'] ?? null),
            deliveryLatitude: $attributes['delivery_latitude'] ?? null,
            deliveryLongitude: $attributes['delivery_longitude'] ?? null,
            buildingName: self::string($attributes['building_name'] ?? null),
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            streetName: self::string($attributes['street_name'] ?? null),
            postalCode: self::string($attributes['postal_code'] ?? null),
            order1Name: self::string($attributes['order1_name'] ?? null),
            order2Name: self::string($attributes['order2_name'] ?? null),
            order8Name: self::string($attributes['order8_name'] ?? null),
            builtupName: self::string($attributes['builtup_name'] ?? null),
            poiName: self::string($attributes['poi_name'] ?? null),
            buildingUnitName: self::string($attributes['building_unit_name'] ?? null),
            levelName: self::string($attributes['level_name'] ?? null),
            unitName: self::string($attributes['unit_name'] ?? null),
            supplAddressInfo: self::string($attributes['suppl_address_info'] ?? null),
            buildingGrpName: self::string($attributes['building_grp_name'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'country_iso' => $this->countryIso,
            'dataset' => $this->dataset,
            'language' => $this->language,
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'line_3' => $this->line3,
            'line_4' => $this->line4,
            'line_5' => $this->line5,
            'address' => $this->address,
            'delivery_latitude' => $this->deliveryLatitude,
            'delivery_longitude' => $this->deliveryLongitude,
            'building_name' => $this->buildingName,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'street_name' => $this->streetName,
            'postal_code' => $this->postalCode,
            'order1_name' => $this->order1Name,
            'order2_name' => $this->order2Name,
            'order8_name' => $this->order8Name,
            'builtup_name' => $this->builtupName,
            'poi_name' => $this->poiName,
            'building_unit_name' => $this->buildingUnitName,
            'level_name' => $this->levelName,
            'unit_name' => $this->unitName,
            'suppl_address_info' => $this->supplAddressInfo,
            'building_grp_name' => $this->buildingGrpName,
        ];
    }
}

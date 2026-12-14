<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Ireland ECAF Address
 *
 * ECAF is the Eircode Address File, which holds one record per Irish postal address. English and Irish language versions of each address are indexed separately and distinguished by `language`.
 *
 * Unavailable elements are returned as an empty string, never `null`. ECAF carries no coordinates, so `longitude` and `latitude` are always empty strings - use `EcadAddress` for geolocated Irish addresses.
 *
 * @phpstan-type EcafAddressArray array{id: string, dataset: 'ecaf', country_iso: 'IRL', country_iso_2: 'IE', country: 'Ireland', language: 'en'|'ga', line_1: string, line_2: string, line_3: string, line_4: string, line_5: string, line_6: string, line_7: string, line_8: string, line_9: string, department: string, organisation: string, sub_building_name: string, building_name: string, building_number: string, building_group: string, primary_thoroughfare: string, secondary_thoroughfare: string, primary_locality: string, secondary_locality: string, tertiary_locality: string, post_county: string, eircode: string, address_reference: string, longitude: string|float|int, latitude: string|float|int, ecaf_id?: string}
 *
 * @implements ResponseContract<EcafAddressArray>
 */
final class EcafAddress implements ResponseContract
{
    /** @use ArrayAccessible<EcafAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'ecaf'
         */
        public readonly mixed $dataset,
        /**
         * 3-letter country code (ISO 3166-1)
         *
         * @var 'IRL'
         */
        public readonly mixed $countryIso,
        /**
         * 2-letter country code (ISO 3166-1)
         *
         * @var 'IE'
         */
        public readonly mixed $countryIso2,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Ireland'
         */
        public readonly mixed $country,
        /**
         * Language represented by 2-letter ISO Code (639-1)
         *
         * @var 'en'|'ga'
         */
        public readonly mixed $language,
        /**
         * Address Line 1
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Address Line 2
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Address Line 3
         *
         * @var string
         */
        public readonly mixed $line3,
        /**
         * Address Line 4
         *
         * @var string
         */
        public readonly mixed $line4,
        /**
         * Address Line 5
         *
         * @var string
         */
        public readonly mixed $line5,
        /**
         * Address Line 6
         *
         * @var string
         */
        public readonly mixed $line6,
        /**
         * Address Line 7
         *
         * @var string
         */
        public readonly mixed $line7,
        /**
         * Address Line 8
         *
         * @var string
         */
        public readonly mixed $line8,
        /**
         * Address Line 9
         *
         * @var string
         */
        public readonly mixed $line9,
        /**
         * The department or division within an organisation, e.g. `Accounts Department`. If the department element exists, then the organisation must also exist.
         *
         * @var string
         */
        public readonly mixed $department,
        /**
         * Organisation name, e.g. `Oak Tree Limited`.
         *
         * @var string
         */
        public readonly mixed $organisation,
        /**
         * The sub-building refers to an apartment, flat or unit within a building, e.g. `Flat 1`.
         *
         * @var string
         */
        public readonly mixed $subBuildingName,
        /**
         * The name given to the building, e.g. `Rose Cottage`. Prepended by sub building, if any, when the sub building does not appear on a line to itself. The building name is omitted if it is the same as either the Organisation or Building Group.
         *
         * @var string
         */
        public readonly mixed $buildingName,
        /**
         * A number associated with the whole building. The building number may have a numeric and an alphanumeric component, which are concatenated e.g. 2A, or alternatively will have a simple building number or a complex building number. The building number always relates to the whole building and not a sub-unit within it. A complex building number may be one of the following: - Dual. Two numbers separated by '/' e.g. 63/64 = 63, 64 - Sequence. An odd or even sequence of numbers with lower and upper bound separated by an underscore '_' e.g. `1_5` = 1,3,5 and `2_6` = 2,4,6 - Range. A range of consecutive numbers with lower and upper bound separated by a dash '-' e.g. `63-66` = 63, 64, 65, 66 The building number never appears on a line by itself and can prepend Building Group, Primary Thoroughfare or Primary Locality.
         *
         * @var string
         */
        public readonly mixed $buildingNumber,
        /**
         * A building group is a collection of buildings with a collective name, located on or near the same thoroughfare, e.g. `Marrian Terrace`.
         *
         * @var string
         */
        public readonly mixed $buildingGroup,
        /**
         * The name of the thoroughfare on which premises are located, e.g. `Griffith Road`. It may appear on a line by itself or be appended to either a sub building or building number.
         *
         * @var string
         */
        public readonly mixed $primaryThoroughfare,
        /**
         * It is never present without a primary thoroughfare. The primary thoroughfare is dependent on the secondary thoroughfare and appears before the secondary thoroughfare in any address.
         *
         * @var string
         */
        public readonly mixed $secondaryThoroughfare,
        /**
         * First locality elements which can refer to areas, districts, industrial estates, towns, etc.
         *
         * @var string
         */
        public readonly mixed $primaryLocality,
        /**
         * Never present without a primary locality. The secondary locality has a wider geographic scope than the primary locality.
         *
         * @var string
         */
        public readonly mixed $secondaryLocality,
        /**
         * Also known as the Post Town.
         *
         * @var string
         */
        public readonly mixed $tertiaryLocality,
        /**
         * One of the 26 Counties in the Republic of Ireland. These counties are sub-national divisions used for the purposes of administrative, geographical and political demarcation. Post County is the County associated with the Post Town, not the geographic county in which the building is located. The Post County is normally used as part of the Postal Address with some exceptions e.g. Dublin Postal Districts where the Post County is not used and some Post Towns (e.g. Tipperary, Kildare, etc.) that have the same name as the Post County.
         *
         * @var string
         */
        public readonly mixed $postCounty,
        /**
         * The seven-character Eircode has an A65 F4E2 format. The Eircode is a mandatory address element. The last line of a Postal Address will contain the Eircode, displayed with a space. e.g. `A65 F4E2`.
         *
         * @var string
         */
        public readonly mixed $eircode,
        /**
         * The address reference is the An Post GeoDirectory address reference identifier used by the Universal Service Provider.
         *
         * @var string
         */
        public readonly mixed $addressReference,
        /**
         * The longitude of the address or postcode (WGS84).
         *
         * @var string|float
         */
        public readonly mixed $longitude,
        /**
         * The latitude of the address or postcode (WGS84).
         *
         * @var string|float
         */
        public readonly mixed $latitude,
        /**
         * The unique identifier in the ECAF is the `ecaf_id`. This unique identifier allows each address in the ECAF to be uniquely identified. It can also be used as an index once the data has been imported into a relational database. This is a numeric field that can store values from 0 to 2,147,483,647. It is represented as a number up to 10 digits long. All other fields in ECAF are alphanumeric.
         *
         * @var string|null
         */
        public readonly mixed $ecafId,
    ) {}

    /**
     * @param  EcafAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            countryIso: $attributes['country_iso'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
            country: $attributes['country'] ?? null,
            language: $attributes['language'] ?? null,
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            line3: self::string($attributes['line_3'] ?? null),
            line4: self::string($attributes['line_4'] ?? null),
            line5: self::string($attributes['line_5'] ?? null),
            line6: self::string($attributes['line_6'] ?? null),
            line7: self::string($attributes['line_7'] ?? null),
            line8: self::string($attributes['line_8'] ?? null),
            line9: self::string($attributes['line_9'] ?? null),
            department: self::string($attributes['department'] ?? null),
            organisation: self::string($attributes['organisation'] ?? null),
            subBuildingName: self::string($attributes['sub_building_name'] ?? null),
            buildingName: self::string($attributes['building_name'] ?? null),
            buildingNumber: self::string($attributes['building_number'] ?? null),
            buildingGroup: self::string($attributes['building_group'] ?? null),
            primaryThoroughfare: self::string($attributes['primary_thoroughfare'] ?? null),
            secondaryThoroughfare: self::string($attributes['secondary_thoroughfare'] ?? null),
            primaryLocality: self::string($attributes['primary_locality'] ?? null),
            secondaryLocality: self::string($attributes['secondary_locality'] ?? null),
            tertiaryLocality: self::string($attributes['tertiary_locality'] ?? null),
            postCounty: self::string($attributes['post_county'] ?? null),
            eircode: self::string($attributes['eircode'] ?? null),
            addressReference: self::string($attributes['address_reference'] ?? null),
            longitude: $attributes['longitude'] ?? null,
            latitude: $attributes['latitude'] ?? null,
            ecafId: self::string($attributes['ecaf_id'] ?? null),
        );
    }

    public function toArray(): array
    {
        $array = [
            'id' => $this->id,
            'dataset' => $this->dataset,
            'country_iso' => $this->countryIso,
            'country_iso_2' => $this->countryIso2,
            'country' => $this->country,
            'language' => $this->language,
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'line_3' => $this->line3,
            'line_4' => $this->line4,
            'line_5' => $this->line5,
            'line_6' => $this->line6,
            'line_7' => $this->line7,
            'line_8' => $this->line8,
            'line_9' => $this->line9,
            'department' => $this->department,
            'organisation' => $this->organisation,
            'sub_building_name' => $this->subBuildingName,
            'building_name' => $this->buildingName,
            'building_number' => $this->buildingNumber,
            'building_group' => $this->buildingGroup,
            'primary_thoroughfare' => $this->primaryThoroughfare,
            'secondary_thoroughfare' => $this->secondaryThoroughfare,
            'primary_locality' => $this->primaryLocality,
            'secondary_locality' => $this->secondaryLocality,
            'tertiary_locality' => $this->tertiaryLocality,
            'post_county' => $this->postCounty,
            'eircode' => $this->eircode,
            'address_reference' => $this->addressReference,
            'longitude' => $this->longitude,
            'latitude' => $this->latitude,
        ];

        if ($this->ecafId !== null) {
            $array['ecaf_id'] = $this->ecafId;
        }

        return $array;
    }
}

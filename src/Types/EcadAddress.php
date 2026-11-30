<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Ireland ECAD Address
 *
 * ECAD is the Eircode Address Database. It carries every ECAF postal address element plus GeoDirectory identifiers, building and organisation attributes, administrative area references and An Post sorting information. English and Irish language versions of each address are indexed separately and distinguished by `language`.
 *
 * Unavailable elements are returned as an empty string, never `null`.
 *
 * @phpstan-type EcadAddressArray array{id: string, dataset: 'ecad', country_iso: 'IRL', country_iso_2: 'IE', country: 'Ireland', language: 'en'|'ga', line_1: string, line_2: string, line_3: string, line_4: string, line_5: string, line_6: string, line_7: string, line_8: string, line_9: string, department: string, organisation: string, sub_building_name: string, building_name: string, building_number: string, building_group: string, primary_thoroughfare: string, secondary_thoroughfare: string, primary_locality: string, secondary_locality: string, tertiary_locality: string, post_county: string, eircode: string, address_reference: string, longitude: string|float|int, latitude: string|float|int, ecad_id?: string, organisation_id?: string, address_point_id?: string, building_id?: string, building_group_id?: string, primary_thoroughfare_id?: string, secondary_thoroughfare_id?: string, primary_locality_id?: string, secondary_locality_id?: string, post_town?: string, post_town_id?: string, post_county_id?: string, nua?: bool, gaeltacht?: bool, address_type?: string, building_address_type?: string, building_group_address_type?: string, primary_locality_address_type?: string, secondary_locality_address_type?: string, building_type?: string, holiday_home?: 'Y'|'N'|'', under_construction?: 'Y'|'N'|'', building_use?: 'R'|'C'|'B'|'U'|'', vacant?: 'Y'|'N'|'', org_vacant?: 'Y'|'N'|'', nace_code?: string, nace_category?: string, local_authority?: string, ded_id?: string, small_area_id?: string, townland_id?: string, gaeltacht_id?: string, postaim_presort_61?: string, postaim_presort_152?: string, publicity_post_zone?: string}
 *
 * @implements ResponseContract<EcadAddressArray>
 */
final class EcadAddress implements ResponseContract
{
    /** @use ArrayAccessible<EcadAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'ecad'
         */
        public readonly mixed $dataset,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'IRL'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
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
         * Language represented by 2 letter ISO Code (639-1)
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
         * The seven character Eircode has an A65 F4E2 format. The Eircode is a mandatory address element. The last line of a Postal Address will contain the Eircode, displayed with a space. e.g. `A65 F4E2`.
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
         * Unique ECAD identifier for the postal address. Up to 10 digits.
         *
         * @var string|null
         */
        public readonly mixed $ecadId,
        /**
         * GeoDirectory identifier for the organisation. Empty string if the address has no organisation.
         *
         * @var string|null
         */
        public readonly mixed $organisationId,
        /**
         * GeoDirectory identifier for the address point.
         *
         * @var string|null
         */
        public readonly mixed $addressPointId,
        /**
         * GeoDirectory identifier for the building.
         *
         * @var string|null
         */
        public readonly mixed $buildingId,
        /**
         * GeoDirectory identifier for the building group. Empty string if the address has no building group.
         *
         * @var string|null
         */
        public readonly mixed $buildingGroupId,
        /**
         * GeoDirectory identifier for the primary thoroughfare.
         *
         * @var string|null
         */
        public readonly mixed $primaryThoroughfareId,
        /**
         * GeoDirectory identifier for the secondary thoroughfare. Empty string if the address has no secondary thoroughfare.
         *
         * @var string|null
         */
        public readonly mixed $secondaryThoroughfareId,
        /**
         * GeoDirectory identifier for the primary locality. Empty string if the address has no primary locality.
         *
         * @var string|null
         */
        public readonly mixed $primaryLocalityId,
        /**
         * GeoDirectory identifier for the secondary locality. Empty string if the address has no secondary locality.
         *
         * @var string|null
         */
        public readonly mixed $secondaryLocalityId,
        /**
         * The name of the post town associated with the premises for postal delivery purposes. Returned in the language given by `language`, and mirrors `tertiary_locality` for this dataset.
         *
         * @var string|null
         */
        public readonly mixed $postTown,
        /**
         * GeoDirectory identifier for the post town.
         *
         * @var string|null
         */
        public readonly mixed $postTownId,
        /**
         * GeoDirectory identifier for the post county. Empty string if the address has no post county.
         *
         * @var string|null
         */
        public readonly mixed $postCountyId,
        /**
         * NUA means "non-unique address".
         *
         * @var bool|null
         */
        public readonly mixed $nua,
        /**
         * Gaeltacht refers to a district where the Irish government recognises that the Irish language is the predominant language.
         *
         * @var bool|null
         */
        public readonly mixed $gaeltacht,
        /**
         * Addresses points can assume one of the following values:
         *
         * @var string|null
         */
        public readonly mixed $addressType,
        /**
         * The building type can assume one of the following values:
         *
         * @var string|null
         */
        public readonly mixed $buildingAddressType,
        /**
         * The building group type can be:
         *
         * @var string|null
         */
        public readonly mixed $buildingGroupAddressType,
        /**
         * The locality type can be: - Rural Locality. This is generally a townland. - Industrial Estate. Industrial Estate, Industrial Park, Business Campus, etc. - Shopping District. Shopping Centre. - Housing Estate. Residential Housing Estate. - Village. Based on Census 2011 population < 1,500. - Town. Based on Census 2011 population > 1,500. - Urban Area. Wholly within a village/town/city e.g. Rathmines. - Suburban Locality. This is an area that is both rural and urban, as it is both a townland, and also an area name applied to houses in a town, as the town has extended partially into the townland.
         *
         * @var string|null
         */
        public readonly mixed $primaryLocalityAddressType,
        /**
         * The locality type can be: - Rural Locality. This is generally a townland. - Industrial Estate. Industrial Estate, Industrial Park, Business Campus, etc. - Shopping District. Shopping Centre. - Housing Estate. Residential Housing Estate. - Village. Based on Census 2011 population < 1,500. - Town. Based on Census 2011 population > 1,500. - Urban Area. Wholly within a village/town/city e.g. Rathmines. - Suburban Locality. This is an area that is both rural and urban, as it is both a townland, and also an area name applied to houses in a town, as the town has extended partially into the townland.
         *
         * @var string|null
         */
        public readonly mixed $secondaryLocalityAddressType,
        /**
         * Describes the type of building, e.g. detached, semi-detached, bungalow.
         *
         * @var string|null
         */
        public readonly mixed $buildingType,
        /**
         * A Yes/No field, indicating whether or not the building is a holiday home. Empty string if unknown.
         *
         * @var 'Y'|'N'|''|null
         */
        public readonly mixed $holidayHome,
        /**
         * A Yes/No field, indicating whether or not the building is under construction. Empty string if unknown.
         *
         * @var 'Y'|'N'|''|null
         */
        public readonly mixed $underConstruction,
        /**
         * Can be one of:
         *
         * @var 'R'|'C'|'B'|'U'|''|null
         */
        public readonly mixed $buildingUse,
        /**
         * A Yes/No field, indicating whether the building is vacant. Empty string if unknown.
         *
         * @var 'Y'|'N'|''|null
         */
        public readonly mixed $vacant,
        /**
         * A Yes/No field, indicating whether the organisation is vacant. Empty string if unknown or the address has no organisation.
         *
         * @var 'Y'|'N'|''|null
         */
        public readonly mixed $orgVacant,
        /**
         * The NACE Code for the Category.
         *
         * @var string|null
         */
        public readonly mixed $naceCode,
        /**
         * Name of the NACE Category
         *
         * @var string|null
         */
        public readonly mixed $naceCategory,
        /**
         * Name of local authority
         *
         * @var string|null
         */
        public readonly mixed $localAuthority,
        /**
         * Unique Identifier for the Electoral Division, from the 2017 data.
         *
         * @var string|null
         */
        public readonly mixed $dedId,
        /**
         * Unique Identifier for the Small Area, from the 2017 data.
         *
         * @var string|null
         */
        public readonly mixed $smallAreaId,
        /**
         * Unique Identifier for the townland, from the 2017 data.
         *
         * @var string|null
         */
        public readonly mixed $townlandId,
        /**
         * Unique Identifier for the Gaeltacht area, from the 2017 data. There are 7 Gaeltacht areas. Empty string if the address is not in a Gaeltacht.
         *
         * @var string|null
         */
        public readonly mixed $gaeltachtId,
        /**
         * An Post sorting information.
         *
         * @var string|null
         */
        public readonly mixed $postaimPresort61,
        /**
         * An Post sorting information.
         *
         * @var string|null
         */
        public readonly mixed $postaimPresort152,
        /**
         * An Post publicity post zone information.
         *
         * @var string|null
         */
        public readonly mixed $publicityPostZone,
    ) {}

    /**
     * @param  EcadAddressArray  $attributes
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
            ecadId: self::string($attributes['ecad_id'] ?? null),
            organisationId: self::string($attributes['organisation_id'] ?? null),
            addressPointId: self::string($attributes['address_point_id'] ?? null),
            buildingId: self::string($attributes['building_id'] ?? null),
            buildingGroupId: self::string($attributes['building_group_id'] ?? null),
            primaryThoroughfareId: self::string($attributes['primary_thoroughfare_id'] ?? null),
            secondaryThoroughfareId: self::string($attributes['secondary_thoroughfare_id'] ?? null),
            primaryLocalityId: self::string($attributes['primary_locality_id'] ?? null),
            secondaryLocalityId: self::string($attributes['secondary_locality_id'] ?? null),
            postTown: self::string($attributes['post_town'] ?? null),
            postTownId: self::string($attributes['post_town_id'] ?? null),
            postCountyId: self::string($attributes['post_county_id'] ?? null),
            nua: $attributes['nua'] ?? null,
            gaeltacht: $attributes['gaeltacht'] ?? null,
            addressType: self::string($attributes['address_type'] ?? null),
            buildingAddressType: self::string($attributes['building_address_type'] ?? null),
            buildingGroupAddressType: self::string($attributes['building_group_address_type'] ?? null),
            primaryLocalityAddressType: self::string($attributes['primary_locality_address_type'] ?? null),
            secondaryLocalityAddressType: self::string($attributes['secondary_locality_address_type'] ?? null),
            buildingType: self::string($attributes['building_type'] ?? null),
            holidayHome: $attributes['holiday_home'] ?? null,
            underConstruction: $attributes['under_construction'] ?? null,
            buildingUse: $attributes['building_use'] ?? null,
            vacant: $attributes['vacant'] ?? null,
            orgVacant: $attributes['org_vacant'] ?? null,
            naceCode: self::string($attributes['nace_code'] ?? null),
            naceCategory: self::string($attributes['nace_category'] ?? null),
            localAuthority: self::string($attributes['local_authority'] ?? null),
            dedId: self::string($attributes['ded_id'] ?? null),
            smallAreaId: self::string($attributes['small_area_id'] ?? null),
            townlandId: self::string($attributes['townland_id'] ?? null),
            gaeltachtId: self::string($attributes['gaeltacht_id'] ?? null),
            postaimPresort61: self::string($attributes['postaim_presort_61'] ?? null),
            postaimPresort152: self::string($attributes['postaim_presort_152'] ?? null),
            publicityPostZone: self::string($attributes['publicity_post_zone'] ?? null),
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

        if ($this->ecadId !== null) {
            $array['ecad_id'] = $this->ecadId;
        }

        if ($this->organisationId !== null) {
            $array['organisation_id'] = $this->organisationId;
        }

        if ($this->addressPointId !== null) {
            $array['address_point_id'] = $this->addressPointId;
        }

        if ($this->buildingId !== null) {
            $array['building_id'] = $this->buildingId;
        }

        if ($this->buildingGroupId !== null) {
            $array['building_group_id'] = $this->buildingGroupId;
        }

        if ($this->primaryThoroughfareId !== null) {
            $array['primary_thoroughfare_id'] = $this->primaryThoroughfareId;
        }

        if ($this->secondaryThoroughfareId !== null) {
            $array['secondary_thoroughfare_id'] = $this->secondaryThoroughfareId;
        }

        if ($this->primaryLocalityId !== null) {
            $array['primary_locality_id'] = $this->primaryLocalityId;
        }

        if ($this->secondaryLocalityId !== null) {
            $array['secondary_locality_id'] = $this->secondaryLocalityId;
        }

        if ($this->postTown !== null) {
            $array['post_town'] = $this->postTown;
        }

        if ($this->postTownId !== null) {
            $array['post_town_id'] = $this->postTownId;
        }

        if ($this->postCountyId !== null) {
            $array['post_county_id'] = $this->postCountyId;
        }

        if ($this->nua !== null) {
            $array['nua'] = $this->nua;
        }

        if ($this->gaeltacht !== null) {
            $array['gaeltacht'] = $this->gaeltacht;
        }

        if ($this->addressType !== null) {
            $array['address_type'] = $this->addressType;
        }

        if ($this->buildingAddressType !== null) {
            $array['building_address_type'] = $this->buildingAddressType;
        }

        if ($this->buildingGroupAddressType !== null) {
            $array['building_group_address_type'] = $this->buildingGroupAddressType;
        }

        if ($this->primaryLocalityAddressType !== null) {
            $array['primary_locality_address_type'] = $this->primaryLocalityAddressType;
        }

        if ($this->secondaryLocalityAddressType !== null) {
            $array['secondary_locality_address_type'] = $this->secondaryLocalityAddressType;
        }

        if ($this->buildingType !== null) {
            $array['building_type'] = $this->buildingType;
        }

        if ($this->holidayHome !== null) {
            $array['holiday_home'] = $this->holidayHome;
        }

        if ($this->underConstruction !== null) {
            $array['under_construction'] = $this->underConstruction;
        }

        if ($this->buildingUse !== null) {
            $array['building_use'] = $this->buildingUse;
        }

        if ($this->vacant !== null) {
            $array['vacant'] = $this->vacant;
        }

        if ($this->orgVacant !== null) {
            $array['org_vacant'] = $this->orgVacant;
        }

        if ($this->naceCode !== null) {
            $array['nace_code'] = $this->naceCode;
        }

        if ($this->naceCategory !== null) {
            $array['nace_category'] = $this->naceCategory;
        }

        if ($this->localAuthority !== null) {
            $array['local_authority'] = $this->localAuthority;
        }

        if ($this->dedId !== null) {
            $array['ded_id'] = $this->dedId;
        }

        if ($this->smallAreaId !== null) {
            $array['small_area_id'] = $this->smallAreaId;
        }

        if ($this->townlandId !== null) {
            $array['townland_id'] = $this->townlandId;
        }

        if ($this->gaeltachtId !== null) {
            $array['gaeltacht_id'] = $this->gaeltachtId;
        }

        if ($this->postaimPresort61 !== null) {
            $array['postaim_presort_61'] = $this->postaimPresort61;
        }

        if ($this->postaimPresort152 !== null) {
            $array['postaim_presort_152'] = $this->postaimPresort152;
        }

        if ($this->publicityPostZone !== null) {
            $array['publicity_post_zone'] = $this->publicityPostZone;
        }

        return $array;
    }
}

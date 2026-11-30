<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Australia G-NAF Address
 *
 * An Australian address from the Geocoded National Address File (G-NAF), published by Geoscape. Covers Australia and the external territories of Cocos (Keeling) Islands, Christmas Island and Norfolk Island.
 *
 * Every attribute is always present. The API returns fields with no value as an empty string `""`.
 *
 * The API returns attributes sourced from a one-to-many table (address aliases, site geocodes, locality aliases, street locality aliases) as a single comma separated string, with one element per related record. Related lists share an ordering, so the nth element of each describes the same record.
 *
 * @phpstan-type GnafAddressArray array{id: string, dataset: 'gnaf', country: 'Australia'|'Cocos (Keeling) Islands'|'Christmas Island'|'Norfolk Island', country_iso: 'AUS'|'CCK'|'CXR'|'NFK', country_iso_2: 'AU'|'CC'|'CX'|'NF', line_1: string, line_2: string, language: 'en', address: string, latitude: string|float|int, longitude: string|float|int, address_detail_pid: string, date_created: string, date_last_modified: string, date_retired: string, building_name: string, lot_number_prefix: string, lot_number: string, lot_number_suffix: string, flat_type_code: string, flat_number_prefix: string, flat_number: string|int, flat_number_suffix: string, level_type_code: string, level_number_prefix: string, level_number: string|int, level_number_suffix: string, number_first_prefix: string, number_first: string|int, number_first_suffix: string, number_last_prefix: string, number_last: string|int, number_last_suffix: string, street_locality_pid: string, alias_principal: string, postcode: string, private_street: string, legal_parcel_id: string, confidence: string|int, level_geocoded_code: int, primary_secondary: string, alias_type_code: string, geocode_type_code: string, default_latitude: string|float|int, default_longitude: string|float|int, address_change_type_code: string, mb_2016_match_code: string, mb_2021_match_code: string, address_type: string, address_site_name: string, geocode_site_name: string, site_geocode_type_code: string, reliability_code: string, site_boundary_extent: string, site_planimetric_accuracy: string, elevation: string, site_longitude: string, site_latitude: string, geocode_type_priority_order: string|int, site_geocode_priority_order: string, locality_name: string, primary_postcode: string, locality_class_code: string, locality_gnaf_reliability_code: string|int, locality_alias_name: string, locality_alias_postcode: string, locality_alias_type_code: string, locality_planimetric_accuracy: string|int, locality_latitude: string|float|int, locality_longitude: string|float|int, mb_2016_code: string, mb_2021_code: string, ps_join_type_code: string, state_name: string, state_abbreviation: string, street_class_code: string, street_name: string, street_type_code: string, street_suffix_code: string, gnaf_street_confidence: string|int, street_locality_gnaf_reliability_code: string|int, street_locality_alias_street_name: string, street_locality_alias_street_type_code: string, street_locality_alias_street_suffix_code: string, street_locality_alias_type_code: string, street_locality_boundary_extent: string|int, street_locality_planimetric_accuracy: string|int, street_locality_latitude: string|float|int, street_locality_longitude: string|float|int, street_type_name: string, street_locality_alias_street_type_name: string}
 *
 * @implements ResponseContract<GnafAddressArray>
 */
final class GnafAddress implements ResponseContract
{
    /** @use ArrayAccessible<GnafAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'gnaf'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Australia'|'Cocos (Keeling) Islands'|'Christmas Island'|'Norfolk Island'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'AUS'|'CCK'|'CXR'|'NFK'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'AU'|'CC'|'CX'|'NF'
         */
        public readonly mixed $countryIso2,
        /**
         * First address line. The building name where one is recorded, otherwise the street line.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line. The street line where `line_1` carries a building name.
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'en'
         */
        public readonly mixed $language,
        /**
         * Address / House Number uniquely identifying the address along the specified street. For a ranged address this is the number matched from the query, not the whole range.
         *
         * @var string
         */
        public readonly mixed $address,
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
         * The Persistent Identifier is unique to the real world feature this record represents.
         *
         * @var string
         */
        public readonly mixed $addressDetailPid,
        /**
         * ISO 8601 date-time this record was created.
         *
         * @var string
         */
        public readonly mixed $dateCreated,
        /**
         * ISO 8601 date-time this record was last modified (not retired/recreated in line with ICSM standard).
         *
         * @var string
         */
        public readonly mixed $dateLastModified,
        /**
         * ISO 8601 date-time this record was retired.
         *
         * @var string
         */
        public readonly mixed $dateRetired,
        /**
         * Combines both building/property name fields. Field length: up to 200 alphanumeric characters (AS4590:2006 5.7).
         *
         * @var string
         */
        public readonly mixed $buildingName,
        /**
         * Lot number prefix. Field length: up to two alphanumeric characters (AS4590:2006 5.8.1).
         *
         * @var string
         */
        public readonly mixed $lotNumberPrefix,
        /**
         * Lot number. Field length: up to five alphanumeric characters (AS4590:2006 5.8.1).
         *
         * @var string
         */
        public readonly mixed $lotNumber,
        /**
         * Lot number suffix. Field length: up to two alphanumeric characters (AS4590:2006 5.8.1).
         *
         * @var string
         */
        public readonly mixed $lotNumberSuffix,
        /**
         * Specification of the type of a separately identifiable portion within a building/complex. Field Length: up to seven upper case alpha characters (AS4590:2006 5.5.1.1).
         *
         * @var string
         */
        public readonly mixed $flatTypeCode,
        /**
         * Flat/unit number prefix. Field length: up to two alphanumeric characters (AS4590:2006 5.5.1.2).
         *
         * @var string
         */
        public readonly mixed $flatNumberPrefix,
        /**
         * @var string|int
         */
        public readonly mixed $flatNumber,
        /**
         * Flat/unit number suffix. Field length: up to two alphanumeric characters (AS4590:2006 5.5.1.2).
         *
         * @var string
         */
        public readonly mixed $flatNumberSuffix,
        /**
         * Level type. Field length: up to four alphanumeric characters (AS4590:2006 5.5.2.1).
         *
         * @var string
         */
        public readonly mixed $levelTypeCode,
        /**
         * Level number prefix. Field length: up to two alphanumeric characters (AS4590:2006 5.5.2.2).
         *
         * @var string
         */
        public readonly mixed $levelNumberPrefix,
        /**
         * @var string|int
         */
        public readonly mixed $levelNumber,
        /**
         * Level number suffix. Field length: up to two alphanumeric characters (AS4590:2006 5.5.2.2).
         *
         * @var string
         */
        public readonly mixed $levelNumberSuffix,
        /**
         * Prefix for the first (or only) number in range. Field length: up to three uppercase alphanumeric characters (AS4590:2006 5.5.3.1).
         *
         * @var string
         */
        public readonly mixed $numberFirstPrefix,
        /**
         * @var string|int
         */
        public readonly mixed $numberFirst,
        /**
         * Suffix for the first (or only) number in range. Field length: up to two uppercase alphanumeric characters (AS4590:2006 5.5.3.1).
         *
         * @var string
         */
        public readonly mixed $numberFirstSuffix,
        /**
         * Prefix for the last number in range. Field length: up to three uppercase alphanumeric characters (AS4590:2006 5.5.3.2).
         *
         * @var string
         */
        public readonly mixed $numberLastPrefix,
        /**
         * @var string|int
         */
        public readonly mixed $numberLast,
        /**
         * Suffix for the last number in range. Field length: up to two uppercase alphanumeric characters (AS4590:2006 5.5.3.2).
         *
         * @var string
         */
        public readonly mixed $numberLastSuffix,
        /**
         * Identifier of the street locality this address sits on. Not mandatory - some G-NAF records do not require a street (e.g. a remote rural property).
         *
         * @var string
         */
        public readonly mixed $streetLocalityPid,
        /**
         * A = Alias record, P = Principal record.
         *
         * @var string
         */
        public readonly mixed $aliasPrincipal,
        /**
         * Postcodes are optional as prescribed by AS4819 and AS4590:2006 5.13.
         *
         * @var string
         */
        public readonly mixed $postcode,
        /**
         * Private street information. This is not broken up into name/type/suffix. Field length: up to 75 alphanumeric characters. This is not currently populated.
         *
         * @var string
         */
        public readonly mixed $privateStreet,
        /**
         * Generic parcel id field derived from the Geoscape Australia's Cadastre parcel where available.
         *
         * @var string
         */
        public readonly mixed $legalParcelId,
        /**
         * @var string|int
         */
        public readonly mixed $confidence,
        /**
         * Binary indicator of the level of geocoding this address has. e.g. 0 = 000 = (No geocode), 1 = 001 = (No Locality geocode, No Street geocode, Address geocode), etc.
         *
         * @var int
         */
        public readonly mixed $levelGeocodedCode,
        /**
         * Indicator that identifies if the address is P (Primary) or S (secondary).
         *
         * @var string
         */
        public readonly mixed $primarySecondary,
        /**
         * Comma separated alias types for this address (e.g. "Synonym"), one per alias record.
         *
         * @var string
         */
        public readonly mixed $aliasTypeCode,
        /**
         * Unique abbreviation for the geocode type of the default geocode.
         *
         * @var string
         */
        public readonly mixed $geocodeTypeCode,
        /**
         * @var string|float
         */
        public readonly mixed $defaultLatitude,
        /**
         * @var string|float
         */
        public readonly mixed $defaultLongitude,
        /**
         * The code indicating the type of change, for example, LOC-STN for locality name and street name change.
         *
         * @var string
         */
        public readonly mixed $addressChangeTypeCode,
        /**
         * Code for the 2016 mesh block match e.g. 1.
         *
         * @var string
         */
        public readonly mixed $mb2016MatchCode,
        /**
         * Code for the 2021 mesh block match e.g. 1.
         *
         * @var string
         */
        public readonly mixed $mb2021MatchCode,
        /**
         * Address type (e.g. "Postal", "Physical").
         *
         * @var string
         */
        public readonly mixed $addressType,
        /**
         * Address site name. Field length: 200 alphanumeric characters.
         *
         * @var string
         */
        public readonly mixed $addressSiteName,
        /**
         * Comma separated identifiers relating to each geocoded site (e.g. "Transformer 75658"), one per site geocode record.
         *
         * @var string
         */
        public readonly mixed $geocodeSiteName,
        /**
         * Comma separated abbreviations for each site geocode feature (e.g. "PRCL") (SAWG 7.4.1), one per site geocode record.
         *
         * @var string
         */
        public readonly mixed $siteGeocodeTypeCode,
        /**
         * Comma separated spatial precision of each site geocode, expressed as a number in the range 1 (unique identification of feature) to 6 (feature associated to region i.e. postcode).
         *
         * @var string
         */
        public readonly mixed $reliabilityCode,
        /**
         * Comma separated measurements (metres) of each site geocode from other geocodes associated with the same address persistent identifier.
         *
         * @var string
         */
        public readonly mixed $siteBoundaryExtent,
        /**
         * Comma separated planimetric accuracy of each site geocode.
         *
         * @var string
         */
        public readonly mixed $sitePlanimetricAccuracy,
        /**
         * Comma separated elevation of each site geocode. This field is not currently populated.
         *
         * @var string
         */
        public readonly mixed $elevation,
        /**
         * Comma separated longitude of each site geocode (GDA2020).
         *
         * @var string
         */
        public readonly mixed $siteLongitude,
        /**
         * Comma separated latitude of each site geocode (GDA2020).
         *
         * @var string
         */
        public readonly mixed $siteLatitude,
        /**
         * @var string|int
         */
        public readonly mixed $geocodeTypePriorityOrder,
        /**
         * Comma separated priority order of each site geocode type, 1 (most precise) to 29 (least precise), one per site geocode record.
         *
         * @var string
         */
        public readonly mixed $siteGeocodePriorityOrder,
        /**
         * The name of the locality or suburb.
         *
         * @var string
         */
        public readonly mixed $localityName,
        /**
         * Required to differentiate localities of the same name within a state.
         *
         * @var string
         */
        public readonly mixed $primaryPostcode,
        /**
         * Describes the class of locality (e.g. Gazetted, topographic feature etc.). Lookup to locality class.
         *
         * @var string
         */
        public readonly mixed $localityClassCode,
        /**
         * @var string|int
         */
        public readonly mixed $localityGnafReliabilityCode,
        /**
         * Comma separated alias names for the locality or suburb.
         *
         * @var string
         */
        public readonly mixed $localityAliasName,
        /**
         * Comma separated postcodes, one per locality alias.
         *
         * @var string
         */
        public readonly mixed $localityAliasPostcode,
        /**
         * Comma separated alias type codes, one per locality alias.
         *
         * @var string
         */
        public readonly mixed $localityAliasTypeCode,
        /**
         * @var string|int
         */
        public readonly mixed $localityPlanimetricAccuracy,
        /**
         * @var string|float
         */
        public readonly mixed $localityLatitude,
        /**
         * @var string|float
         */
        public readonly mixed $localityLongitude,
        /**
         * The 2016 mesh block code.
         *
         * @var string
         */
        public readonly mixed $mb2016Code,
        /**
         * The 2021 mesh block code.
         *
         * @var string
         */
        public readonly mixed $mb2021Code,
        /**
         * Comma separated join type codes, one per primary/secondary link on this address. Each is 1 OR 2 when the root address:-
         *
         * @var string
         */
        public readonly mixed $psJoinTypeCode,
        /**
         * The state or territory name, title cased. E.g. Tasmania.
         *
         * @var string
         */
        public readonly mixed $stateName,
        /**
         * The state or territory abbreviation.
         *
         * @var string
         */
        public readonly mixed $stateAbbreviation,
        /**
         * Defines whether this street represents a confirmed or unconfirmed street.
         *
         * @var string
         */
        public readonly mixed $streetClassCode,
        /**
         * Street name. e.g. "Barney".
         *
         * @var string
         */
        public readonly mixed $streetName,
        /**
         * The street type code. e.g. "Street".
         *
         * @var string
         */
        public readonly mixed $streetTypeCode,
        /**
         * The street suffix code. e.g. "West".
         *
         * @var string
         */
        public readonly mixed $streetSuffixCode,
        /**
         * @var string|int
         */
        public readonly mixed $gnafStreetConfidence,
        /**
         * @var string|int
         */
        public readonly mixed $streetLocalityGnafReliabilityCode,
        /**
         * Comma separated street alias names. e.g. "Poplar".
         *
         * @var string
         */
        public readonly mixed $streetLocalityAliasStreetName,
        /**
         * Comma separated street type codes, one per street alias. e.g. "Place".
         *
         * @var string
         */
        public readonly mixed $streetLocalityAliasStreetTypeCode,
        /**
         * Comma separated street suffix codes, one per street alias. e.g. "West".
         *
         * @var string
         */
        public readonly mixed $streetLocalityAliasStreetSuffixCode,
        /**
         * Comma separated alias type codes, one per street alias.
         *
         * @var string
         */
        public readonly mixed $streetLocalityAliasTypeCode,
        /**
         * @var string|int
         */
        public readonly mixed $streetLocalityBoundaryExtent,
        /**
         * @var string|int
         */
        public readonly mixed $streetLocalityPlanimetricAccuracy,
        /**
         * @var string|float
         */
        public readonly mixed $streetLocalityLatitude,
        /**
         * @var string|float
         */
        public readonly mixed $streetLocalityLongitude,
        /**
         * Abbreviation of the street type. e.g. "St".
         *
         * @var string
         */
        public readonly mixed $streetTypeName,
        /**
         * Comma separated abbreviations of the street type, one per street alias. e.g. "St".
         *
         * @var string
         */
        public readonly mixed $streetLocalityAliasStreetTypeName,
    ) {}

    /**
     * @param  GnafAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            country: $attributes['country'] ?? null,
            countryIso: $attributes['country_iso'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            language: $attributes['language'] ?? null,
            address: self::string($attributes['address'] ?? null),
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            addressDetailPid: self::string($attributes['address_detail_pid'] ?? null),
            dateCreated: self::string($attributes['date_created'] ?? null),
            dateLastModified: self::string($attributes['date_last_modified'] ?? null),
            dateRetired: self::string($attributes['date_retired'] ?? null),
            buildingName: self::string($attributes['building_name'] ?? null),
            lotNumberPrefix: self::string($attributes['lot_number_prefix'] ?? null),
            lotNumber: self::string($attributes['lot_number'] ?? null),
            lotNumberSuffix: self::string($attributes['lot_number_suffix'] ?? null),
            flatTypeCode: self::string($attributes['flat_type_code'] ?? null),
            flatNumberPrefix: self::string($attributes['flat_number_prefix'] ?? null),
            flatNumber: $attributes['flat_number'] ?? null,
            flatNumberSuffix: self::string($attributes['flat_number_suffix'] ?? null),
            levelTypeCode: self::string($attributes['level_type_code'] ?? null),
            levelNumberPrefix: self::string($attributes['level_number_prefix'] ?? null),
            levelNumber: $attributes['level_number'] ?? null,
            levelNumberSuffix: self::string($attributes['level_number_suffix'] ?? null),
            numberFirstPrefix: self::string($attributes['number_first_prefix'] ?? null),
            numberFirst: $attributes['number_first'] ?? null,
            numberFirstSuffix: self::string($attributes['number_first_suffix'] ?? null),
            numberLastPrefix: self::string($attributes['number_last_prefix'] ?? null),
            numberLast: $attributes['number_last'] ?? null,
            numberLastSuffix: self::string($attributes['number_last_suffix'] ?? null),
            streetLocalityPid: self::string($attributes['street_locality_pid'] ?? null),
            aliasPrincipal: self::string($attributes['alias_principal'] ?? null),
            postcode: self::string($attributes['postcode'] ?? null),
            privateStreet: self::string($attributes['private_street'] ?? null),
            legalParcelId: self::string($attributes['legal_parcel_id'] ?? null),
            confidence: $attributes['confidence'] ?? null,
            levelGeocodedCode: self::int($attributes['level_geocoded_code'] ?? null),
            primarySecondary: self::string($attributes['primary_secondary'] ?? null),
            aliasTypeCode: self::string($attributes['alias_type_code'] ?? null),
            geocodeTypeCode: self::string($attributes['geocode_type_code'] ?? null),
            defaultLatitude: $attributes['default_latitude'] ?? null,
            defaultLongitude: $attributes['default_longitude'] ?? null,
            addressChangeTypeCode: self::string($attributes['address_change_type_code'] ?? null),
            mb2016MatchCode: self::string($attributes['mb_2016_match_code'] ?? null),
            mb2021MatchCode: self::string($attributes['mb_2021_match_code'] ?? null),
            addressType: self::string($attributes['address_type'] ?? null),
            addressSiteName: self::string($attributes['address_site_name'] ?? null),
            geocodeSiteName: self::string($attributes['geocode_site_name'] ?? null),
            siteGeocodeTypeCode: self::string($attributes['site_geocode_type_code'] ?? null),
            reliabilityCode: self::string($attributes['reliability_code'] ?? null),
            siteBoundaryExtent: self::string($attributes['site_boundary_extent'] ?? null),
            sitePlanimetricAccuracy: self::string($attributes['site_planimetric_accuracy'] ?? null),
            elevation: self::string($attributes['elevation'] ?? null),
            siteLongitude: self::string($attributes['site_longitude'] ?? null),
            siteLatitude: self::string($attributes['site_latitude'] ?? null),
            geocodeTypePriorityOrder: $attributes['geocode_type_priority_order'] ?? null,
            siteGeocodePriorityOrder: self::string($attributes['site_geocode_priority_order'] ?? null),
            localityName: self::string($attributes['locality_name'] ?? null),
            primaryPostcode: self::string($attributes['primary_postcode'] ?? null),
            localityClassCode: self::string($attributes['locality_class_code'] ?? null),
            localityGnafReliabilityCode: $attributes['locality_gnaf_reliability_code'] ?? null,
            localityAliasName: self::string($attributes['locality_alias_name'] ?? null),
            localityAliasPostcode: self::string($attributes['locality_alias_postcode'] ?? null),
            localityAliasTypeCode: self::string($attributes['locality_alias_type_code'] ?? null),
            localityPlanimetricAccuracy: $attributes['locality_planimetric_accuracy'] ?? null,
            localityLatitude: $attributes['locality_latitude'] ?? null,
            localityLongitude: $attributes['locality_longitude'] ?? null,
            mb2016Code: self::string($attributes['mb_2016_code'] ?? null),
            mb2021Code: self::string($attributes['mb_2021_code'] ?? null),
            psJoinTypeCode: self::string($attributes['ps_join_type_code'] ?? null),
            stateName: self::string($attributes['state_name'] ?? null),
            stateAbbreviation: self::string($attributes['state_abbreviation'] ?? null),
            streetClassCode: self::string($attributes['street_class_code'] ?? null),
            streetName: self::string($attributes['street_name'] ?? null),
            streetTypeCode: self::string($attributes['street_type_code'] ?? null),
            streetSuffixCode: self::string($attributes['street_suffix_code'] ?? null),
            gnafStreetConfidence: $attributes['gnaf_street_confidence'] ?? null,
            streetLocalityGnafReliabilityCode: $attributes['street_locality_gnaf_reliability_code'] ?? null,
            streetLocalityAliasStreetName: self::string($attributes['street_locality_alias_street_name'] ?? null),
            streetLocalityAliasStreetTypeCode: self::string($attributes['street_locality_alias_street_type_code'] ?? null),
            streetLocalityAliasStreetSuffixCode: self::string($attributes['street_locality_alias_street_suffix_code'] ?? null),
            streetLocalityAliasTypeCode: self::string($attributes['street_locality_alias_type_code'] ?? null),
            streetLocalityBoundaryExtent: $attributes['street_locality_boundary_extent'] ?? null,
            streetLocalityPlanimetricAccuracy: $attributes['street_locality_planimetric_accuracy'] ?? null,
            streetLocalityLatitude: $attributes['street_locality_latitude'] ?? null,
            streetLocalityLongitude: $attributes['street_locality_longitude'] ?? null,
            streetTypeName: self::string($attributes['street_type_name'] ?? null),
            streetLocalityAliasStreetTypeName: self::string($attributes['street_locality_alias_street_type_name'] ?? null),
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
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'language' => $this->language,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'address_detail_pid' => $this->addressDetailPid,
            'date_created' => $this->dateCreated,
            'date_last_modified' => $this->dateLastModified,
            'date_retired' => $this->dateRetired,
            'building_name' => $this->buildingName,
            'lot_number_prefix' => $this->lotNumberPrefix,
            'lot_number' => $this->lotNumber,
            'lot_number_suffix' => $this->lotNumberSuffix,
            'flat_type_code' => $this->flatTypeCode,
            'flat_number_prefix' => $this->flatNumberPrefix,
            'flat_number' => $this->flatNumber,
            'flat_number_suffix' => $this->flatNumberSuffix,
            'level_type_code' => $this->levelTypeCode,
            'level_number_prefix' => $this->levelNumberPrefix,
            'level_number' => $this->levelNumber,
            'level_number_suffix' => $this->levelNumberSuffix,
            'number_first_prefix' => $this->numberFirstPrefix,
            'number_first' => $this->numberFirst,
            'number_first_suffix' => $this->numberFirstSuffix,
            'number_last_prefix' => $this->numberLastPrefix,
            'number_last' => $this->numberLast,
            'number_last_suffix' => $this->numberLastSuffix,
            'street_locality_pid' => $this->streetLocalityPid,
            'alias_principal' => $this->aliasPrincipal,
            'postcode' => $this->postcode,
            'private_street' => $this->privateStreet,
            'legal_parcel_id' => $this->legalParcelId,
            'confidence' => $this->confidence,
            'level_geocoded_code' => $this->levelGeocodedCode,
            'primary_secondary' => $this->primarySecondary,
            'alias_type_code' => $this->aliasTypeCode,
            'geocode_type_code' => $this->geocodeTypeCode,
            'default_latitude' => $this->defaultLatitude,
            'default_longitude' => $this->defaultLongitude,
            'address_change_type_code' => $this->addressChangeTypeCode,
            'mb_2016_match_code' => $this->mb2016MatchCode,
            'mb_2021_match_code' => $this->mb2021MatchCode,
            'address_type' => $this->addressType,
            'address_site_name' => $this->addressSiteName,
            'geocode_site_name' => $this->geocodeSiteName,
            'site_geocode_type_code' => $this->siteGeocodeTypeCode,
            'reliability_code' => $this->reliabilityCode,
            'site_boundary_extent' => $this->siteBoundaryExtent,
            'site_planimetric_accuracy' => $this->sitePlanimetricAccuracy,
            'elevation' => $this->elevation,
            'site_longitude' => $this->siteLongitude,
            'site_latitude' => $this->siteLatitude,
            'geocode_type_priority_order' => $this->geocodeTypePriorityOrder,
            'site_geocode_priority_order' => $this->siteGeocodePriorityOrder,
            'locality_name' => $this->localityName,
            'primary_postcode' => $this->primaryPostcode,
            'locality_class_code' => $this->localityClassCode,
            'locality_gnaf_reliability_code' => $this->localityGnafReliabilityCode,
            'locality_alias_name' => $this->localityAliasName,
            'locality_alias_postcode' => $this->localityAliasPostcode,
            'locality_alias_type_code' => $this->localityAliasTypeCode,
            'locality_planimetric_accuracy' => $this->localityPlanimetricAccuracy,
            'locality_latitude' => $this->localityLatitude,
            'locality_longitude' => $this->localityLongitude,
            'mb_2016_code' => $this->mb2016Code,
            'mb_2021_code' => $this->mb2021Code,
            'ps_join_type_code' => $this->psJoinTypeCode,
            'state_name' => $this->stateName,
            'state_abbreviation' => $this->stateAbbreviation,
            'street_class_code' => $this->streetClassCode,
            'street_name' => $this->streetName,
            'street_type_code' => $this->streetTypeCode,
            'street_suffix_code' => $this->streetSuffixCode,
            'gnaf_street_confidence' => $this->gnafStreetConfidence,
            'street_locality_gnaf_reliability_code' => $this->streetLocalityGnafReliabilityCode,
            'street_locality_alias_street_name' => $this->streetLocalityAliasStreetName,
            'street_locality_alias_street_type_code' => $this->streetLocalityAliasStreetTypeCode,
            'street_locality_alias_street_suffix_code' => $this->streetLocalityAliasStreetSuffixCode,
            'street_locality_alias_type_code' => $this->streetLocalityAliasTypeCode,
            'street_locality_boundary_extent' => $this->streetLocalityBoundaryExtent,
            'street_locality_planimetric_accuracy' => $this->streetLocalityPlanimetricAccuracy,
            'street_locality_latitude' => $this->streetLocalityLatitude,
            'street_locality_longitude' => $this->streetLocalityLongitude,
            'street_type_name' => $this->streetTypeName,
            'street_locality_alias_street_type_name' => $this->streetLocalityAliasStreetTypeName,
        ];
    }
}

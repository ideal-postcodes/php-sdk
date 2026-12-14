<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * USPS Address
 *
 * The USPS ZIP + 4 record backing a `usps` address.
 * Carries the complete USPS field set for the delivery point, including elements the standard address format does not expose.
 *
 * @phpstan-type UspsAddressArray array{id: string, dataset: 'usps', country: 'American Samoa'|'Federated States of Micronesia'|'Guam'|'Marshall Islands'|'Northern Mariana Islands'|'Palau'|'Puerto Rico'|'United States'|'United States Virgin Islands', country_iso: 'ASM'|'FSM'|'GUM'|'MHL'|'MNP'|'PLW'|'PRI'|'USA'|'VIR', country_iso_2: 'AS'|'FM'|'GU'|'MH'|'MP'|'PR'|'PW'|'US'|'VI', language: 'en', primary_number: string, secondary_number: string, plus_4_code: string, line_1: string, line_2: string, last_line: string, zip_code: string, zip_plus_4_code: string, update_key_number: string, record_type_code: 'G'|'H'|'F'|'S'|'P'|'R'|'M'|'', carrier_route_id: string, street_pre_directional_abbreviation: string, street_name: string, street_suffix_abbreviation: string, street_post_directional_abbreviation: string, building_or_firm_name: string, address_secondary_abbreviation: string, base_alternate_code: 'A'|'B'|'', lacs_status_indicator: ''|'L', government_building_indicator: ''|'A'|'B'|'C'|'D'|'E'|'F'|'G', state_abbreviation: string, state: string, municipality_city_state_key: string, urbanization_city_state_key: string, preferred_last_line_city_state_key: string, county: string, city: string, city_abbreviation: string, preferred_city: string, city_state_name_facility_code: 'B'|'C'|'N'|'P'|'S'|'U'|'Y'|'', zip_classification_code: ''|'M'|'P'|'U', city_state_mailing_name_indicator: string, carrier_route_rate_sortation: string, finance_number: string|int, congressional_district_number: string|int, county_number: string|int}
 *
 * @implements ResponseContract<UspsAddressArray>
 */
final class UspsAddress implements ResponseContract
{
    /** @use ArrayAccessible<UspsAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Identifies the address as sourced from USPS
         *
         * @var 'usps'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'American Samoa'|'Federated States of Micronesia'|'Guam'|'Marshall Islands'|'Northern Mariana Islands'|'Palau'|'Puerto Rico'|'United States'|'United States Virgin Islands'
         */
        public readonly mixed $country,
        /**
         * 3-letter country code (ISO 3166-1)
         *
         * @var 'ASM'|'FSM'|'GUM'|'MHL'|'MNP'|'PLW'|'PRI'|'USA'|'VIR'
         */
        public readonly mixed $countryIso,
        /**
         * 2-letter country code (ISO 3166-1)
         *
         * @var 'AS'|'FM'|'GU'|'MH'|'MP'|'PR'|'PW'|'US'|'VI'
         */
        public readonly mixed $countryIso2,
        /**
         * Language represented by 2-letter ISO Code (639-1)
         *
         * @var 'en'
         */
        public readonly mixed $language,
        /**
         * A house, rural route, contract box or Post Office Box number. The numeric or alphanumeric component of an address preceding the street name. Often referred to as house number.
         *
         * @var string
         */
        public readonly mixed $primaryNumber,
        /**
         * Number of the subunit, apartment, suite etc
         *
         * @var string
         */
        public readonly mixed $secondaryNumber,
        /**
         * 4-digit ZIP add-on code.
         *
         * @var string
         */
        public readonly mixed $plus4Code,
        /**
         * The primary delivery line (usually the street address) of the address.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Secondary delivery line of the address. Typically populated if the first line is the firm or building name.
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Last line of the address comprising city, state, ZIP Code and ZIP+4
         *
         * @var string
         */
        public readonly mixed $lastLine,
        /**
         * A 5-digit code that identifies a specific geographic delivery area. ZIP Codes can represent an area within a state, or a single building or company that has a very high mail volume.
         *
         * @var string
         */
        public readonly mixed $zipCode,
        /**
         * Nine-digit code that identifies a small geographic delivery area that is serviceable by a single carrier; appears in the last line of the address on a mail piece.
         *
         * @var string
         */
        public readonly mixed $zipPlus4Code,
        /**
         * Field that contains a number that uniquely identifies a record; used to identify the base record to which an add or delete transaction is being directed. The Update Key Number field is used only when applying transactions to the base file; it is not used in address matching and remains fixed for the life of the record. The field is alphanumeric and consists of the database segment code (V1, V2, W1, W2, X1, X2, Y1, Y2, Z1 or Z2) and eight characters containing an alphanumeric value ranging from 00000001 to AAAAAAAA.
         *
         * @var string
         */
        public readonly mixed $updateKeyNumber,
        /**
         * An alphabetic value that identifies the type of data in the record. - G = General delivery (5-Digit ZIP, ZIP + 4 and Carrier Route products) - H = High-rise (ZIP + 4 only) - F = Firm (ZIP + 4 only) - S = Street (5-Digit ZIP, ZIP + 4 and Carrier Route products) - P = PO Box (5-Digit ZIP, ZIP + 4 and Carrier Route products) - R = Rural route/contract (5-Digit ZIP, ZIP + 4 and Carrier Route products) - M = Multi-carrier (Carrier Route product only)
         *
         * @var 'G'|'H'|'F'|'S'|'P'|'R'|'M'|''
         */
        public readonly mixed $recordTypeCode,
        /**
         * A 4-character ID identifying the postal route for the address. The first character indicates the route type. Specifically: - "B" indicates PO Box - "H" indicates highway - "C" indicates city - "G" indicates general - "R" indicates rural
         *
         * @var string
         */
        public readonly mixed $carrierRouteId,
        /**
         * A geographic direction that precedes the street name.
         *
         * @var string
         */
        public readonly mixed $streetPreDirectionalAbbreviation,
        /**
         * The official name of a street as assigned by a local governing authority. The Street Name field contains only the street name and does not include directionals (EAST, WEST, etc.) or suffixes (ST, DR, BLVD, etc.). This element may also contain literals, such as PO BOX, GENERAL DELIVERY, USS, PSC or UNIT.
         *
         * @var string
         */
        public readonly mixed $streetName,
        /**
         * Code that is the standard USPS abbreviation for the trailing designator in a street address.
         *
         * @var string
         */
        public readonly mixed $streetSuffixAbbreviation,
        /**
         * A geographic direction that follows the street name.
         *
         * @var string
         */
        public readonly mixed $streetPostDirectionalAbbreviation,
        /**
         * The name of a company, building, apartment complex, shopping center or other distinguishing secondary address information. This field is normally used with firm and highrise records but may also contain literals such as “Postmaster” or “United States Postal Service.”
         *
         * @var string
         */
        public readonly mixed $buildingOrFirmName,
        /**
         * A descriptive code used to identify the type of address secondary range information in the Address Secondary Range field. This code may be useful in address matching, e.g., the secondary address numbers may indicate apartment, suite or trailer numbers.
         *
         * @var string
         */
        public readonly mixed $addressSecondaryAbbreviation,
        /**
         * Code that specifies whether a record is a base (preferred) or alternate record. Base records (represented as "B") can represent a range of addresses or an individual address, such as a firm record, while alternate records (represented as "A") are individual delivery points. Base records are generally preferred over alternate records. Government deliveries will only be listed on alternate records with the appropriate government building indicator (federal, state or city) set.
         *
         * @var 'A'|'B'|''
         */
        public readonly mixed $baseAlternateCode,
        /**
         * The Locatable Address Conversion Service (LACS) indicator describes records that have been converted to the LACS system (a product/system in a different USPS® product line that allows mailers to identify and convert a rural route address to a city-style address). Rural route and some city addresses are being modified to city-style addresses so that emergency services (e.g., ambulances, police) can find these addresses more efficiently. - L = LACS address: The old (usually rural-route) address that has been converted for the LACS system. - Blank = Not applicable
         *
         * @var ''|'L'
         */
        public readonly mixed $lacsStatusIndicator,
        /**
         * An alphabetic value that identifies the type of government agency at the delivery point and/or whether a firm is the only delivery at an address. For this purpose, "address" is defined as the complete delivery line (e.g., complete street address and, if included as part of the firm record, the secondary abbreviation and/or address secondary number). - A = City government building - alternates only - B = Federal government building - alternates only - C = State government building - alternates only - D = Firm only - base and alternates - E = City government building and firm only - alternates only - F = Federal government building and firm only - alternates only - G = State government building and firm only - alternates only
         *
         * @var ''|'A'|'B'|'C'|'D'|'E'|'F'|'G'
         */
        public readonly mixed $governmentBuildingIndicator,
        /**
         * A 2-character abbreviation for the name of a state, U.S. territory or armed forces ZIP Code designation. If APO/FPO/DPO, then the state abbreviation will be “AA,” “AE” or “AP.”
         *
         * @var string
         */
        public readonly mixed $stateAbbreviation,
        /**
         * Full name of a state, U.S. territory or armed forces ZIP Code designation.
         *
         * @var string
         */
        public readonly mixed $state,
        /**
         * Municipality City State Key. Currently blank.
         *
         * @var string
         */
        public readonly mixed $municipalityCityStateKey,
        /**
         * An index to the City State file that provides the urbanization name for this delivery range.
         *
         * @var string
         */
        public readonly mixed $urbanizationCityStateKey,
        /**
         * In the Carrier Route, Five-Digit ZIP Code, Delivery Statistics and ZIP + 4 products, an index to the City State product record that provides the preferred last-line name for this address range. In the City State product, the preferred last line city/state key contains the key value of a City State product record that has the default preferred or alternate preferred last-line key for a given ZIP Code.
         *
         * @var string
         */
        public readonly mixed $preferredLastLineCityStateKey,
        /**
         * The name of the county or parish in which the 5-digit ZIP Code resides. If APO/FPO/DPO, then the county name will be blank.
         *
         * @var string
         */
        public readonly mixed $county,
        /**
         * A valid city name for mailing purposes; appears in the last line of an address on a mail piece.
         *
         * @var string
         */
        public readonly mixed $city,
        /**
         * A standard 13-character abbreviation for a city/state name. This field is only used for names that are greater than 13 characters in length and have a city/state mailing name indicator of "Y." If the field is longer than 13 characters and the city/state mailing name indicator is "N," the field will be blank.
         *
         * @var string
         */
        public readonly mixed $cityAbbreviation,
        /**
         * Field that contains the default preferred or alternate preferred last-line name for a ZIP Code.
         *
         * @var string
         */
        public readonly mixed $preferredCity,
        /**
         * The type of locale identified in the city/state name. The facility may be a USPS facility, such as a post office, station or branch, or it may be a non-postal place name. City/state name facility codes include the following: - B = Branch - C = Community post office (CPO) - N = Non-postal community name, former USPS facility or place name - P = Post Office - S = Station - U = Urbanization
         *
         * @var 'B'|'C'|'N'|'P'|'S'|'U'|'Y'|''
         */
        public readonly mixed $cityStateNameFacilityCode,
        /**
         * A field that describes the type of ZIP area that a 5-digit ZIP Code serves, e.g., a single educational institution, post office boxes only or a single address that has unusually high mail volume or many different addresses. - M = Military ZIP Code - P = ZIP Code having only Post Office Boxes - U = Unique ZIP Code (ZIP assigned to a single organization) - Blank = Standard ZIP with many addresses assigned to it
         *
         * @var ''|'M'|'P'|'U'
         */
        public readonly mixed $zipClassificationCode,
        /**
         * Specifies whether or not the city state name can be used as a last line of address on a mail piece. - "Y = City/state name is a USPS-approved mailing name." - "N = City/state name is not approved for mailing purposes."
         *
         * @var string
         */
        public readonly mixed $cityStateMailingNameIndicator,
        /**
         * Identifies where automation Carrier Route rates are available and where the commingling of automation and non-automation mail, including Enhanced Carrier Routes and 5-digit presort, on the same pallet or in the same container is allowed.
         *
         * @var string
         */
        public readonly mixed $carrierRouteRateSortation,
        /**
         * A code assigned to Postal Service facilities (primarily Post Offices) to collect cost and statistical data and compile revenue and expense data. Returned as an integer, so leading zeros are dropped: pad to 6 digits to recover the code. An empty string if not available.
         *
         * @var string|int
         */
        public readonly mixed $financeNumber,
        /**
         * A standard value identifying a geographic area within the United States served by a member of the U.S. House of Representatives, returned as an integer, e.g. `12`. An empty string for APO/FPO/DPO addresses and for states with a single at-large member.
         *
         * @var string|int
         */
        public readonly mixed $congressionalDistrictNumber,
        /**
         * The 3-digit Federal Information Processing Standard (FIPS) code of the county or parish within its state. In Alaska it identifies a region within the state. Returned as an integer, so leading zeros are dropped: `61` is FIPS code `061`. Pad to 3 digits to recover the code. An empty string for APO/FPO/DPO addresses whose record type is "S", "H" or "F".
         *
         * @var string|int
         */
        public readonly mixed $countyNumber,
    ) {}

    /**
     * @param  UspsAddressArray  $attributes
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
            primaryNumber: self::string($attributes['primary_number'] ?? null),
            secondaryNumber: self::string($attributes['secondary_number'] ?? null),
            plus4Code: self::string($attributes['plus_4_code'] ?? null),
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            lastLine: self::string($attributes['last_line'] ?? null),
            zipCode: self::string($attributes['zip_code'] ?? null),
            zipPlus4Code: self::string($attributes['zip_plus_4_code'] ?? null),
            updateKeyNumber: self::string($attributes['update_key_number'] ?? null),
            recordTypeCode: $attributes['record_type_code'] ?? null,
            carrierRouteId: self::string($attributes['carrier_route_id'] ?? null),
            streetPreDirectionalAbbreviation: self::string($attributes['street_pre_directional_abbreviation'] ?? null),
            streetName: self::string($attributes['street_name'] ?? null),
            streetSuffixAbbreviation: self::string($attributes['street_suffix_abbreviation'] ?? null),
            streetPostDirectionalAbbreviation: self::string($attributes['street_post_directional_abbreviation'] ?? null),
            buildingOrFirmName: self::string($attributes['building_or_firm_name'] ?? null),
            addressSecondaryAbbreviation: self::string($attributes['address_secondary_abbreviation'] ?? null),
            baseAlternateCode: $attributes['base_alternate_code'] ?? null,
            lacsStatusIndicator: $attributes['lacs_status_indicator'] ?? null,
            governmentBuildingIndicator: $attributes['government_building_indicator'] ?? null,
            stateAbbreviation: self::string($attributes['state_abbreviation'] ?? null),
            state: self::string($attributes['state'] ?? null),
            municipalityCityStateKey: self::string($attributes['municipality_city_state_key'] ?? null),
            urbanizationCityStateKey: self::string($attributes['urbanization_city_state_key'] ?? null),
            preferredLastLineCityStateKey: self::string($attributes['preferred_last_line_city_state_key'] ?? null),
            county: self::string($attributes['county'] ?? null),
            city: self::string($attributes['city'] ?? null),
            cityAbbreviation: self::string($attributes['city_abbreviation'] ?? null),
            preferredCity: self::string($attributes['preferred_city'] ?? null),
            cityStateNameFacilityCode: $attributes['city_state_name_facility_code'] ?? null,
            zipClassificationCode: $attributes['zip_classification_code'] ?? null,
            cityStateMailingNameIndicator: self::string($attributes['city_state_mailing_name_indicator'] ?? null),
            carrierRouteRateSortation: self::string($attributes['carrier_route_rate_sortation'] ?? null),
            financeNumber: $attributes['finance_number'] ?? null,
            congressionalDistrictNumber: $attributes['congressional_district_number'] ?? null,
            countyNumber: $attributes['county_number'] ?? null,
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
            'primary_number' => $this->primaryNumber,
            'secondary_number' => $this->secondaryNumber,
            'plus_4_code' => $this->plus4Code,
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'last_line' => $this->lastLine,
            'zip_code' => $this->zipCode,
            'zip_plus_4_code' => $this->zipPlus4Code,
            'update_key_number' => $this->updateKeyNumber,
            'record_type_code' => $this->recordTypeCode,
            'carrier_route_id' => $this->carrierRouteId,
            'street_pre_directional_abbreviation' => $this->streetPreDirectionalAbbreviation,
            'street_name' => $this->streetName,
            'street_suffix_abbreviation' => $this->streetSuffixAbbreviation,
            'street_post_directional_abbreviation' => $this->streetPostDirectionalAbbreviation,
            'building_or_firm_name' => $this->buildingOrFirmName,
            'address_secondary_abbreviation' => $this->addressSecondaryAbbreviation,
            'base_alternate_code' => $this->baseAlternateCode,
            'lacs_status_indicator' => $this->lacsStatusIndicator,
            'government_building_indicator' => $this->governmentBuildingIndicator,
            'state_abbreviation' => $this->stateAbbreviation,
            'state' => $this->state,
            'municipality_city_state_key' => $this->municipalityCityStateKey,
            'urbanization_city_state_key' => $this->urbanizationCityStateKey,
            'preferred_last_line_city_state_key' => $this->preferredLastLineCityStateKey,
            'county' => $this->county,
            'city' => $this->city,
            'city_abbreviation' => $this->cityAbbreviation,
            'preferred_city' => $this->preferredCity,
            'city_state_name_facility_code' => $this->cityStateNameFacilityCode,
            'zip_classification_code' => $this->zipClassificationCode,
            'city_state_mailing_name_indicator' => $this->cityStateMailingNameIndicator,
            'carrier_route_rate_sortation' => $this->carrierRouteRateSortation,
            'finance_number' => $this->financeNumber,
            'congressional_district_number' => $this->congressionalDistrictNumber,
            'county_number' => $this->countyNumber,
        ];
    }
}

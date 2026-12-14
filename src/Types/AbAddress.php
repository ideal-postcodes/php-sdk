<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * AddressBase Core Address
 *
 * An address from Ordnance Survey's AddressBase Core, a flat cut of the approved addresses in Great Britain. Each record is one UPRN drawn from the local authority gazetteers: the National Land and Property Gazetteer for England and Wales, the One Scotland Address Gazetteer for Scotland. It carries the Royal Mail delivery point where one has been matched, property-level coordinates, a classification (`classification_code`), the key identifiers (`uprn`, `parent_uprn`, `udprn`, `usrn`, `toid`), the contributing authority (`gss_code`), coordinate quality (`rpc`) and the change the latest supply applied (`change_code`). Ordnance Survey publishes around 35 million records and refreshes them weekly.
 *
 * How it differs from the neighbouring datasets:
 *
 * - **AddressBase Premium** (`abp`) is the full gazetteer: around 40 million UPRNs including historic and provisional records, the local authority address breakdown (`pao_*`, `sao_*`), lifecycle (`logical_status`, `blpu_state`), Welsh alternatives, the street record and cross references to the Valuation Office Agency and ONS, refreshed every six weeks. AddressBase Core carries none of these. Use it when one approved address per UPRN, with coordinates and a classification, is enough.
 * - **Royal Mail PAF** (`paf`) lists delivery points only, keyed by UDPRN. AddressBase Core keys on UPRN and also holds non-postal objects (substations, car parks, land parcels, parent shells) with no delivery point. On those records `udprn` is `0` and `delivery_point_suffix` is empty. Where a record matches PAF, `ab` renders the same `line_1` to `line_3` as `paf` for that UDPRN, bar a handful of records with a trailing range in the building name, which AddressBase Core keeps whole.
 * - The Ordnance Survey end of life notice for autumn 2027 covers AddressBase and AddressBase Plus, not AddressBase Core.
 *
 * @phpstan-type AbAddressArray array{id: string, country_iso: string, dataset: 'ab', language: 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh', line_1: string, line_2: string, line_3: string, premise: string, uprn: string, udprn: int, parent_uprn: string, usrn: int, toid: string, classification_code: string, eastings: float|int, northings: float|int, latitude: float|int, longitude: float|int, single_address_line: string, street_name: string, locality: string, town_name: string, delivery_point_suffix: string, post_town: string, gss_code: string, rpc: int, last_update_date: string, island: string, change_code: 'I'|'U'|'D', building_name: string, building_number: string, sub_building: string, postcode: string, po_box: string, organisation: string, country: string, county: string, district: string, ward: string, traditional_county: string, administrative_county: string, postal_county: string}
 *
 * @implements ResponseContract<AbAddressArray>
 */
final class AbAddress implements ResponseContract
{
    /** @use ArrayAccessible<AbAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * 3-letter country code (ISO 3166-1)
         *
         * @var string
         */
        public readonly mixed $countryIso,
        /**
         * Indicates the provenance of an address
         *
         * @var 'ab'
         */
        public readonly mixed $dataset,
        /**
         * Language represented by 2-letter ISO Code (639-1)
         *
         * @var 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh'
         */
        public readonly mixed $language,
        /**
         * First Address Line. Often contains premise and thoroughfare information. In the case of a commercial premise, the first line is always the full name of the registered organisation. Never empty.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second Address Line. Often contains thoroughfare and locality information. May be empty
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Third address line. Takes the address elements left after `line_1` and `line_2` are filled; where the address needs more than three lines the remaining elements are joined into `line_3`, comma separated. May be empty.
         *
         * @var string
         */
        public readonly mixed $line3,
        /**
         * A pre-computed string which sensibly combines the building name, sub-building and building number fields into a single, simple premise string. Ideal if you want to pull premise information and thoroughfare information separately instead of using the address lines.
         *
         * @var string
         */
        public readonly mixed $premise,
        /**
         * Unique Property Reference Number (UPRN) assigned by the LLPG Custodian or Ordnance Survey.
         *
         * @var string
         */
        public readonly mixed $uprn,
        /**
         * Royal Mail's Unique Delivery Point Reference Number (UDPRN). `0` where the record has no matching PAF delivery point.
         *
         * @var int
         */
        public readonly mixed $udprn,
        /**
         * UPRN of the parent record where a parent-child relationship exists. Empty where the record has no parent.
         *
         * @var string
         */
        public readonly mixed $parentUprn,
        /**
         * Unique Street Reference Number assigned by the Street Name and Numbering Custodian or by Ordnance Survey, depending on the address record.
         *
         * @var int
         */
        public readonly mixed $usrn,
        /**
         * The Topographic Identifier taken from OS MasterMap Topography Layer. This TOID is assigned to the UPRN by performing a spatial intersection between the two identifiers. It consists of the letters 'osgb' followed by up to sixteen digits. May be empty.
         *
         * @var string
         */
        public readonly mixed $toid,
        /**
         * A code that describes the classification of the address record to a maximum of a secondary level. The first letter is the primary class (e.g. `R` residential, `C` commercial, `L` land), the second the secondary class (e.g. `RD` dwelling).
         *
         * @var string
         */
        public readonly mixed $classificationCode,
        /**
         * A value in metres defining the x location in accordance with the British National Grid.
         *
         * @var float
         */
        public readonly mixed $eastings,
        /**
         * A value in metres defining the y location in accordance with the British National Grid.
         *
         * @var float
         */
        public readonly mixed $northings,
        /**
         * A value defining the Latitude location in accordance with the ETRS89 coordinate reference system.
         *
         * @var float
         */
        public readonly mixed $latitude,
        /**
         * A value defining the Longitude location in accordance with the ETRS89 coordinate reference system.
         *
         * @var float
         */
        public readonly mixed $longitude,
        /**
         * A single attribute containing text concatenation of the address elements separated by a comma.
         *
         * @var string
         */
        public readonly mixed $singleAddressLine,
        /**
         * Street / Road name for the address record.
         *
         * @var string
         */
        public readonly mixed $streetName,
        /**
         * A locality defines an area or geographical identifier within a town, village or hamlet. Locality represents the lower level geographical area. The locality field should be used in conjunction with the town name and street description fields to uniquely identify a geographic area where there may be more than one within an administrative area.
         *
         * @var string
         */
        public readonly mixed $locality,
        /**
         * Geographical town name assigned by the Local Authority. Note this can differ from the post town assigned by Royal Mail.
         *
         * @var string
         */
        public readonly mixed $townName,
        /**
         * A two-character code uniquely identifying an individual delivery point within a postcode, assigned by Royal Mail. May be empty.
         *
         * @var string
         */
        public readonly mixed $deliveryPointSuffix,
        /**
         * The town or city in which the Royal Mail sorting office servicing this address record is located.
         *
         * @var string
         */
        public readonly mixed $postTown,
        /**
         * The Office for National Statistics Governmental Statistical Service (GSS) code representing the contributing Local Authority.
         *
         * @var string
         */
        public readonly mixed $gssCode,
        /**
         * Representative Point Code describes the accuracy of the coordinate that has been allocated to the UPRN as indicated by the Local Authority and enhanced using large scale OS data.
         *
         * @var int
         */
        public readonly mixed $rpc,
        /**
         * The latest date on which any of the attributes on this record were last changed.
         *
         * @var string
         */
        public readonly mixed $lastUpdateDate,
        /**
         * Third level of geographic area name to record island names where appropriate. May be empty.
         *
         * @var string
         */
        public readonly mixed $island,
        /**
         * The type of change last applied to the record. `I` insert, `U` update, `D` delete.
         *
         * @var 'I'|'U'|'D'
         */
        public readonly mixed $changeCode,
        /**
         * The building name is a description applied to a single address or a group of addresses. May be empty.
         *
         * @var string
         */
        public readonly mixed $buildingName,
        /**
         * The building number is a number or range of numbers given to a single address or a group of addresses. May be empty.
         *
         * @var string
         */
        public readonly mixed $buildingNumber,
        /**
         * The sub-building name and/or number for the address record. May be empty.
         *
         * @var string
         */
        public readonly mixed $subBuilding,
        /**
         * A postcode assigned by Royal Mail for the address record.
         *
         * @var string
         */
        public readonly mixed $postcode,
        /**
         * Text concatenation of 'PO BOX' and the Post Office Box (PO Box) number or 'BFPO' and the British Forces Post Office number. May be empty.
         *
         * @var string
         */
        public readonly mixed $poBox,
        /**
         * The organisation name is the business name given, when appropriate, to an address record. May be empty.
         *
         * @var string
         */
        public readonly mixed $organisation,
        /**
         * Full country names (ISO 3166)
         *
         * @var string
         */
        public readonly mixed $country,
        /**
         * Since postal, administrative or traditional counties may not apply to some addresses, the county field is designed to return whatever county data is available. Normally, the postal county is returned. If this is not present, the county field will fall back to the administrative county. If the administrative county is also not present, the county field will fall back to the traditional county. May be empty in cases where no administrative, postal or traditional county is present.
         *
         * @var string
         */
        public readonly mixed $county,
        /**
         * The current district/unitary authority to which the postcode has been assigned.
         *
         * @var string
         */
        public readonly mixed $district,
        /**
         * The current administrative/electoral area to which the postcode has been assigned. May be empty for a small number of addresses.
         *
         * @var string
         */
        public readonly mixed $ward,
        /**
         * Traditional counties are provided by the Association of British Counties. It is historical data, and can date from the 1800s. May be empty.
         *
         * @var string
         */
        public readonly mixed $traditionalCounty,
        /**
         * The current administrative county to which the postcode has been assigned.
         *
         * @var string
         */
        public readonly mixed $administrativeCounty,
        /**
         * Postal counties were used for the distribution of mail before the Postcode system was introduced in the 1970s. The Former Postal County was the Administrative County at the time. This data rarely changes. May be empty.
         *
         * @var string
         */
        public readonly mixed $postalCounty,
    ) {}

    /**
     * @param  AbAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            countryIso: self::string($attributes['country_iso'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            language: $attributes['language'] ?? null,
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            line3: self::string($attributes['line_3'] ?? null),
            premise: self::string($attributes['premise'] ?? null),
            uprn: self::string($attributes['uprn'] ?? null),
            udprn: self::int($attributes['udprn'] ?? null),
            parentUprn: self::string($attributes['parent_uprn'] ?? null),
            usrn: self::int($attributes['usrn'] ?? null),
            toid: self::string($attributes['toid'] ?? null),
            classificationCode: self::string($attributes['classification_code'] ?? null),
            eastings: self::float($attributes['eastings'] ?? null),
            northings: self::float($attributes['northings'] ?? null),
            latitude: self::float($attributes['latitude'] ?? null),
            longitude: self::float($attributes['longitude'] ?? null),
            singleAddressLine: self::string($attributes['single_address_line'] ?? null),
            streetName: self::string($attributes['street_name'] ?? null),
            locality: self::string($attributes['locality'] ?? null),
            townName: self::string($attributes['town_name'] ?? null),
            deliveryPointSuffix: self::string($attributes['delivery_point_suffix'] ?? null),
            postTown: self::string($attributes['post_town'] ?? null),
            gssCode: self::string($attributes['gss_code'] ?? null),
            rpc: self::int($attributes['rpc'] ?? null),
            lastUpdateDate: self::string($attributes['last_update_date'] ?? null),
            island: self::string($attributes['island'] ?? null),
            changeCode: $attributes['change_code'] ?? null,
            buildingName: self::string($attributes['building_name'] ?? null),
            buildingNumber: self::string($attributes['building_number'] ?? null),
            subBuilding: self::string($attributes['sub_building'] ?? null),
            postcode: self::string($attributes['postcode'] ?? null),
            poBox: self::string($attributes['po_box'] ?? null),
            organisation: self::string($attributes['organisation'] ?? null),
            country: self::string($attributes['country'] ?? null),
            county: self::string($attributes['county'] ?? null),
            district: self::string($attributes['district'] ?? null),
            ward: self::string($attributes['ward'] ?? null),
            traditionalCounty: self::string($attributes['traditional_county'] ?? null),
            administrativeCounty: self::string($attributes['administrative_county'] ?? null),
            postalCounty: self::string($attributes['postal_county'] ?? null),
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
            'premise' => $this->premise,
            'uprn' => $this->uprn,
            'udprn' => $this->udprn,
            'parent_uprn' => $this->parentUprn,
            'usrn' => $this->usrn,
            'toid' => $this->toid,
            'classification_code' => $this->classificationCode,
            'eastings' => $this->eastings,
            'northings' => $this->northings,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'single_address_line' => $this->singleAddressLine,
            'street_name' => $this->streetName,
            'locality' => $this->locality,
            'town_name' => $this->townName,
            'delivery_point_suffix' => $this->deliveryPointSuffix,
            'post_town' => $this->postTown,
            'gss_code' => $this->gssCode,
            'rpc' => $this->rpc,
            'last_update_date' => $this->lastUpdateDate,
            'island' => $this->island,
            'change_code' => $this->changeCode,
            'building_name' => $this->buildingName,
            'building_number' => $this->buildingNumber,
            'sub_building' => $this->subBuilding,
            'postcode' => $this->postcode,
            'po_box' => $this->poBox,
            'organisation' => $this->organisation,
            'country' => $this->country,
            'county' => $this->county,
            'district' => $this->district,
            'ward' => $this->ward,
            'traditional_county' => $this->traditionalCounty,
            'administrative_county' => $this->administrativeCounty,
            'postal_county' => $this->postalCounty,
        ];
    }
}

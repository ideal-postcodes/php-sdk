<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Switzerland and Liechtenstein Address
 *
 * An address in the Swisstopo dataset, which covers Switzerland and Liechtenstein.
 *
 * Fields are grouped by the upstream Swisstopo product they come from: the building address directory (`gebaeudeadressverzeichnis`), the street directory (`strassenverzeichnis`) and the official directory of towns and cities (`amtovz`).
 *
 * Records marked as multilingual upstream are split into one address per street name, so `language` identifies the language of the street name.
 *
 * @phpstan-type SwtAddressArray array{id: string, dataset: 'swt', country: 'Switzerland'|'Liechtenstein', country_iso: 'CHE'|'LIE', country_iso_2: 'CH'|'LI', language: 'de'|'fr'|'it'|'rm', canton: string, address: string, line_1: string, line_2: string, latitude: string|float|int, longitude: string|float|int, adr_egaid: int, str_esid: int, bdg_egid: int, adr_edid: int, stn_label: string, adr_number: string, bdg_category: string, bdg_name: string, zip_label: string, com_fosnr: int, com_name: string, com_canton: string, adr_status: string, adr_official: bool, adr_modified: string, adr_easting: string, adr_northing: string, str_type: string, str_status: string, str_official: bool, str_modified: string, str_easting: string, str_northing: string, ortschaftsname: string, plz4: string, zusatzziffer: string|null, zip_id: int|null, gemeindename: string|null, bfs_nr: int|null, kantonskürzel: string, sprache: string|null, validity: string|null}
 *
 * @implements ResponseContract<SwtAddressArray>
 */
final class SwtAddress implements ResponseContract
{
    /** @use ArrayAccessible<SwtAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'swt'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Switzerland'|'Liechtenstein'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'CHE'|'LIE'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'CH'|'LI'
         */
        public readonly mixed $countryIso2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'de'|'fr'|'it'|'rm'
         */
        public readonly mixed $language,
        /**
         * Canton name, in the language of the address (e.g. `"Basel-Stadt"`, `"Grigioni"`, `"Grischun"`). For Liechtenstein addresses this is the district.
         *
         * @var string
         */
        public readonly mixed $canton,
        /**
         * House number. Same value as `adr_number`.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * First address line. The building name where present, otherwise the street name and house number.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line. The street name and house number where `line_1` holds a building name.
         *
         * @var string
         */
        public readonly mixed $line2,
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
         * Federal building address identifier (Eidgenössischer Gebäudeadressidentifikator).
         *
         * @var int
         */
        public readonly mixed $adrEgaid,
        /**
         * Federal street identifier (Eidgenössischer Strassenidentifikator). Joins the address to the street directory.
         *
         * @var int
         */
        public readonly mixed $strEsid,
        /**
         * Federal building identifier (Eidgenössischer Gebäudeidentifikator).
         *
         * @var int
         */
        public readonly mixed $bdgEgid,
        /**
         * Entrance identifier within the building.
         *
         * @var int
         */
        public readonly mixed $adrEdid,
        /**
         * Street name label. For French and Italian addresses the leading street type is lowercased (e.g. `"rue de la Gare"`).
         *
         * @var string
         */
        public readonly mixed $stnLabel,
        /**
         * House/address number (e.g. `"12"`, `"12A"`).
         *
         * @var string
         */
        public readonly mixed $adrNumber,
        /**
         * Building category from the Federal Building and Dwelling Register (GWR), e.g. `"residential"`, `"non_residential"`.
         *
         * @var string
         */
        public readonly mixed $bdgCategory,
        /**
         * Building name.
         *
         * @var string
         */
        public readonly mixed $bdgName,
        /**
         * Postal code and locality label (e.g. `"8001 Zürich"`).
         *
         * @var string
         */
        public readonly mixed $zipLabel,
        /**
         * Federal municipality number assigned by the Federal Statistical Office (FSO/BFS).
         *
         * @var int
         */
        public readonly mixed $comFosnr,
        /**
         * Municipality name.
         *
         * @var string
         */
        public readonly mixed $comName,
        /**
         * Canton abbreviation (e.g. `"ZH"`, `"BE"`).
         *
         * @var string
         */
        public readonly mixed $comCanton,
        /**
         * Address status from the GWR, e.g. `"real"`, `"projected"`.
         *
         * @var string
         */
        public readonly mixed $adrStatus,
        /**
         * Whether the address is an official address.
         *
         * @var bool
         */
        public readonly mixed $adrOfficial,
        /**
         * Date the address record was last modified, formatted `DD.MM.YYYY`.
         *
         * @var string
         */
        public readonly mixed $adrModified,
        /**
         * Easting coordinate of the address in the Swiss coordinate system CH1903+/LV95 (EPSG:2056), in metres.
         *
         * @var string
         */
        public readonly mixed $adrEasting,
        /**
         * Northing coordinate of the address in the Swiss coordinate system CH1903+/LV95 (EPSG:2056), in metres.
         *
         * @var string
         */
        public readonly mixed $adrNorthing,
        /**
         * Street type, e.g. `"Street"`, `"Area"`.
         *
         * @var string
         */
        public readonly mixed $strType,
        /**
         * Street status, e.g. `"real"`, `"projected"`.
         *
         * @var string
         */
        public readonly mixed $strStatus,
        /**
         * Whether the street name is official.
         *
         * @var bool
         */
        public readonly mixed $strOfficial,
        /**
         * Date the street record was last modified, formatted `DD.MM.YYYY`.
         *
         * @var string
         */
        public readonly mixed $strModified,
        /**
         * Easting coordinate of the street centroid in the Swiss coordinate system CH1903+/LV95 (EPSG:2056), in metres.
         *
         * @var string
         */
        public readonly mixed $strEasting,
        /**
         * Northing coordinate of the street centroid in the Swiss coordinate system CH1903+/LV95 (EPSG:2056), in metres.
         *
         * @var string
         */
        public readonly mixed $strNorthing,
        /**
         * Locality name from the Official Directory of Towns and Cities (Amtliches Ortschaftenverzeichnis).
         *
         * @var string
         */
        public readonly mixed $ortschaftsname,
        /**
         * 4-digit Swiss postal code, zero padded.
         *
         * @var string
         */
        public readonly mixed $plz4,
        /**
         * 2-digit supplementary code distinguishing localities that share a 4-digit postal code.
         *
         * @var string|null
         */
        public readonly mixed $zusatzziffer,
        /**
         * Unique identifier for the postal code record.
         *
         * @var int|null
         */
        public readonly mixed $zipId,
        /**
         * Municipality name (Gemeindename) from the locality directory.
         *
         * @var string|null
         */
        public readonly mixed $gemeindename,
        /**
         * Federal municipality number assigned by the Federal Statistical Office (BFS-Nr).
         *
         * @var int|null
         */
        public readonly mixed $bfsNr,
        /**
         * Canton abbreviation from the locality directory (e.g. `"ZH"`, `"GE"`).
         *
         * @var string
         */
        public readonly mixed $kantonskürzel,
        /**
         * Language of the address, mirroring `language`.
         *
         * @var string|null
         */
        public readonly mixed $sprache,
        /**
         * Date the postal code record became valid, formatted `YYYY-MM-DD`.
         *
         * @var string|null
         */
        public readonly mixed $validity,
    ) {}

    /**
     * @param  SwtAddressArray  $attributes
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
            canton: self::string($attributes['canton'] ?? null),
            address: self::string($attributes['address'] ?? null),
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            adrEgaid: self::int($attributes['adr_egaid'] ?? null),
            strEsid: self::int($attributes['str_esid'] ?? null),
            bdgEgid: self::int($attributes['bdg_egid'] ?? null),
            adrEdid: self::int($attributes['adr_edid'] ?? null),
            stnLabel: self::string($attributes['stn_label'] ?? null),
            adrNumber: self::string($attributes['adr_number'] ?? null),
            bdgCategory: self::string($attributes['bdg_category'] ?? null),
            bdgName: self::string($attributes['bdg_name'] ?? null),
            zipLabel: self::string($attributes['zip_label'] ?? null),
            comFosnr: self::int($attributes['com_fosnr'] ?? null),
            comName: self::string($attributes['com_name'] ?? null),
            comCanton: self::string($attributes['com_canton'] ?? null),
            adrStatus: self::string($attributes['adr_status'] ?? null),
            adrOfficial: $attributes['adr_official'] ?? null,
            adrModified: self::string($attributes['adr_modified'] ?? null),
            adrEasting: self::string($attributes['adr_easting'] ?? null),
            adrNorthing: self::string($attributes['adr_northing'] ?? null),
            strType: self::string($attributes['str_type'] ?? null),
            strStatus: self::string($attributes['str_status'] ?? null),
            strOfficial: $attributes['str_official'] ?? null,
            strModified: self::string($attributes['str_modified'] ?? null),
            strEasting: self::string($attributes['str_easting'] ?? null),
            strNorthing: self::string($attributes['str_northing'] ?? null),
            ortschaftsname: self::string($attributes['ortschaftsname'] ?? null),
            plz4: self::string($attributes['plz4'] ?? null),
            zusatzziffer: self::string($attributes['zusatzziffer'] ?? null),
            zipId: self::int($attributes['zip_id'] ?? null),
            gemeindename: self::string($attributes['gemeindename'] ?? null),
            bfsNr: self::int($attributes['bfs_nr'] ?? null),
            kantonskürzel: self::string($attributes['kantonskürzel'] ?? null),
            sprache: self::string($attributes['sprache'] ?? null),
            validity: self::string($attributes['validity'] ?? null),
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
            'canton' => $this->canton,
            'address' => $this->address,
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'adr_egaid' => $this->adrEgaid,
            'str_esid' => $this->strEsid,
            'bdg_egid' => $this->bdgEgid,
            'adr_edid' => $this->adrEdid,
            'stn_label' => $this->stnLabel,
            'adr_number' => $this->adrNumber,
            'bdg_category' => $this->bdgCategory,
            'bdg_name' => $this->bdgName,
            'zip_label' => $this->zipLabel,
            'com_fosnr' => $this->comFosnr,
            'com_name' => $this->comName,
            'com_canton' => $this->comCanton,
            'adr_status' => $this->adrStatus,
            'adr_official' => $this->adrOfficial,
            'adr_modified' => $this->adrModified,
            'adr_easting' => $this->adrEasting,
            'adr_northing' => $this->adrNorthing,
            'str_type' => $this->strType,
            'str_status' => $this->strStatus,
            'str_official' => $this->strOfficial,
            'str_modified' => $this->strModified,
            'str_easting' => $this->strEasting,
            'str_northing' => $this->strNorthing,
            'ortschaftsname' => $this->ortschaftsname,
            'plz4' => $this->plz4,
            'zusatzziffer' => $this->zusatzziffer,
            'zip_id' => $this->zipId,
            'gemeindename' => $this->gemeindename,
            'bfs_nr' => $this->bfsNr,
            'kantonskürzel' => $this->kantonskürzel,
            'sprache' => $this->sprache,
            'validity' => $this->validity,
        ];
    }
}

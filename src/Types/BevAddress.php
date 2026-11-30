<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Austria BEV Address
 *
 * An address from the Adressregister, Austria's official address register published by the Bundesamt für Eich- und Vermessungswesen (BEV) under Open Government Data Austria.
 *
 * One record per building at an address: the address (`adrcd`) is joined to its building (`subcd`, `objektnummer`), municipality, locality, street and census district lookups.
 *
 * Field names follow the German source. House numbers are decomposed into up to four number/letter/connector parts (`hausnrzahl1`-`hausnrzahl4`) and supplied pre-combined (`hnr_adr_zusammen`, `hnr_geb_zusammen`, `address`). Values sourced from list columns (`kgnr`, `objfunktkennziffer`) are returned comma-separated.
 *
 * @phpstan-type BevAddressArray array{id: string, dataset: 'bev', country: 'Austria', country_iso: 'AUT', country_iso_2: 'AT', language: 'de', address: string, line_1: string, line_2: string, latitude: string|float|int, longitude: string|float|int, adrcd: string, kgnr: string, gkz: string, okz: string, plz: string, skz: string, zaehlsprengel: string, hausnrtext: string, hausnrzahl1: int, hausnrbuchstabe1: string, hausnrverbindung1: string, hausnrzahl2: string|int, hausnrbuchstabe2: string, hausnrbereich: string, hnr_adr_zusammen: string, gnradresse: int, hofname: string, rw: string, hw: string, epsg: int, quelladresse: string, bestimmungsart: string, subcd: string, objektnummer: string, objfunktkennziffer: string, hauptadresse: int, hausnrverbindung2: string, hausnrzahl3: string|int, hausnrbuchstabe3: string, hausnrverbindung3: string, hausnrzahl4: string|int, hausnrbuchstabe4: string, hausnrgebaeudebez: string, hnr_geb_zusammen: string, eigenschaft: string, gemeindename: string, ortsname: string, strassenname: string, strassennamenzusatz: string, szusadrbest: int, zustellort: string, zustellort_id: string, zaehlsprengelname: string}
 *
 * @implements ResponseContract<BevAddressArray>
 */
final class BevAddress implements ResponseContract
{
    /** @use ArrayAccessible<BevAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'bev'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Austria'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'AUT'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'AT'
         */
        public readonly mixed $countryIso2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'de'
         */
        public readonly mixed $language,
        /**
         * Complete house number: `hnr_adr_zusammen` combined with `hnr_geb_zusammen`.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * First address line. The building or farmstead name (`hofname`) where one is present, otherwise the street line (street name plus `address`).
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line. The street line (street name plus `address`) where `line_1` holds the building name.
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
         * Unique identifier of the address
         *
         * @var string
         */
        public readonly mixed $adrcd,
        /**
         * Comma-separated cadastral numbers (Katastralgemeindenummer) of the land parcels associated with the address
         *
         * @var string
         */
        public readonly mixed $kgnr,
        /**
         * Municipality unique identifier
         *
         * @var string
         */
        public readonly mixed $gkz,
        /**
         * Locality unique identifier
         *
         * @var string
         */
        public readonly mixed $okz,
        /**
         * Postal code
         *
         * @var string
         */
        public readonly mixed $plz,
        /**
         * Street unique identifier
         *
         * @var string
         */
        public readonly mixed $skz,
        /**
         * Census district unique identifier
         *
         * @var string
         */
        public readonly mixed $zaehlsprengel,
        /**
         * Text before house number
         *
         * @var string
         */
        public readonly mixed $hausnrtext,
        /**
         * House number part 1
         *
         * @var int
         */
        public readonly mixed $hausnrzahl1,
        /**
         * House letter part 1
         *
         * @var string
         */
        public readonly mixed $hausnrbuchstabe1,
        /**
         * House number connector 1. `-` indicates `hausnrzahl1` to `hausnrzahl2` is a range.
         *
         * @var string
         */
        public readonly mixed $hausnrverbindung1,
        /**
         * @var string|int
         */
        public readonly mixed $hausnrzahl2,
        /**
         * House letter part 2
         *
         * @var string
         */
        public readonly mixed $hausnrbuchstabe2,
        /**
         * House number range scheme (even, odd, all or not specified), as German source text
         *
         * @var string
         */
        public readonly mixed $hausnrbereich,
        /**
         * Complete house number of the address (combination of house number parts and letters)
         *
         * @var string
         */
        public readonly mixed $hnrAdrZusammen,
        /**
         * Parcel number used as an address when no house number is present. `0` where unused.
         *
         * @var int
         */
        public readonly mixed $gnradresse,
        /**
         * Name of building or building complex (e.g. farmstead), title cased
         *
         * @var string
         */
        public readonly mixed $hofname,
        /**
         * Easting / X coordinate in the coordinate reference system given by `epsg`
         *
         * @var string
         */
        public readonly mixed $rw,
        /**
         * Northing / Y coordinate in the coordinate reference system given by `epsg`
         *
         * @var string
         */
        public readonly mixed $hw,
        /**
         * Coordinate reference system identifier for `rw` and `hw`
         *
         * @var int
         */
        public readonly mixed $epsg,
        /**
         * Coordinate accuracy level (building level, parcel level, etc.)
         *
         * @var string
         */
        public readonly mixed $quelladresse,
        /**
         * Coordinate determination method (DKM, surveying office, municipality, etc.)
         *
         * @var string
         */
        public readonly mixed $bestimmungsart,
        /**
         * Subcode to distinguish multiple buildings at the same address
         *
         * @var string
         */
        public readonly mixed $subcd,
        /**
         * Object number of the building
         *
         * @var string
         */
        public readonly mixed $objektnummer,
        /**
         * Comma-separated building function codes for the building (e.g. `01` pharmacy, `04` fire department, `08` school, `99` no function assigned)
         *
         * @var string
         */
        public readonly mixed $objfunktkennziffer,
        /**
         * `1` where this is the primary address for the associated building, `0` otherwise
         *
         * @var int
         */
        public readonly mixed $hauptadresse,
        /**
         * House number connector 2
         *
         * @var string
         */
        public readonly mixed $hausnrverbindung2,
        /**
         * @var string|int
         */
        public readonly mixed $hausnrzahl3,
        /**
         * House letter part 3
         *
         * @var string
         */
        public readonly mixed $hausnrbuchstabe3,
        /**
         * House number connector 3
         *
         * @var string
         */
        public readonly mixed $hausnrverbindung3,
        /**
         * @var string|int
         */
        public readonly mixed $hausnrzahl4,
        /**
         * House letter part 4
         *
         * @var string
         */
        public readonly mixed $hausnrbuchstabe4,
        /**
         * Building description
         *
         * @var string
         */
        public readonly mixed $hausnrgebaeudebez,
        /**
         * Complete building designation (combination of house number and building designation)
         *
         * @var string
         */
        public readonly mixed $hnrGebZusammen,
        /**
         * Code indicating the primary use or function of the building (e.g. `01` one apartment, `02` two or more apartments, `05` office building)
         *
         * @var string
         */
        public readonly mixed $eigenschaft,
        /**
         * Name of the municipality
         *
         * @var string
         */
        public readonly mixed $gemeindename,
        /**
         * Name of the locality
         *
         * @var string
         */
        public readonly mixed $ortsname,
        /**
         * Name of the street
         *
         * @var string
         */
        public readonly mixed $strassenname,
        /**
         * Street type (e.g. "Allee", "Strasse")
         *
         * @var string
         */
        public readonly mixed $strassennamenzusatz,
        /**
         * Indicates whether the street type is included in the street name
         *
         * @var int
         */
        public readonly mixed $szusadrbest,
        /**
         * Postal town name
         *
         * @var string
         */
        public readonly mixed $zustellort,
        /**
         * Postal town identifier
         *
         * @var string
         */
        public readonly mixed $zustellortId,
        /**
         * Name of the census district
         *
         * @var string
         */
        public readonly mixed $zaehlsprengelname,
    ) {}

    /**
     * @param  BevAddressArray  $attributes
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
            line2: self::string($attributes['line_2'] ?? null),
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            adrcd: self::string($attributes['adrcd'] ?? null),
            kgnr: self::string($attributes['kgnr'] ?? null),
            gkz: self::string($attributes['gkz'] ?? null),
            okz: self::string($attributes['okz'] ?? null),
            plz: self::string($attributes['plz'] ?? null),
            skz: self::string($attributes['skz'] ?? null),
            zaehlsprengel: self::string($attributes['zaehlsprengel'] ?? null),
            hausnrtext: self::string($attributes['hausnrtext'] ?? null),
            hausnrzahl1: self::int($attributes['hausnrzahl1'] ?? null),
            hausnrbuchstabe1: self::string($attributes['hausnrbuchstabe1'] ?? null),
            hausnrverbindung1: self::string($attributes['hausnrverbindung1'] ?? null),
            hausnrzahl2: $attributes['hausnrzahl2'] ?? null,
            hausnrbuchstabe2: self::string($attributes['hausnrbuchstabe2'] ?? null),
            hausnrbereich: self::string($attributes['hausnrbereich'] ?? null),
            hnrAdrZusammen: self::string($attributes['hnr_adr_zusammen'] ?? null),
            gnradresse: self::int($attributes['gnradresse'] ?? null),
            hofname: self::string($attributes['hofname'] ?? null),
            rw: self::string($attributes['rw'] ?? null),
            hw: self::string($attributes['hw'] ?? null),
            epsg: self::int($attributes['epsg'] ?? null),
            quelladresse: self::string($attributes['quelladresse'] ?? null),
            bestimmungsart: self::string($attributes['bestimmungsart'] ?? null),
            subcd: self::string($attributes['subcd'] ?? null),
            objektnummer: self::string($attributes['objektnummer'] ?? null),
            objfunktkennziffer: self::string($attributes['objfunktkennziffer'] ?? null),
            hauptadresse: self::int($attributes['hauptadresse'] ?? null),
            hausnrverbindung2: self::string($attributes['hausnrverbindung2'] ?? null),
            hausnrzahl3: $attributes['hausnrzahl3'] ?? null,
            hausnrbuchstabe3: self::string($attributes['hausnrbuchstabe3'] ?? null),
            hausnrverbindung3: self::string($attributes['hausnrverbindung3'] ?? null),
            hausnrzahl4: $attributes['hausnrzahl4'] ?? null,
            hausnrbuchstabe4: self::string($attributes['hausnrbuchstabe4'] ?? null),
            hausnrgebaeudebez: self::string($attributes['hausnrgebaeudebez'] ?? null),
            hnrGebZusammen: self::string($attributes['hnr_geb_zusammen'] ?? null),
            eigenschaft: self::string($attributes['eigenschaft'] ?? null),
            gemeindename: self::string($attributes['gemeindename'] ?? null),
            ortsname: self::string($attributes['ortsname'] ?? null),
            strassenname: self::string($attributes['strassenname'] ?? null),
            strassennamenzusatz: self::string($attributes['strassennamenzusatz'] ?? null),
            szusadrbest: self::int($attributes['szusadrbest'] ?? null),
            zustellort: self::string($attributes['zustellort'] ?? null),
            zustellortId: self::string($attributes['zustellort_id'] ?? null),
            zaehlsprengelname: self::string($attributes['zaehlsprengelname'] ?? null),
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
            'line_2' => $this->line2,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'adrcd' => $this->adrcd,
            'kgnr' => $this->kgnr,
            'gkz' => $this->gkz,
            'okz' => $this->okz,
            'plz' => $this->plz,
            'skz' => $this->skz,
            'zaehlsprengel' => $this->zaehlsprengel,
            'hausnrtext' => $this->hausnrtext,
            'hausnrzahl1' => $this->hausnrzahl1,
            'hausnrbuchstabe1' => $this->hausnrbuchstabe1,
            'hausnrverbindung1' => $this->hausnrverbindung1,
            'hausnrzahl2' => $this->hausnrzahl2,
            'hausnrbuchstabe2' => $this->hausnrbuchstabe2,
            'hausnrbereich' => $this->hausnrbereich,
            'hnr_adr_zusammen' => $this->hnrAdrZusammen,
            'gnradresse' => $this->gnradresse,
            'hofname' => $this->hofname,
            'rw' => $this->rw,
            'hw' => $this->hw,
            'epsg' => $this->epsg,
            'quelladresse' => $this->quelladresse,
            'bestimmungsart' => $this->bestimmungsart,
            'subcd' => $this->subcd,
            'objektnummer' => $this->objektnummer,
            'objfunktkennziffer' => $this->objfunktkennziffer,
            'hauptadresse' => $this->hauptadresse,
            'hausnrverbindung2' => $this->hausnrverbindung2,
            'hausnrzahl3' => $this->hausnrzahl3,
            'hausnrbuchstabe3' => $this->hausnrbuchstabe3,
            'hausnrverbindung3' => $this->hausnrverbindung3,
            'hausnrzahl4' => $this->hausnrzahl4,
            'hausnrbuchstabe4' => $this->hausnrbuchstabe4,
            'hausnrgebaeudebez' => $this->hausnrgebaeudebez,
            'hnr_geb_zusammen' => $this->hnrGebZusammen,
            'eigenschaft' => $this->eigenschaft,
            'gemeindename' => $this->gemeindename,
            'ortsname' => $this->ortsname,
            'strassenname' => $this->strassenname,
            'strassennamenzusatz' => $this->strassennamenzusatz,
            'szusadrbest' => $this->szusadrbest,
            'zustellort' => $this->zustellort,
            'zustellort_id' => $this->zustellortId,
            'zaehlsprengelname' => $this->zaehlsprengelname,
        ];
    }
}

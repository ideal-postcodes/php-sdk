<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * GeoNames Place
 *
 * The GeoNames record backing a place, as indexed.
 *
 * Only administrative divisions (feature class `A`) and capital or seat-of-administration cities (feature codes `PPLC` and `PPLA*`) are indexed. Historical features (feature codes ending in `H`) are excluded.
 *
 * @phpstan-type GeonamesPlaceArray array{id: string, dataset: 'geonames', geonameid: int, name: string, asciiname: string, alternatenames: list<string>, language: 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh', latitude: string|float|int, longitude: string|float|int, feature_class: 'A'|'P', feature_code: string, country_code: string, country_iso: string, cc2: list<string>, admin1_name: string, admin1_geonameid: int|null, admin1_code: string, admin2_name: string, admin2_geonameid: int|null, admin2_code: string, admin3_code: string, admin4_code: string, population: string, elevation: int|null, dem: int|null, timezone: string, modification_date: string}
 *
 * @implements ResponseContract<GeonamesPlaceArray>
 */
final class GeonamesPlace implements ResponseContract
{
    /** @use ArrayAccessible<GeonamesPlaceArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Unique place ID
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Indicates the provenance of a place
         *
         * @var 'geonames'
         */
        public readonly mixed $dataset,
        /**
         * Unique identifier for GeoNames place
         *
         * @var int
         */
        public readonly mixed $geonameid,
        /**
         * Place name (UTF8)
         *
         * @var string
         */
        public readonly mixed $name,
        /**
         * Place name (ASCII). Empty string if not available
         *
         * @var string
         */
        public readonly mixed $asciiname,
        /**
         * List of alternate names for the place
         *
         * @var list<string>
         */
        public readonly mixed $alternatenames,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh'
         */
        public readonly mixed $language,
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
         * GeoNames single letter feature class (http://www.geonames.org/export/codes.html). Only two are indexed
         *
         * @var 'A'|'P'
         */
        public readonly mixed $featureClass,
        /**
         * Full GeoNames feature code (http://www.geonames.org/export/codes.html)
         *
         * @var string
         */
        public readonly mixed $featureCode,
        /**
         * 2 letter ISO country code. Empty string if not available
         *
         * @var string
         */
        public readonly mixed $countryCode,
        /**
         * 3 letter ISO country code derived from `country_code`. Empty string if the country cannot be resolved
         *
         * @var string
         */
        public readonly mixed $countryIso,
        /**
         * List of other country codes mapping to this place
         *
         * @var list<string>
         */
        public readonly mixed $cc2,
        /**
         * Name of first administrative area. Empty string if not available
         *
         * @var string
         */
        public readonly mixed $admin1Name,
        /**
         * GeoName ID for first administrative area
         *
         * @var int|null
         */
        public readonly mixed $admin1Geonameid,
        /**
         * Fipscode (subject to change to iso code)
         *
         * @var string
         */
        public readonly mixed $admin1Code,
        /**
         * Name of second administrative area. Empty string if not available
         *
         * @var string
         */
        public readonly mixed $admin2Name,
        /**
         * GeoName ID for second administrative area
         *
         * @var int|null
         */
        public readonly mixed $admin2Geonameid,
        /**
         * Code for the second administrative division
         *
         * @var string
         */
        public readonly mixed $admin2Code,
        /**
         * Code for third level administrative division
         *
         * @var string
         */
        public readonly mixed $admin3Code,
        /**
         * Code for fourth level administrative division
         *
         * @var string
         */
        public readonly mixed $admin4Code,
        /**
         * Population at place. Represented as a string as it can be larger than a 32 bit integer
         *
         * @var string
         */
        public readonly mixed $population,
        /**
         * Elevation in metres. `null` if not available
         *
         * @var int|null
         */
        public readonly mixed $elevation,
        /**
         * Digital elevation model (srtm3 or gtopo30), average elevation in metres
         *
         * @var int|null
         */
        public readonly mixed $dem,
        /**
         * The IANA timezone ID. Empty string if not available
         *
         * @var string
         */
        public readonly mixed $timezone,
        /**
         * Date the GeoNames record was last modified
         *
         * @var string
         */
        public readonly mixed $modificationDate,
    ) {}

    /**
     * @param  GeonamesPlaceArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            geonameid: self::int($attributes['geonameid'] ?? null),
            name: self::string($attributes['name'] ?? null),
            asciiname: self::string($attributes['asciiname'] ?? null),
            alternatenames: self::map($attributes['alternatenames'] ?? [], static fn ($item) => self::string($item)),
            language: $attributes['language'] ?? null,
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            featureClass: $attributes['feature_class'] ?? null,
            featureCode: self::string($attributes['feature_code'] ?? null),
            countryCode: self::string($attributes['country_code'] ?? null),
            countryIso: self::string($attributes['country_iso'] ?? null),
            cc2: self::map($attributes['cc2'] ?? [], static fn ($item) => self::string($item)),
            admin1Name: self::string($attributes['admin1_name'] ?? null),
            admin1Geonameid: self::int($attributes['admin1_geonameid'] ?? null),
            admin1Code: self::string($attributes['admin1_code'] ?? null),
            admin2Name: self::string($attributes['admin2_name'] ?? null),
            admin2Geonameid: self::int($attributes['admin2_geonameid'] ?? null),
            admin2Code: self::string($attributes['admin2_code'] ?? null),
            admin3Code: self::string($attributes['admin3_code'] ?? null),
            admin4Code: self::string($attributes['admin4_code'] ?? null),
            population: self::string($attributes['population'] ?? null),
            elevation: self::int($attributes['elevation'] ?? null),
            dem: self::int($attributes['dem'] ?? null),
            timezone: self::string($attributes['timezone'] ?? null),
            modificationDate: self::string($attributes['modification_date'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'dataset' => $this->dataset,
            'geonameid' => $this->geonameid,
            'name' => $this->name,
            'asciiname' => $this->asciiname,
            'alternatenames' => $this->alternatenames,
            'language' => $this->language,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'feature_class' => $this->featureClass,
            'feature_code' => $this->featureCode,
            'country_code' => $this->countryCode,
            'country_iso' => $this->countryIso,
            'cc2' => $this->cc2,
            'admin1_name' => $this->admin1Name,
            'admin1_geonameid' => $this->admin1Geonameid,
            'admin1_code' => $this->admin1Code,
            'admin2_name' => $this->admin2Name,
            'admin2_geonameid' => $this->admin2Geonameid,
            'admin2_code' => $this->admin2Code,
            'admin3_code' => $this->admin3Code,
            'admin4_code' => $this->admin4Code,
            'population' => $this->population,
            'elevation' => $this->elevation,
            'dem' => $this->dem,
            'timezone' => $this->timezone,
            'modification_date' => $this->modificationDate,
        ];
    }
}

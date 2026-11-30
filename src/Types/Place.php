<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Place
 *
 * A geographical place: an administrative division, capital or seat of administration city drawn from GeoNames. `GET /places` returns a suggestion for each match and `GET /places/{place}` resolves a suggestion id to the full place. `native` holds the underlying GeoNames record.
 *
 * @phpstan-import-type GeonamesPlaceArray from GeonamesPlace
 * @phpstan-type PlaceArray array{id: string, dataset: 'geonames', name: string, descriptive_name: string, country_iso: string, language: 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh', longitude: string|float|int, latitude: string|float|int, native?: GeonamesPlaceArray|array<string, mixed>|null}
 *
 * @implements ResponseContract<PlaceArray>
 */
final class Place implements ResponseContract
{
    /** @use ArrayAccessible<PlaceArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for a place
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Indicates the provenance of a place.
         *
         * @var 'geonames'
         */
        public readonly mixed $dataset,
        /**
         * Place name
         *
         * @var string
         */
        public readonly mixed $name,
        /**
         * Longer form description of the place.
         *
         * @var string
         */
        public readonly mixed $descriptiveName,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var string
         */
        public readonly mixed $countryIso,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh'
         */
        public readonly mixed $language,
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
         * Native representation of a place
         *
         * @var GeonamesPlace|array<string, mixed>|null
         */
        public readonly mixed $native,
    ) {}

    /**
     * @param  PlaceArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            name: self::string($attributes['name'] ?? null),
            descriptiveName: self::string($attributes['descriptive_name'] ?? null),
            countryIso: self::string($attributes['country_iso'] ?? null),
            language: $attributes['language'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            latitude: $attributes['latitude'] ?? null,
            native: self::object($attributes['native'] ?? null, self::hydrateNative(...)),
        );
    }

    public function toArray(): array
    {
        $array = [
            'id' => $this->id,
            'dataset' => $this->dataset,
            'name' => $this->name,
            'descriptive_name' => $this->descriptiveName,
            'country_iso' => $this->countryIso,
            'language' => $this->language,
            'longitude' => $this->longitude,
            'latitude' => $this->latitude,
        ];

        if ($this->native !== null) {
            $array['native'] = ($this->native instanceof ResponseContract ? $this->native->toArray() : $this->native);
        }

        return $array;
    }

    /**
     * @param  GeonamesPlaceArray|array<string, mixed>  $value
     *
     * @return GeonamesPlace|array<string, mixed>
     */
    private static function hydrateNative(array $value): GeonamesPlace|array
    {
        if (self::matches($value, ['dataset' => ['geonames']], ['id', 'dataset', 'geonameid', 'name', 'asciiname', 'alternatenames', 'language', 'latitude', 'longitude', 'feature_class', 'feature_code', 'country_code', 'country_iso', 'cc2', 'admin1_name', 'admin1_geonameid', 'admin1_code', 'admin2_name', 'admin2_geonameid', 'admin2_code', 'admin3_code', 'admin4_code', 'population', 'elevation', 'dem', 'timezone', 'modification_date'])) {
            /** @var GeonamesPlaceArray $variant */
            $variant = $value;

            return GeonamesPlace::from($variant);
        }

        return $value;
    }
}

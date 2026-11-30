<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * France BAN Address
 *
 * Address from France's Base Adresse Nationale (BAN), the official open national
 * address database published via Etalab.
 *
 * BAN reaches house-number level only (`numero` + street + commune) - it carries
 * no sub-premise (unit, floor, building) data.
 *
 * @phpstan-type BanAddressArray array{id: string, dataset: 'ban', country: 'France', country_iso: 'FRA', country_iso_2: 'FR', language: 'fr', address: string, line_1: string|null, line_2: string|null, latitude: string|float|int, longitude: string|float|int, id_fantoir: string|null, numero: int|null, rep: string|null, nom_voie: string, code_postal: string|null, code_insee: string, nom_commune: string, code_insee_ancienne_commune: string|null, nom_ancienne_commune: string|null, x: string|null, y: string|null, lon: string|null, lat: string|null, type_position: string|null, alias: string|null, nom_ld: string|null, libelle_acheminement: string|null, nom_afnor: string|null, source_position: string|null, source_nom_voie: string|null, certification_commune: bool|null, cad_parcelles: string|null}
 *
 * @implements ResponseContract<BanAddressArray>
 */
final class BanAddress implements ResponseContract
{
    /** @use ArrayAccessible<BanAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'ban'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'France'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'FRA'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'FR'
         */
        public readonly mixed $countryIso2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'fr'
         */
        public readonly mixed $language,
        /**
         * The house number of the address (`numero`), without any suffix.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * First address line (house number, suffix, and street name).
         *
         * @var string|null
         */
        public readonly mixed $line1,
        /**
         * Second address line (postcode and municipality name).
         *
         * @var string|null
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
         * FANTOIR street identifier
         *
         * @var string|null
         */
        public readonly mixed $idFantoir,
        /**
         * House number
         *
         * @var int|null
         */
        public readonly mixed $numero,
        /**
         * House number suffix / répétition (`bis`, `ter`, `quater`, etc.)
         *
         * @var string|null
         */
        public readonly mixed $rep,
        /**
         * Street name
         *
         * @var string
         */
        public readonly mixed $nomVoie,
        /**
         * 5-digit postal code
         *
         * @var string|null
         */
        public readonly mixed $codePostal,
        /**
         * INSEE commune code (2-digit département + 3-digit commune)
         *
         * @var string
         */
        public readonly mixed $codeInsee,
        /**
         * Municipality name
         *
         * @var string
         */
        public readonly mixed $nomCommune,
        /**
         * INSEE code of the pre-fusion commune (for merged municipalities)
         *
         * @var string|null
         */
        public readonly mixed $codeInseeAncienneCommune,
        /**
         * Name of the pre-fusion commune (for merged municipalities)
         *
         * @var string|null
         */
        public readonly mixed $nomAncienneCommune,
        /**
         * Lambert 93 easting coordinate
         *
         * @var string|null
         */
        public readonly mixed $x,
        /**
         * Lambert 93 northing coordinate
         *
         * @var string|null
         */
        public readonly mixed $y,
        /**
         * Longitude (WGS84) as returned from source data
         *
         * @var string|null
         */
        public readonly mixed $lon,
        /**
         * Latitude (WGS84) as returned from source data
         *
         * @var string|null
         */
        public readonly mixed $lat,
        /**
         * Positional accuracy type (`entrée`, `bâtiment`, `parcelle`, `délivrance postale`, etc.)
         *
         * @var string|null
         */
        public readonly mixed $typePosition,
        /**
         * Address alias
         *
         * @var string|null
         */
        public readonly mixed $alias,
        /**
         * Lieu-dit (named place) label
         *
         * @var string|null
         */
        public readonly mixed $nomLd,
        /**
         * Postal routing label
         *
         * @var string|null
         */
        public readonly mixed $libelleAcheminement,
        /**
         * AFNOR-normalised street name
         *
         * @var string|null
         */
        public readonly mixed $nomAfnor,
        /**
         * Source of position data (`commune`, `IGN`, etc.)
         *
         * @var string|null
         */
        public readonly mixed $sourcePosition,
        /**
         * Source of street name data
         *
         * @var string|null
         */
        public readonly mixed $sourceNomVoie,
        /**
         * Whether the municipality has certified this address
         *
         * @var bool|null
         */
        public readonly mixed $certificationCommune,
        /**
         * Cadastral parcel reference(s)
         *
         * @var string|null
         */
        public readonly mixed $cadParcelles,
    ) {}

    /**
     * @param  BanAddressArray  $attributes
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
            idFantoir: self::string($attributes['id_fantoir'] ?? null),
            numero: self::int($attributes['numero'] ?? null),
            rep: self::string($attributes['rep'] ?? null),
            nomVoie: self::string($attributes['nom_voie'] ?? null),
            codePostal: self::string($attributes['code_postal'] ?? null),
            codeInsee: self::string($attributes['code_insee'] ?? null),
            nomCommune: self::string($attributes['nom_commune'] ?? null),
            codeInseeAncienneCommune: self::string($attributes['code_insee_ancienne_commune'] ?? null),
            nomAncienneCommune: self::string($attributes['nom_ancienne_commune'] ?? null),
            x: self::string($attributes['x'] ?? null),
            y: self::string($attributes['y'] ?? null),
            lon: self::string($attributes['lon'] ?? null),
            lat: self::string($attributes['lat'] ?? null),
            typePosition: self::string($attributes['type_position'] ?? null),
            alias: self::string($attributes['alias'] ?? null),
            nomLd: self::string($attributes['nom_ld'] ?? null),
            libelleAcheminement: self::string($attributes['libelle_acheminement'] ?? null),
            nomAfnor: self::string($attributes['nom_afnor'] ?? null),
            sourcePosition: self::string($attributes['source_position'] ?? null),
            sourceNomVoie: self::string($attributes['source_nom_voie'] ?? null),
            certificationCommune: $attributes['certification_commune'] ?? null,
            cadParcelles: self::string($attributes['cad_parcelles'] ?? null),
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
            'id_fantoir' => $this->idFantoir,
            'numero' => $this->numero,
            'rep' => $this->rep,
            'nom_voie' => $this->nomVoie,
            'code_postal' => $this->codePostal,
            'code_insee' => $this->codeInsee,
            'nom_commune' => $this->nomCommune,
            'code_insee_ancienne_commune' => $this->codeInseeAncienneCommune,
            'nom_ancienne_commune' => $this->nomAncienneCommune,
            'x' => $this->x,
            'y' => $this->y,
            'lon' => $this->lon,
            'lat' => $this->lat,
            'type_position' => $this->typePosition,
            'alias' => $this->alias,
            'nom_ld' => $this->nomLd,
            'libelle_acheminement' => $this->libelleAcheminement,
            'nom_afnor' => $this->nomAfnor,
            'source_position' => $this->sourcePosition,
            'source_nom_voie' => $this->sourceNomVoie,
            'certification_commune' => $this->certificationCommune,
            'cad_parcelles' => $this->cadParcelles,
        ];
    }
}

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Norway Kartverket Address
 *
 * An address from Matrikkelen, Norway's official cadastre and address register, published by Kartverket (the Norwegian Mapping Authority).
 *
 * Covers Norway (`NOR`) and Svalbard and Jan Mayen (`SJM`). Records come from the cadastre address, apartment level and road address files, so the fields available depend on which file the address came from. Any field which is not present is returned as an empty string `""`.
 *
 * @phpstan-type KartverketAddressArray array{id: string, dataset: 'kartverket', country: 'Norway'|'Svalbard and Jan Mayen', country_iso: 'NOR'|'SJM', country_iso_2: 'NO'|'SJ', line_1: string, line_2: string, language: 'no', address: string, latitude: string|float|int, longitude: string|float|int, lokal_id: string, kommunenummer: string, kommunenavn: string, adressetype: string, adressetilleggsnavn: string, adressetilleggsnavn_kilde: string, adressekode: string|int, adressenavn: string, nummer: string|int, bokstav: string, gardsnummer: int, bruksnummer: int, festenummer: string|int, seksjonsnummer: string|int, undernummer: string|int, adresse_tekst: string, adresse_tekst_uten_adressetilleggsnavn: string, bruksenhet_id: string, bruksenhetsnummer_tekst: string, offisiell_adresse_tekst: string, offisiell_adresse_tekst_uten_adressetilleggsnavn: string, epsg_kode: int, nord: string, oest: string, postnummer: string, poststed: string, grunnkretsnummer: string, grunnkretsnavn: string, soknenummer: string, soknenavn: string, organisasjonsnummer: string, tettstednummer: string, tettstednavn: string, valgkretsnummer: string|int, valgkretsnavn: string, oppdateringsdato: string, datauttaksdato: string, adresse_id: string, uuid_adresse: string, uuid_bruksenhet: string, atkomst_id: string, uuid_atkomst: string, atkomst_nord: string, atkomst_oest: string, sommeratkomst_id: string, uuid_sommeratkomst: string, sommeratkomst_nord: string, sommeratkomst_oest: string, vinteratkomst_id: string, uuid_vinteratkomst: string, vinteratkomst_nord: string, vinteratkomst_oest: string, fylke: string, landsdel: string}
 *
 * @implements ResponseContract<KartverketAddressArray>
 */
final class KartverketAddress implements ResponseContract
{
    /** @use ArrayAccessible<KartverketAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'kartverket'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Norway'|'Svalbard and Jan Mayen'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'NOR'|'SJM'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'NO'|'SJ'
         */
        public readonly mixed $countryIso2,
        /**
         * First address line. `adressetilleggsnavn` where present, otherwise the official address text without it.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line. The official address text without `adressetilleggsnavn`, where line 1 carries that name.
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'no'
         */
        public readonly mixed $language,
        /**
         * Number uniquely identifying the address within its street or farm. `nummer` and `bokstav` for a vegadresse, otherwise the cadastral `gardsnummer`/`bruksnummer`. Any `bruksenhetsnummer_tekst` is appended after a hyphen.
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
         * Local identifier assigned by the data supplier.
         *
         * @var string
         */
        public readonly mixed $lokalId,
        /**
         * Kommune (municipality) number.
         *
         * @var string
         */
        public readonly mixed $kommunenummer,
        /**
         * Kommune (municipality) name.
         *
         * @var string
         */
        public readonly mixed $kommunenavn,
        /**
         * `vegadresse` = street address, `matrikkeladresse` = land registry address
         *
         * @var string
         */
        public readonly mixed $adressetype,
        /**
         * A local place name used in a road address.
         *
         * @var string
         */
        public readonly mixed $adressetilleggsnavn,
        /**
         * Code for adressetilleggsnavn origin.
         *
         * @var string
         */
        public readonly mixed $adressetilleggsnavnKilde,
        /**
         * @var string|int
         */
        public readonly mixed $adressekode,
        /**
         * Name of street, road, path, place or area entered in the land register.
         *
         * @var string
         */
        public readonly mixed $adressenavn,
        /**
         * @var string|int
         */
        public readonly mixed $nummer,
        /**
         * A subsequent letter that may be used in addition to a number.
         *
         * @var string
         */
        public readonly mixed $bokstav,
        /**
         * The number of a farm unit in the land register, unique within each municipality.
         *
         * @var int
         */
        public readonly mixed $gardsnummer,
        /**
         * A unique identification number automatically assigned to each individual unit within a farm.
         *
         * @var int
         */
        public readonly mixed $bruksnummer,
        /**
         * @var string|int
         */
        public readonly mixed $festenummer,
        /**
         * @var string|int
         */
        public readonly mixed $seksjonsnummer,
        /**
         * @var string|int
         */
        public readonly mixed $undernummer,
        /**
         * Official address text without bruksenhetsnummer, unique within a kommune.
         *
         * @var string
         */
        public readonly mixed $adresseTekst,
        /**
         * Official address text without bruksenhetsnummer and adressetilleggsnavn, unique within a kommune.
         *
         * @var string
         */
        public readonly mixed $adresseTekstUtenAdressetilleggsnavn,
        /**
         * Local identifier for a unit within a building.
         *
         * @var string
         */
        public readonly mixed $bruksenhetId,
        /**
         * Unit number, e.g. an apartment in a multi-dwelling building.
         *
         * @var string
         */
        public readonly mixed $bruksenhetsnummerTekst,
        /**
         * Official address text with bruksenhetsnummer, unique within a kommune.
         *
         * @var string
         */
        public readonly mixed $offisiellAdresseTekst,
        /**
         * Official address text with bruksenhetsnummer and without adressetilleggsnavn, unique within a kommune.
         *
         * @var string
         */
        public readonly mixed $offisiellAdresseTekstUtenAdressetilleggsnavn,
        /**
         * EPSG code of the coordinate reference system used by `nord` and `oest`. `25833` = EUREF89 UTM zone 33.
         *
         * @var int
         */
        public readonly mixed $epsgKode,
        /**
         * Northward (northing) coordinate of address, in the coordinate reference system given by `epsg_kode`.
         *
         * @var string
         */
        public readonly mixed $nord,
        /**
         * Eastward (easting) coordinate of address, in the coordinate reference system given by `epsg_kode`.
         *
         * @var string
         */
        public readonly mixed $oest,
        /**
         * Postal code.
         *
         * @var string
         */
        public readonly mixed $postnummer,
        /**
         * Name of postal town according to Posten.
         *
         * @var string
         */
        public readonly mixed $poststed,
        /**
         * Identifier consisting of 8 digits, where the first four are the kommunenummer, the next two are the delområdenummer and the last two indicate the grunnkrets.
         *
         * @var string
         */
        public readonly mixed $grunnkretsnummer,
        /**
         * Official grunnkrets name from Statistics Norway (SSB).
         *
         * @var string
         */
        public readonly mixed $grunnkretsnavn,
        /**
         * Unique 8 digit identifier of a parish.
         *
         * @var string
         */
        public readonly mixed $soknenummer,
        /**
         * Parish name.
         *
         * @var string
         */
        public readonly mixed $soknenavn,
        /**
         * Unique identifier of organisation in the Brønnøysund Register.
         *
         * @var string
         */
        public readonly mixed $organisasjonsnummer,
        /**
         * 4 digit code for tettsted (urban settlement).
         *
         * @var string
         */
        public readonly mixed $tettstednummer,
        /**
         * Name of tettsted (urban settlement).
         *
         * @var string
         */
        public readonly mixed $tettstednavn,
        /**
         * @var string|int
         */
        public readonly mixed $valgkretsnummer,
        /**
         * Name of constituency.
         *
         * @var string
         */
        public readonly mixed $valgkretsnavn,
        /**
         * Date of last change to the object data.
         *
         * @var string
         */
        public readonly mixed $oppdateringsdato,
        /**
         * Date of extraction from database.
         *
         * @var string
         */
        public readonly mixed $datauttaksdato,
        /**
         * Address local identifier assigned by the data supplier.
         *
         * @var string
         */
        public readonly mixed $adresseId,
        /**
         * Address identifier realised as UUID managed by the cadastral system.
         *
         * @var string
         */
        public readonly mixed $uuidAdresse,
        /**
         * Unit of usage identifier realised as UUID managed by the cadastral system.
         *
         * @var string
         */
        public readonly mixed $uuidBruksenhet,
        /**
         * Local identifier for means of access to a property.
         *
         * @var string
         */
        public readonly mixed $atkomstId,
        /**
         * Identifier of the means of access to a property realised as UUID in the cadastral system.
         *
         * @var string
         */
        public readonly mixed $uuidAtkomst,
        /**
         * Northward coordinate of the means of access to a property.
         *
         * @var string
         */
        public readonly mixed $atkomstNord,
        /**
         * Eastward coordinate of the means of access to a property.
         *
         * @var string
         */
        public readonly mixed $atkomstOest,
        /**
         * Local identifier for means of access to a property in summer.
         *
         * @var string
         */
        public readonly mixed $sommeratkomstId,
        /**
         * Identifier of the means of access to a property in summer realised as UUID in the cadastral system.
         *
         * @var string
         */
        public readonly mixed $uuidSommeratkomst,
        /**
         * Northward coordinate of the means of access to a property in summer.
         *
         * @var string
         */
        public readonly mixed $sommeratkomstNord,
        /**
         * Eastward coordinate of the means of access to a property in summer.
         *
         * @var string
         */
        public readonly mixed $sommeratkomstOest,
        /**
         * Local identifier for means of access to a property in winter.
         *
         * @var string
         */
        public readonly mixed $vinteratkomstId,
        /**
         * Identifier of the means of access to a property in winter realised as UUID in the cadastral system.
         *
         * @var string
         */
        public readonly mixed $uuidVinteratkomst,
        /**
         * Northward coordinate of the means of access to a property in winter.
         *
         * @var string
         */
        public readonly mixed $vinteratkomstNord,
        /**
         * Eastward coordinate of the means of access to a property in winter.
         *
         * @var string
         */
        public readonly mixed $vinteratkomstOest,
        /**
         * Name of county. Derived from `kommunenummer`.
         *
         * @var string
         */
        public readonly mixed $fylke,
        /**
         * Name of region. Derived from `fylke`.
         *
         * @var string
         */
        public readonly mixed $landsdel,
    ) {}

    /**
     * @param  KartverketAddressArray  $attributes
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
            lokalId: self::string($attributes['lokal_id'] ?? null),
            kommunenummer: self::string($attributes['kommunenummer'] ?? null),
            kommunenavn: self::string($attributes['kommunenavn'] ?? null),
            adressetype: self::string($attributes['adressetype'] ?? null),
            adressetilleggsnavn: self::string($attributes['adressetilleggsnavn'] ?? null),
            adressetilleggsnavnKilde: self::string($attributes['adressetilleggsnavn_kilde'] ?? null),
            adressekode: $attributes['adressekode'] ?? null,
            adressenavn: self::string($attributes['adressenavn'] ?? null),
            nummer: $attributes['nummer'] ?? null,
            bokstav: self::string($attributes['bokstav'] ?? null),
            gardsnummer: self::int($attributes['gardsnummer'] ?? null),
            bruksnummer: self::int($attributes['bruksnummer'] ?? null),
            festenummer: $attributes['festenummer'] ?? null,
            seksjonsnummer: $attributes['seksjonsnummer'] ?? null,
            undernummer: $attributes['undernummer'] ?? null,
            adresseTekst: self::string($attributes['adresse_tekst'] ?? null),
            adresseTekstUtenAdressetilleggsnavn: self::string($attributes['adresse_tekst_uten_adressetilleggsnavn'] ?? null),
            bruksenhetId: self::string($attributes['bruksenhet_id'] ?? null),
            bruksenhetsnummerTekst: self::string($attributes['bruksenhetsnummer_tekst'] ?? null),
            offisiellAdresseTekst: self::string($attributes['offisiell_adresse_tekst'] ?? null),
            offisiellAdresseTekstUtenAdressetilleggsnavn: self::string($attributes['offisiell_adresse_tekst_uten_adressetilleggsnavn'] ?? null),
            epsgKode: self::int($attributes['epsg_kode'] ?? null),
            nord: self::string($attributes['nord'] ?? null),
            oest: self::string($attributes['oest'] ?? null),
            postnummer: self::string($attributes['postnummer'] ?? null),
            poststed: self::string($attributes['poststed'] ?? null),
            grunnkretsnummer: self::string($attributes['grunnkretsnummer'] ?? null),
            grunnkretsnavn: self::string($attributes['grunnkretsnavn'] ?? null),
            soknenummer: self::string($attributes['soknenummer'] ?? null),
            soknenavn: self::string($attributes['soknenavn'] ?? null),
            organisasjonsnummer: self::string($attributes['organisasjonsnummer'] ?? null),
            tettstednummer: self::string($attributes['tettstednummer'] ?? null),
            tettstednavn: self::string($attributes['tettstednavn'] ?? null),
            valgkretsnummer: $attributes['valgkretsnummer'] ?? null,
            valgkretsnavn: self::string($attributes['valgkretsnavn'] ?? null),
            oppdateringsdato: self::string($attributes['oppdateringsdato'] ?? null),
            datauttaksdato: self::string($attributes['datauttaksdato'] ?? null),
            adresseId: self::string($attributes['adresse_id'] ?? null),
            uuidAdresse: self::string($attributes['uuid_adresse'] ?? null),
            uuidBruksenhet: self::string($attributes['uuid_bruksenhet'] ?? null),
            atkomstId: self::string($attributes['atkomst_id'] ?? null),
            uuidAtkomst: self::string($attributes['uuid_atkomst'] ?? null),
            atkomstNord: self::string($attributes['atkomst_nord'] ?? null),
            atkomstOest: self::string($attributes['atkomst_oest'] ?? null),
            sommeratkomstId: self::string($attributes['sommeratkomst_id'] ?? null),
            uuidSommeratkomst: self::string($attributes['uuid_sommeratkomst'] ?? null),
            sommeratkomstNord: self::string($attributes['sommeratkomst_nord'] ?? null),
            sommeratkomstOest: self::string($attributes['sommeratkomst_oest'] ?? null),
            vinteratkomstId: self::string($attributes['vinteratkomst_id'] ?? null),
            uuidVinteratkomst: self::string($attributes['uuid_vinteratkomst'] ?? null),
            vinteratkomstNord: self::string($attributes['vinteratkomst_nord'] ?? null),
            vinteratkomstOest: self::string($attributes['vinteratkomst_oest'] ?? null),
            fylke: self::string($attributes['fylke'] ?? null),
            landsdel: self::string($attributes['landsdel'] ?? null),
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
            'lokal_id' => $this->lokalId,
            'kommunenummer' => $this->kommunenummer,
            'kommunenavn' => $this->kommunenavn,
            'adressetype' => $this->adressetype,
            'adressetilleggsnavn' => $this->adressetilleggsnavn,
            'adressetilleggsnavn_kilde' => $this->adressetilleggsnavnKilde,
            'adressekode' => $this->adressekode,
            'adressenavn' => $this->adressenavn,
            'nummer' => $this->nummer,
            'bokstav' => $this->bokstav,
            'gardsnummer' => $this->gardsnummer,
            'bruksnummer' => $this->bruksnummer,
            'festenummer' => $this->festenummer,
            'seksjonsnummer' => $this->seksjonsnummer,
            'undernummer' => $this->undernummer,
            'adresse_tekst' => $this->adresseTekst,
            'adresse_tekst_uten_adressetilleggsnavn' => $this->adresseTekstUtenAdressetilleggsnavn,
            'bruksenhet_id' => $this->bruksenhetId,
            'bruksenhetsnummer_tekst' => $this->bruksenhetsnummerTekst,
            'offisiell_adresse_tekst' => $this->offisiellAdresseTekst,
            'offisiell_adresse_tekst_uten_adressetilleggsnavn' => $this->offisiellAdresseTekstUtenAdressetilleggsnavn,
            'epsg_kode' => $this->epsgKode,
            'nord' => $this->nord,
            'oest' => $this->oest,
            'postnummer' => $this->postnummer,
            'poststed' => $this->poststed,
            'grunnkretsnummer' => $this->grunnkretsnummer,
            'grunnkretsnavn' => $this->grunnkretsnavn,
            'soknenummer' => $this->soknenummer,
            'soknenavn' => $this->soknenavn,
            'organisasjonsnummer' => $this->organisasjonsnummer,
            'tettstednummer' => $this->tettstednummer,
            'tettstednavn' => $this->tettstednavn,
            'valgkretsnummer' => $this->valgkretsnummer,
            'valgkretsnavn' => $this->valgkretsnavn,
            'oppdateringsdato' => $this->oppdateringsdato,
            'datauttaksdato' => $this->datauttaksdato,
            'adresse_id' => $this->adresseId,
            'uuid_adresse' => $this->uuidAdresse,
            'uuid_bruksenhet' => $this->uuidBruksenhet,
            'atkomst_id' => $this->atkomstId,
            'uuid_atkomst' => $this->uuidAtkomst,
            'atkomst_nord' => $this->atkomstNord,
            'atkomst_oest' => $this->atkomstOest,
            'sommeratkomst_id' => $this->sommeratkomstId,
            'uuid_sommeratkomst' => $this->uuidSommeratkomst,
            'sommeratkomst_nord' => $this->sommeratkomstNord,
            'sommeratkomst_oest' => $this->sommeratkomstOest,
            'vinteratkomst_id' => $this->vinteratkomstId,
            'uuid_vinteratkomst' => $this->uuidVinteratkomst,
            'vinteratkomst_nord' => $this->vinteratkomstNord,
            'vinteratkomst_oest' => $this->vinteratkomstOest,
            'fylke' => $this->fylke,
            'landsdel' => $this->landsdel,
        ];
    }
}

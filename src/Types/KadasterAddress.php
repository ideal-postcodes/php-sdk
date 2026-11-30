<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Netherlands Kadaster Address
 *
 * A Netherlands address as recorded in the Kadaster BAG (Basisregistratie Adressen en Gebouwen), the Dutch national register of addresses and buildings.
 *
 * Fields are grouped by the BAG object they originate from: the verblijfsobject (unprefixed) and the related `nummeraanduidingen_`, `pand_`, `openbare_ruimte_` and `woonplaats_` objects.
 *
 * @phpstan-type KadasterAddressArray array{id: string, dataset: 'kadaster', country: 'Netherlands', country_iso: 'NLD', country_iso_2: 'NL', line_1: string, language: 'nl', address: string, identificatie: string, latitude: string|float|int, longitude: string|float|int, gebruiksdoel: string, oppervlakte: int, status: string, geconstateerd: bool, documentdatum: string, documentnummer: string, voorkomenidentificatie: ''|int, begin_geldigheid: string, eind_geldigheid: string, tijdstip_registratie: string, eind_registratie: string, tijdstip_registratie_lv: string, tijdstip_eind_registratie_lv: string, nummeraanduidingen_identificatie: string, nummeraanduidingen_huisnummer: string, nummeraanduidingen_huisnummertoevoeging: string, nummeraanduidingen_huisletter: string, nummeraanduidingen_postcode: string, nummeraanduidingen_type_adresseerbaar_object: string, nummeraanduidingen_status: string, nummeraanduidingen_geconstateerd: bool, nummeraanduidingen_documentdatum: string, nummeraanduidingen_documentnummer: string, nummeraanduidingen_voorkomenidentificatie: ''|int, nummeraanduidingen_begin_geldigheid: string, nummeraanduidingen_eind_geldigheid: string, nummeraanduidingen_tijdstip_registratie: string, nummeraanduidingen_eind_registratie: string, nummeraanduidingen_tijdstip_registratie_lv: string, nummeraanduidingen_tijdstip_eind_registratie_lv: string, pand_identificatie: string, pand_oorspronkelijk_bouwjaar: ''|int, pand_status: string, pand_geconstateerd: bool, pand_documentdatum: string, pand_documentnummer: string, pand_voorkomenidentificatie: ''|int, pand_begin_geldigheid: string, pand_eind_geldigheid: string, pand_tijdstip_registratie: string, pand_eind_registratie: string, pand_tijdstip_registratie_lv: string, pand_tijdstip_eind_registratie_lv: string, openbare_ruimte_identificatie: string, openbare_ruimte_naam: string, openbare_ruimte_type: string, openbare_ruimte_status: string, openbare_ruimte_geconstateerd: bool, openbare_ruimte_documentdatum: string, openbare_ruimte_documentnummer: string, openbare_ruimte_voorkomenidentificatie: ''|int, openbare_ruimte_begin_geldigheid: string, openbare_ruimte_eind_geldigheid: string, openbare_ruimte_tijdstip_registratie: string, openbare_ruimte_eind_registratie: string, openbare_ruimte_tijdstip_registratie_lv: string, openbare_ruimte_tijdstip_eind_registratie_lv: string, openbare_ruimte_verkorte_naam: string, woonplaats_identificatie: string, woonplaats_naam: string, woonplaats_status: string, woonplaats_geconstateerd: bool, woonplaats_documentdatum: string, woonplaats_documentnummer: string, woonplaats_voorkomenidentificatie: ''|int, woonplaats_begin_geldigheid: string, woonplaats_eind_geldigheid: string, woonplaats_tijdstip_registratie: string, woonplaats_eind_registratie: string, woonplaats_tijdstip_registratie_lv: string, woonplaats_tijdstip_eind_registratie_lv: string, provincie: 'Drenthe'|'Flevoland'|'Friesland'|'Gelderland'|'Groningen'|'Limburg'|'Noord-Brabant'|'Noord-Holland'|'Overijssel'|'Utrecht'|'Zeeland'|'Zuid-Holland'|''}
 *
 * @implements ResponseContract<KadasterAddressArray>
 */
final class KadasterAddress implements ResponseContract
{
    /** @use ArrayAccessible<KadasterAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Dataset the address originates from.
         *
         * @var 'kadaster'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Netherlands'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'NLD'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'NL'
         */
        public readonly mixed $countryIso2,
        /**
         * First address line: street name followed by house number.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'nl'
         */
        public readonly mixed $language,
        /**
         * House number, uniquely identifying the address along the specified street. Combines huisnummer, huisletter and huisnummertoevoeging.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * The unique identifier of a BAG verblijfsobject.
         *
         * @var string
         */
        public readonly mixed $identificatie,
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
         * The purpose of use of the verblijfsobject. E.g. `woonfunctie` (residential), `kantoorfunctie` (office), `winkelfunctie` (retail).
         *
         * @var string
         */
        public readonly mixed $gebruiksdoel,
        /**
         * The floor area of the verblijfsobject in square metres.
         *
         * @var int
         */
        public readonly mixed $oppervlakte,
        /**
         * Verblijfsobject status. E.g. `Verblijfsobject in gebruik` (in use).
         *
         * @var string
         */
        public readonly mixed $status,
        /**
         * Indicates that a verblijfsobject has been included in the registry as a result of an observation, without there being a regular source document for this inclusion at the time of registration.
         *
         * @var bool
         */
        public readonly mixed $geconstateerd,
        /**
         * Date on which the verblijfsobject source document was created.
         *
         * @var string
         */
        public readonly mixed $documentdatum,
        /**
         * The unique identifier of the verblijfsobject source document.
         *
         * @var string
         */
        public readonly mixed $documentnummer,
        /**
         * @var ''|int
         */
        public readonly mixed $voorkomenidentificatie,
        /**
         * The time at which a version of a verblijfsobject is valid in reality in accordance with the effective date in the source document. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $beginGeldigheid,
        /**
         * The time at which a version of a verblijfsobject is no longer valid in reality. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $eindGeldigheid,
        /**
         * The time at which a version of a verblijfsobject is registered by the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $tijdstipRegistratie,
        /**
         * The time at which a version of a verblijfsobject is no longer valid according to the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $eindRegistratie,
        /**
         * The time at which a version of a verblijfsobject is registered in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $tijdstipRegistratieLv,
        /**
         * The time at which a version of a verblijfsobject is no longer valid in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $tijdstipEindRegistratieLv,
        /**
         * The unique identifier of a BAG nummeraanduidingen object.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenIdentificatie,
        /**
         * The house number assigned to a nummeraanduiding object by or on behalf of the municipal council.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenHuisnummer,
        /**
         * A further addition to a house number, or to a combination of house number and house letter, granted by or on behalf of the municipal council with regard to a nummeraanduiding object.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenHuisnummertoevoeging,
        /**
         * An addition to a house number in the form of an alphanumeric character assigned by or on behalf of the municipal council with regard to a nummeraanduiding object.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenHuisletter,
        /**
         * A code determined by PostNL associated with a specific combination of a street name and a house number. Normalised to `1234 AB`.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenPostcode,
        /**
         * The nature of the nummeraanduiding object. Currently always `Verblijfsobject`.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenTypeAdresseerbaarObject,
        /**
         * The status of the nummeraanduiding object. E.g. `Naamgeving uitgegeven` (name issued), `Naamgeving ingetrokken` (name withdrawn).
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenStatus,
        /**
         * Indicates that a nummeraanduidingen object has been included in the registry as a result of an observation, without there being a regular source document for this inclusion at the time of registration.
         *
         * @var bool
         */
        public readonly mixed $nummeraanduidingenGeconstateerd,
        /**
         * Date on which the nummeraanduidingen object source document was created. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenDocumentdatum,
        /**
         * The unique identifier of the nummeraanduidingen object source document.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenDocumentnummer,
        /**
         * @var ''|int
         */
        public readonly mixed $nummeraanduidingenVoorkomenidentificatie,
        /**
         * The time at which a version of a nummeraanduidingen object is valid in reality in accordance with the effective date in the source document. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenBeginGeldigheid,
        /**
         * The time at which a version of a nummeraanduidingen object is no longer valid in reality. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenEindGeldigheid,
        /**
         * The time at which a version of a nummeraanduidingen object is registered by the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenTijdstipRegistratie,
        /**
         * The time at which a version of a nummeraanduidingen object is no longer valid according to the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenEindRegistratie,
        /**
         * The time at which a version of a nummeraanduidingen object is registered in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenTijdstipRegistratieLv,
        /**
         * The time at which a version of a nummeraanduidingen object is no longer valid in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $nummeraanduidingenTijdstipEindRegistratieLv,
        /**
         * The unique identifier of a BAG pand object.
         *
         * @var string
         */
        public readonly mixed $pandIdentificatie,
        /**
         * @var ''|int
         */
        public readonly mixed $pandOorspronkelijkBouwjaar,
        /**
         * The status of the pand object. E.g. `Pand in gebruik` (building in use).
         *
         * @var string
         */
        public readonly mixed $pandStatus,
        /**
         * Indicates that a pand object has been included in the registry as a result of an observation, without there being a regular source document for this inclusion at the time of registration.
         *
         * @var bool
         */
        public readonly mixed $pandGeconstateerd,
        /**
         * Date on which the pand object source document was created. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $pandDocumentdatum,
        /**
         * The unique identifier of the pand object source document.
         *
         * @var string
         */
        public readonly mixed $pandDocumentnummer,
        /**
         * @var ''|int
         */
        public readonly mixed $pandVoorkomenidentificatie,
        /**
         * The time at which a version of a pand object is valid in reality in accordance with the effective date in the source document. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $pandBeginGeldigheid,
        /**
         * The time at which a version of a pand object is no longer valid in reality. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $pandEindGeldigheid,
        /**
         * The time at which a version of a pand object is registered by the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $pandTijdstipRegistratie,
        /**
         * The time at which a version of a pand object is no longer valid according to the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $pandEindRegistratie,
        /**
         * The time at which a version of a pand object is registered in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $pandTijdstipRegistratieLv,
        /**
         * The time at which a version of a pand object is no longer valid in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $pandTijdstipEindRegistratieLv,
        /**
         * The unique identifier of a BAG openbare ruimte object.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteIdentificatie,
        /**
         * The name assigned to an openbare ruimte object by or on behalf of the municipal council. Usually the street name.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteNaam,
        /**
         * The nature of the openbare ruimte object. E.g. `Weg` (road), `Water`, `Spoorbaan` (railway).
         *
         * @var string
         */
        public readonly mixed $openbareRuimteType,
        /**
         * The status of the openbare ruimte object. E.g. `Naamgeving uitgegeven` (name issued).
         *
         * @var string
         */
        public readonly mixed $openbareRuimteStatus,
        /**
         * Indicates that an openbare ruimte object has been included in the registry as a result of an observation, without there being a regular source document for this inclusion at the time of registration.
         *
         * @var bool
         */
        public readonly mixed $openbareRuimteGeconstateerd,
        /**
         * Date on which the openbare ruimte object source document was created. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteDocumentdatum,
        /**
         * The unique identifier of the openbare ruimte object source document.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteDocumentnummer,
        /**
         * @var ''|int
         */
        public readonly mixed $openbareRuimteVoorkomenidentificatie,
        /**
         * The time at which a version of an openbare ruimte object is valid in reality in accordance with the effective date in the source document. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteBeginGeldigheid,
        /**
         * The time at which a version of an openbare ruimte object is no longer valid in reality. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteEindGeldigheid,
        /**
         * The time at which a version of an openbare ruimte object is registered by the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteTijdstipRegistratie,
        /**
         * The time at which a version of an openbare ruimte object is no longer valid according to the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteEindRegistratie,
        /**
         * The time at which a version of an openbare ruimte object is registered in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteTijdstipRegistratieLv,
        /**
         * The time at which a version of an openbare ruimte object is no longer valid in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteTijdstipEindRegistratieLv,
        /**
         * An abbreviated name assigned to an openbare ruimte object if its name is longer than 24 characters.
         *
         * @var string
         */
        public readonly mixed $openbareRuimteVerkorteNaam,
        /**
         * The unique identifier of a BAG woonplaats object.
         *
         * @var string
         */
        public readonly mixed $woonplaatsIdentificatie,
        /**
         * The name assigned to a woonplaats object by or on behalf of the municipal council. The town or city name.
         *
         * @var string
         */
        public readonly mixed $woonplaatsNaam,
        /**
         * The status of the woonplaats object. E.g. `Woonplaats aangewezen` (place of residence designated).
         *
         * @var string
         */
        public readonly mixed $woonplaatsStatus,
        /**
         * Indicates that a woonplaats object has been included in the registry as a result of an observation, without there being a regular source document for this inclusion at the time of registration.
         *
         * @var bool
         */
        public readonly mixed $woonplaatsGeconstateerd,
        /**
         * Date on which the woonplaats object source document was created. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $woonplaatsDocumentdatum,
        /**
         * The unique identifier of the woonplaats object source document.
         *
         * @var string
         */
        public readonly mixed $woonplaatsDocumentnummer,
        /**
         * @var ''|int
         */
        public readonly mixed $woonplaatsVoorkomenidentificatie,
        /**
         * The time at which a version of a woonplaats object is valid in reality in accordance with the effective date in the source document. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $woonplaatsBeginGeldigheid,
        /**
         * The time at which a version of a woonplaats object is no longer valid in reality. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $woonplaatsEindGeldigheid,
        /**
         * The time at which a version of a woonplaats object is registered by the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $woonplaatsTijdstipRegistratie,
        /**
         * The time at which a version of a woonplaats object is no longer valid according to the bronhouder. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $woonplaatsEindRegistratie,
        /**
         * The time at which a version of a woonplaats object is registered in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $woonplaatsTijdstipRegistratieLv,
        /**
         * The time at which a version of a woonplaats object is no longer valid in the Landelijke Voorziening BAG. ISO 8601 timestamp.
         *
         * @var string
         */
        public readonly mixed $woonplaatsTijdstipEindRegistratieLv,
        /**
         * Province the address falls in, derived from the postcode.
         *
         * @var 'Drenthe'|'Flevoland'|'Friesland'|'Gelderland'|'Groningen'|'Limburg'|'Noord-Brabant'|'Noord-Holland'|'Overijssel'|'Utrecht'|'Zeeland'|'Zuid-Holland'|''
         */
        public readonly mixed $provincie,
    ) {}

    /**
     * @param  KadasterAddressArray  $attributes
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
            language: $attributes['language'] ?? null,
            address: self::string($attributes['address'] ?? null),
            identificatie: self::string($attributes['identificatie'] ?? null),
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            gebruiksdoel: self::string($attributes['gebruiksdoel'] ?? null),
            oppervlakte: self::int($attributes['oppervlakte'] ?? null),
            status: self::string($attributes['status'] ?? null),
            geconstateerd: $attributes['geconstateerd'] ?? null,
            documentdatum: self::string($attributes['documentdatum'] ?? null),
            documentnummer: self::string($attributes['documentnummer'] ?? null),
            voorkomenidentificatie: $attributes['voorkomenidentificatie'] ?? null,
            beginGeldigheid: self::string($attributes['begin_geldigheid'] ?? null),
            eindGeldigheid: self::string($attributes['eind_geldigheid'] ?? null),
            tijdstipRegistratie: self::string($attributes['tijdstip_registratie'] ?? null),
            eindRegistratie: self::string($attributes['eind_registratie'] ?? null),
            tijdstipRegistratieLv: self::string($attributes['tijdstip_registratie_lv'] ?? null),
            tijdstipEindRegistratieLv: self::string($attributes['tijdstip_eind_registratie_lv'] ?? null),
            nummeraanduidingenIdentificatie: self::string($attributes['nummeraanduidingen_identificatie'] ?? null),
            nummeraanduidingenHuisnummer: self::string($attributes['nummeraanduidingen_huisnummer'] ?? null),
            nummeraanduidingenHuisnummertoevoeging: self::string($attributes['nummeraanduidingen_huisnummertoevoeging'] ?? null),
            nummeraanduidingenHuisletter: self::string($attributes['nummeraanduidingen_huisletter'] ?? null),
            nummeraanduidingenPostcode: self::string($attributes['nummeraanduidingen_postcode'] ?? null),
            nummeraanduidingenTypeAdresseerbaarObject: self::string($attributes['nummeraanduidingen_type_adresseerbaar_object'] ?? null),
            nummeraanduidingenStatus: self::string($attributes['nummeraanduidingen_status'] ?? null),
            nummeraanduidingenGeconstateerd: $attributes['nummeraanduidingen_geconstateerd'] ?? null,
            nummeraanduidingenDocumentdatum: self::string($attributes['nummeraanduidingen_documentdatum'] ?? null),
            nummeraanduidingenDocumentnummer: self::string($attributes['nummeraanduidingen_documentnummer'] ?? null),
            nummeraanduidingenVoorkomenidentificatie: $attributes['nummeraanduidingen_voorkomenidentificatie'] ?? null,
            nummeraanduidingenBeginGeldigheid: self::string($attributes['nummeraanduidingen_begin_geldigheid'] ?? null),
            nummeraanduidingenEindGeldigheid: self::string($attributes['nummeraanduidingen_eind_geldigheid'] ?? null),
            nummeraanduidingenTijdstipRegistratie: self::string($attributes['nummeraanduidingen_tijdstip_registratie'] ?? null),
            nummeraanduidingenEindRegistratie: self::string($attributes['nummeraanduidingen_eind_registratie'] ?? null),
            nummeraanduidingenTijdstipRegistratieLv: self::string($attributes['nummeraanduidingen_tijdstip_registratie_lv'] ?? null),
            nummeraanduidingenTijdstipEindRegistratieLv: self::string($attributes['nummeraanduidingen_tijdstip_eind_registratie_lv'] ?? null),
            pandIdentificatie: self::string($attributes['pand_identificatie'] ?? null),
            pandOorspronkelijkBouwjaar: $attributes['pand_oorspronkelijk_bouwjaar'] ?? null,
            pandStatus: self::string($attributes['pand_status'] ?? null),
            pandGeconstateerd: $attributes['pand_geconstateerd'] ?? null,
            pandDocumentdatum: self::string($attributes['pand_documentdatum'] ?? null),
            pandDocumentnummer: self::string($attributes['pand_documentnummer'] ?? null),
            pandVoorkomenidentificatie: $attributes['pand_voorkomenidentificatie'] ?? null,
            pandBeginGeldigheid: self::string($attributes['pand_begin_geldigheid'] ?? null),
            pandEindGeldigheid: self::string($attributes['pand_eind_geldigheid'] ?? null),
            pandTijdstipRegistratie: self::string($attributes['pand_tijdstip_registratie'] ?? null),
            pandEindRegistratie: self::string($attributes['pand_eind_registratie'] ?? null),
            pandTijdstipRegistratieLv: self::string($attributes['pand_tijdstip_registratie_lv'] ?? null),
            pandTijdstipEindRegistratieLv: self::string($attributes['pand_tijdstip_eind_registratie_lv'] ?? null),
            openbareRuimteIdentificatie: self::string($attributes['openbare_ruimte_identificatie'] ?? null),
            openbareRuimteNaam: self::string($attributes['openbare_ruimte_naam'] ?? null),
            openbareRuimteType: self::string($attributes['openbare_ruimte_type'] ?? null),
            openbareRuimteStatus: self::string($attributes['openbare_ruimte_status'] ?? null),
            openbareRuimteGeconstateerd: $attributes['openbare_ruimte_geconstateerd'] ?? null,
            openbareRuimteDocumentdatum: self::string($attributes['openbare_ruimte_documentdatum'] ?? null),
            openbareRuimteDocumentnummer: self::string($attributes['openbare_ruimte_documentnummer'] ?? null),
            openbareRuimteVoorkomenidentificatie: $attributes['openbare_ruimte_voorkomenidentificatie'] ?? null,
            openbareRuimteBeginGeldigheid: self::string($attributes['openbare_ruimte_begin_geldigheid'] ?? null),
            openbareRuimteEindGeldigheid: self::string($attributes['openbare_ruimte_eind_geldigheid'] ?? null),
            openbareRuimteTijdstipRegistratie: self::string($attributes['openbare_ruimte_tijdstip_registratie'] ?? null),
            openbareRuimteEindRegistratie: self::string($attributes['openbare_ruimte_eind_registratie'] ?? null),
            openbareRuimteTijdstipRegistratieLv: self::string($attributes['openbare_ruimte_tijdstip_registratie_lv'] ?? null),
            openbareRuimteTijdstipEindRegistratieLv: self::string($attributes['openbare_ruimte_tijdstip_eind_registratie_lv'] ?? null),
            openbareRuimteVerkorteNaam: self::string($attributes['openbare_ruimte_verkorte_naam'] ?? null),
            woonplaatsIdentificatie: self::string($attributes['woonplaats_identificatie'] ?? null),
            woonplaatsNaam: self::string($attributes['woonplaats_naam'] ?? null),
            woonplaatsStatus: self::string($attributes['woonplaats_status'] ?? null),
            woonplaatsGeconstateerd: $attributes['woonplaats_geconstateerd'] ?? null,
            woonplaatsDocumentdatum: self::string($attributes['woonplaats_documentdatum'] ?? null),
            woonplaatsDocumentnummer: self::string($attributes['woonplaats_documentnummer'] ?? null),
            woonplaatsVoorkomenidentificatie: $attributes['woonplaats_voorkomenidentificatie'] ?? null,
            woonplaatsBeginGeldigheid: self::string($attributes['woonplaats_begin_geldigheid'] ?? null),
            woonplaatsEindGeldigheid: self::string($attributes['woonplaats_eind_geldigheid'] ?? null),
            woonplaatsTijdstipRegistratie: self::string($attributes['woonplaats_tijdstip_registratie'] ?? null),
            woonplaatsEindRegistratie: self::string($attributes['woonplaats_eind_registratie'] ?? null),
            woonplaatsTijdstipRegistratieLv: self::string($attributes['woonplaats_tijdstip_registratie_lv'] ?? null),
            woonplaatsTijdstipEindRegistratieLv: self::string($attributes['woonplaats_tijdstip_eind_registratie_lv'] ?? null),
            provincie: $attributes['provincie'] ?? null,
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
            'language' => $this->language,
            'address' => $this->address,
            'identificatie' => $this->identificatie,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'gebruiksdoel' => $this->gebruiksdoel,
            'oppervlakte' => $this->oppervlakte,
            'status' => $this->status,
            'geconstateerd' => $this->geconstateerd,
            'documentdatum' => $this->documentdatum,
            'documentnummer' => $this->documentnummer,
            'voorkomenidentificatie' => $this->voorkomenidentificatie,
            'begin_geldigheid' => $this->beginGeldigheid,
            'eind_geldigheid' => $this->eindGeldigheid,
            'tijdstip_registratie' => $this->tijdstipRegistratie,
            'eind_registratie' => $this->eindRegistratie,
            'tijdstip_registratie_lv' => $this->tijdstipRegistratieLv,
            'tijdstip_eind_registratie_lv' => $this->tijdstipEindRegistratieLv,
            'nummeraanduidingen_identificatie' => $this->nummeraanduidingenIdentificatie,
            'nummeraanduidingen_huisnummer' => $this->nummeraanduidingenHuisnummer,
            'nummeraanduidingen_huisnummertoevoeging' => $this->nummeraanduidingenHuisnummertoevoeging,
            'nummeraanduidingen_huisletter' => $this->nummeraanduidingenHuisletter,
            'nummeraanduidingen_postcode' => $this->nummeraanduidingenPostcode,
            'nummeraanduidingen_type_adresseerbaar_object' => $this->nummeraanduidingenTypeAdresseerbaarObject,
            'nummeraanduidingen_status' => $this->nummeraanduidingenStatus,
            'nummeraanduidingen_geconstateerd' => $this->nummeraanduidingenGeconstateerd,
            'nummeraanduidingen_documentdatum' => $this->nummeraanduidingenDocumentdatum,
            'nummeraanduidingen_documentnummer' => $this->nummeraanduidingenDocumentnummer,
            'nummeraanduidingen_voorkomenidentificatie' => $this->nummeraanduidingenVoorkomenidentificatie,
            'nummeraanduidingen_begin_geldigheid' => $this->nummeraanduidingenBeginGeldigheid,
            'nummeraanduidingen_eind_geldigheid' => $this->nummeraanduidingenEindGeldigheid,
            'nummeraanduidingen_tijdstip_registratie' => $this->nummeraanduidingenTijdstipRegistratie,
            'nummeraanduidingen_eind_registratie' => $this->nummeraanduidingenEindRegistratie,
            'nummeraanduidingen_tijdstip_registratie_lv' => $this->nummeraanduidingenTijdstipRegistratieLv,
            'nummeraanduidingen_tijdstip_eind_registratie_lv' => $this->nummeraanduidingenTijdstipEindRegistratieLv,
            'pand_identificatie' => $this->pandIdentificatie,
            'pand_oorspronkelijk_bouwjaar' => $this->pandOorspronkelijkBouwjaar,
            'pand_status' => $this->pandStatus,
            'pand_geconstateerd' => $this->pandGeconstateerd,
            'pand_documentdatum' => $this->pandDocumentdatum,
            'pand_documentnummer' => $this->pandDocumentnummer,
            'pand_voorkomenidentificatie' => $this->pandVoorkomenidentificatie,
            'pand_begin_geldigheid' => $this->pandBeginGeldigheid,
            'pand_eind_geldigheid' => $this->pandEindGeldigheid,
            'pand_tijdstip_registratie' => $this->pandTijdstipRegistratie,
            'pand_eind_registratie' => $this->pandEindRegistratie,
            'pand_tijdstip_registratie_lv' => $this->pandTijdstipRegistratieLv,
            'pand_tijdstip_eind_registratie_lv' => $this->pandTijdstipEindRegistratieLv,
            'openbare_ruimte_identificatie' => $this->openbareRuimteIdentificatie,
            'openbare_ruimte_naam' => $this->openbareRuimteNaam,
            'openbare_ruimte_type' => $this->openbareRuimteType,
            'openbare_ruimte_status' => $this->openbareRuimteStatus,
            'openbare_ruimte_geconstateerd' => $this->openbareRuimteGeconstateerd,
            'openbare_ruimte_documentdatum' => $this->openbareRuimteDocumentdatum,
            'openbare_ruimte_documentnummer' => $this->openbareRuimteDocumentnummer,
            'openbare_ruimte_voorkomenidentificatie' => $this->openbareRuimteVoorkomenidentificatie,
            'openbare_ruimte_begin_geldigheid' => $this->openbareRuimteBeginGeldigheid,
            'openbare_ruimte_eind_geldigheid' => $this->openbareRuimteEindGeldigheid,
            'openbare_ruimte_tijdstip_registratie' => $this->openbareRuimteTijdstipRegistratie,
            'openbare_ruimte_eind_registratie' => $this->openbareRuimteEindRegistratie,
            'openbare_ruimte_tijdstip_registratie_lv' => $this->openbareRuimteTijdstipRegistratieLv,
            'openbare_ruimte_tijdstip_eind_registratie_lv' => $this->openbareRuimteTijdstipEindRegistratieLv,
            'openbare_ruimte_verkorte_naam' => $this->openbareRuimteVerkorteNaam,
            'woonplaats_identificatie' => $this->woonplaatsIdentificatie,
            'woonplaats_naam' => $this->woonplaatsNaam,
            'woonplaats_status' => $this->woonplaatsStatus,
            'woonplaats_geconstateerd' => $this->woonplaatsGeconstateerd,
            'woonplaats_documentdatum' => $this->woonplaatsDocumentdatum,
            'woonplaats_documentnummer' => $this->woonplaatsDocumentnummer,
            'woonplaats_voorkomenidentificatie' => $this->woonplaatsVoorkomenidentificatie,
            'woonplaats_begin_geldigheid' => $this->woonplaatsBeginGeldigheid,
            'woonplaats_eind_geldigheid' => $this->woonplaatsEindGeldigheid,
            'woonplaats_tijdstip_registratie' => $this->woonplaatsTijdstipRegistratie,
            'woonplaats_eind_registratie' => $this->woonplaatsEindRegistratie,
            'woonplaats_tijdstip_registratie_lv' => $this->woonplaatsTijdstipRegistratieLv,
            'woonplaats_tijdstip_eind_registratie_lv' => $this->woonplaatsTijdstipEindRegistratieLv,
            'provincie' => $this->provincie,
        ];
    }
}

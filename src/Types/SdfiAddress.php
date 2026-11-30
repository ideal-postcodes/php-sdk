<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Denmark SDFI Address
 *
 * An address from Danmarks Adresseregister (DAR), the official Danish address register maintained by the municipalities and distributed by Styrelsen for Dataforsyning og Infrastruktur (SDFI).
 *
 * Covers both access addresses (`adgangsadresser`, a building entrance) and unit addresses (`adresser`, a flat or office within a building). Access addresses carry no floor, door, `kvh` or `adgangsadresse_*` values, which the API returns as empty strings.
 *
 * Field names follow the Danish source. Fields the source spells with ASCII substitutions (`aendret`, `dor`) are returned with their Danish characters (`ændret`, `dør`).
 *
 * @phpstan-type SdfiAddressArray array{id: string, dataset: 'sdfi', country: 'Denmark', country_iso: 'DNK', country_iso_2: 'DK', address: string, line_1: string, line_2: string, language: 'da', latitude: string|float|int, longitude: string|float|int, adresse_id: string, kvhx: string, kvh: string, adgangsadresse: bool, status: string, darstatus: string, oprettet: string, ændret: string, ikrafttrædelse: string, nedlagt: string, vejkode: string, vejnavn: string, adresseringsvejnavn: string, husnr: string, etage: string, dør: string, supplerendebynavn_dagi_id: string, supplerendebynavn: string, postnr: string, postnrnavn: string, stormodtagerpostnr: string, stormodtagerpostnrnavn: string, betegnelse: string, adressepunktændringsdato: string, etrs89koordinat_øst: string, etrs89koordinat_nord: string, wgs84koordinat_bredde: string|float|int, wgs84koordinat_længde: string|float|int, højde: string, nøjagtighed: string, kilde: string, tekniskstandard: string, tekstretning: string, ddkn_m100: string, ddkn_km1: string, ddkn_km10: string, kommunekode: string, kommunenavn: string, landsdelsnuts3: string, landsdelsnavn: string, regionskode: string, regionsnavn: string, afstemningsområdenummer: string, afstemningsområdenavn: string, menighedsrådsafstemningsområdenummer: string, menighedsrådsafstemningsområdenavn: string, opstillingskredskode: string, opstillingskredsnavn: string, storkredsnummer: string, storkredsnavn: string, valglandsdelsbogstav: string, valglandsdelsnavn: string, sognekode: string, sognenavn: string, politikredskode: string, politikredsnavn: string, retskredskode: string, retskredsnavn: string, jordstykke_ejerlavkode: string, jordstykke_ejerlavnavn: string, jordstykke_matrikelnr: string, jordstykke_esrejendomsnr: string, ejerlavkode: string, ejerlavnavn: string, matrikelnr: string, esrejendomsnr: string, zone: string, brofast: bool, adgangsadresseid: string, adgangspunktid: string, navngivenvej_id: string, adgangsadresse_status: string, adgangsadresse_darstatus: string, adgangsadresse_oprettet: string, adgangsadresse_ændret: string, adgangsadresse_ikrafttrædelse: string, adgangsadresse_nedlagt: string, vejpunkt_id: string, vejpunkt_ændret: string, vejpunkt_kilde: string, vejpunkt_nøjagtighed: string, vejpunkt_tekniskstandard: string, vejpunkt_x: string, vejpunkt_y: string}
 *
 * @implements ResponseContract<SdfiAddressArray>
 */
final class SdfiAddress implements ResponseContract
{
    /** @use ArrayAccessible<SdfiAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * @var 'sdfi'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Denmark'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'DNK'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'DK'
         */
        public readonly mixed $countryIso2,
        /**
         * House number uniquely identifying the address along the street. Same value as `husnr`.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * First address line: street name and house number, followed by floor and door for a unit address.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line: the supplementary city name (`supplerendebynavn`) where present.
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'da'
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
         * Unique address identifier assigned by the data supplier.
         *
         * @var string
         */
        public readonly mixed $adresseId,
        /**
         * Unique composite key for the address, containing codes for the municipality, road section, house number, floor and door.
         *
         * @var string
         */
        public readonly mixed $kvhx,
        /**
         * Composite key for the address, containing codes for the municipality, road section and house number.
         *
         * @var string
         */
        public readonly mixed $kvh,
        /**
         * Indicates whether the address is an access address.
         *
         * @var bool
         */
        public readonly mixed $adgangsadresse,
        /**
         * `1` = final address, `3` = provisional address.
         *
         * @var string
         */
        public readonly mixed $status,
        /**
         * Status of the address indicated by the status code in Danmarks Adresseregister (DAR): `2` = provisional, `3` = valid, `4` = retired, `5` = suspended.
         *
         * @var string
         */
        public readonly mixed $darstatus,
        /**
         * Date and time of address creation in Danmarks Adresseregister (DAR).
         *
         * @var string
         */
        public readonly mixed $oprettet,
        /**
         * Date and time of the last change to the address in Danmarks Adresseregister (DAR).
         *
         * @var string
         */
        public readonly mixed $ændret,
        /**
         * Date and time at which the address became valid.
         *
         * @var string
         */
        public readonly mixed $ikrafttrædelse,
        /**
         * Date and time from which the address is retired or suspended (may be in the future).
         *
         * @var string
         */
        public readonly mixed $nedlagt,
        /**
         * Four digit street identifier.
         *
         * @var string
         */
        public readonly mixed $vejkode,
        /**
         * Street name.
         *
         * @var string
         */
        public readonly mixed $vejnavn,
        /**
         * A possibly shortened version of the street name of no more than 20 characters, used where there is no space for the full street name.
         *
         * @var string
         */
        public readonly mixed $adresseringsvejnavn,
        /**
         * House number.
         *
         * @var string
         */
        public readonly mixed $husnr,
        /**
         * Floor designation.
         *
         * @var string
         */
        public readonly mixed $etage,
        /**
         * Door designation.
         *
         * @var string
         */
        public readonly mixed $dør,
        /**
         * Unique identifier in Danmarks Administrative Geografiske Inddeling (DAGI) of the supplementary town or city name.
         *
         * @var string
         */
        public readonly mixed $supplerendebynavnDagiId,
        /**
         * Supplementary city name.
         *
         * @var string
         */
        public readonly mixed $supplerendebynavn,
        /**
         * Postal code.
         *
         * @var string
         */
        public readonly mixed $postnr,
        /**
         * The city or district name associated with the postal code.
         *
         * @var string
         */
        public readonly mixed $postnrnavn,
        /**
         * Bulk recipient postal code (company postal code) which is associated with the address.
         *
         * @var string
         */
        public readonly mixed $stormodtagerpostnr,
        /**
         * The city or district name associated with the bulk recipient postal code.
         *
         * @var string
         */
        public readonly mixed $stormodtagerpostnrnavn,
        /**
         * Full text of postal address.
         *
         * @var string
         */
        public readonly mixed $betegnelse,
        /**
         * Date and time of the last change to the address point.
         *
         * @var string
         */
        public readonly mixed $adressepunktændringsdato,
        /**
         * Easting coordinate for the address in the ETRS89 system.
         *
         * @var string
         */
        public readonly mixed $etrs89koordinatøst,
        /**
         * Northing coordinate for the address in the ETRS89 system.
         *
         * @var string
         */
        public readonly mixed $etrs89koordinatNord,
        /**
         * Latitude of the address in the WGS84 system.
         *
         * @var string|float
         */
        public readonly mixed $wgs84koordinatBredde,
        /**
         * Longitude of the address in the WGS84 system.
         *
         * @var string|float
         */
        public readonly mixed $wgs84koordinatLængde,
        /**
         * Height in metres from the mean water level in the seas on Denmark's coasts to ground level at the address, calculated according to the Danish Vertical Reference 1990 (DVR90).
         *
         * @var string
         */
        public readonly mixed $højde,
        /**
         * Code indicating the accuracy of the address point. `A` = accurate to within 2 metres, `B` = accurate to within 100 metres, `U` = no address point.
         *
         * @var string
         */
        public readonly mixed $nøjagtighed,
        /**
         * Code indicating the source of the address point.
         *
         * @var string
         */
        public readonly mixed $kilde,
        /**
         * Technical classification code for the location of an address point.
         *
         * @var string
         */
        public readonly mixed $tekniskstandard,
        /**
         * Orientation for an address in gons, where a full circle is divided into 400 gons.
         *
         * @var string
         */
        public readonly mixed $tekstretning,
        /**
         * Identifier of the 100m cell in which the address is located in Det Danske Kvadratnet (DDKN).
         *
         * @var string
         */
        public readonly mixed $ddknM100,
        /**
         * Identifier of the 1km cell in which the address is located in Det Danske Kvadratnet (DDKN).
         *
         * @var string
         */
        public readonly mixed $ddknKm1,
        /**
         * Identifier of the 10km cell in which the address is located in Det Danske Kvadratnet (DDKN).
         *
         * @var string
         */
        public readonly mixed $ddknKm10,
        /**
         * Four digit identifier of the municipality in which the address is located.
         *
         * @var string
         */
        public readonly mixed $kommunekode,
        /**
         * Name of the municipality in which the address is located.
         *
         * @var string
         */
        public readonly mixed $kommunenavn,
        /**
         * NUTS 3 code of the province in which the address is located.
         *
         * @var string
         */
        public readonly mixed $landsdelsnuts3,
        /**
         * Name of the province in which the address is located.
         *
         * @var string
         */
        public readonly mixed $landsdelsnavn,
        /**
         * Four digit identifier of the region in which the address is located.
         *
         * @var string
         */
        public readonly mixed $regionskode,
        /**
         * Name of the region in which the address is located.
         *
         * @var string
         */
        public readonly mixed $regionsnavn,
        /**
         * Identifier of the polling district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $afstemningsområdenummer,
        /**
         * Unique name of the polling district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $afstemningsområdenavn,
        /**
         * Identifier of the parish council polling district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $menighedsrådsafstemningsområdenummer,
        /**
         * Name of the parish council polling district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $menighedsrådsafstemningsområdenavn,
        /**
         * Identifier of the local electoral district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $opstillingskredskode,
        /**
         * Name of the local electoral district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $opstillingskredsnavn,
        /**
         * Identifier of the regional electoral district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $storkredsnummer,
        /**
         * Name of the regional electoral district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $storkredsnavn,
        /**
         * Letter identifier of the national electoral district in which the address is located: `A`, `B` or `C`.
         *
         * @var string
         */
        public readonly mixed $valglandsdelsbogstav,
        /**
         * Name of the national electoral district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $valglandsdelsnavn,
        /**
         * Identifier of the parish in which the address is located.
         *
         * @var string
         */
        public readonly mixed $sognekode,
        /**
         * Name of the parish in which the address is located.
         *
         * @var string
         */
        public readonly mixed $sognenavn,
        /**
         * Identifier of the police district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $politikredskode,
        /**
         * Name of the police district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $politikredsnavn,
        /**
         * Four digit identifier of the judicial district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $retskredskode,
        /**
         * Name of the judicial district in which the address is located.
         *
         * @var string
         */
        public readonly mixed $retskredsnavn,
        /**
         * Identifier of a cadastral unit with a single owner.
         *
         * @var string
         */
        public readonly mixed $jordstykkeEjerlavkode,
        /**
         * Name of a cadastral unit with a single owner.
         *
         * @var string
         */
        public readonly mixed $jordstykkeEjerlavnavn,
        /**
         * Cadastre identifier for the plot of land on which the address is located, consisting of up to 7 characters.
         *
         * @var string
         */
        public readonly mixed $jordstykkeMatrikelnr,
        /**
         * Identifier for the property from the Ejendomsstamregisteret (ESR) property register, corresponding to the plot of land associated with the address, consisting of up to 7 characters.
         *
         * @var string
         */
        public readonly mixed $jordstykkeEsrejendomsnr,
        /**
         * Identifier of a cadastral unit with a single owner (deprecated).
         *
         * @var string
         */
        public readonly mixed $ejerlavkode,
        /**
         * Name of a cadastral unit with a single owner (deprecated).
         *
         * @var string
         */
        public readonly mixed $ejerlavnavn,
        /**
         * Cadastre identifier for the plot of land on which the address is located, consisting of up to 7 characters.
         *
         * @var string
         */
        public readonly mixed $matrikelnr,
        /**
         * Identifier for the property from the Ejendomsstamregisteret (ESR) property register, corresponding to the plot of land associated with the address, consisting of up to 7 characters.
         *
         * @var string
         */
        public readonly mixed $esrejendomsnr,
        /**
         * Status of the address zone: `Byzone`, `Sommerhusområde` or `Landzone`.
         *
         * @var string
         */
        public readonly mixed $zone,
        /**
         * Indicates whether the address is connected by a bridge.
         *
         * @var bool
         */
        public readonly mixed $brofast,
        /**
         * Identifier of the access address associated with the address.
         *
         * @var string
         */
        public readonly mixed $adgangsadresseid,
        /**
         * Identifier of the access point for the address.
         *
         * @var string
         */
        public readonly mixed $adgangspunktid,
        /**
         * Identifier of the named road on which the access address is located.
         *
         * @var string
         */
        public readonly mixed $navngivenvejId,
        /**
         * Status of the access address associated with the address: `1` = final address, `3` = provisional address.
         *
         * @var string
         */
        public readonly mixed $adgangsadresseStatus,
        /**
         * Status of the access address indicated by the status code in Danmarks Adresseregister (DAR): `2` = provisional, `3` = valid, `4` = retired, `5` = suspended.
         *
         * @var string
         */
        public readonly mixed $adgangsadresseDarstatus,
        /**
         * Date and time of the creation of the access address associated with the address.
         *
         * @var string
         */
        public readonly mixed $adgangsadresseOprettet,
        /**
         * Date and time of the last change to the access address associated with the address.
         *
         * @var string
         */
        public readonly mixed $adgangsadresseændret,
        /**
         * Date and time at which the access address became valid.
         *
         * @var string
         */
        public readonly mixed $adgangsadresseIkrafttrædelse,
        /**
         * Date and time from which the access address is retired or suspended (may be in the future).
         *
         * @var string
         */
        public readonly mixed $adgangsadresseNedlagt,
        /**
         * Unique identifier of the geographic point on the road network that represents the starting point of the access route leading to the access point for the address.
         *
         * @var string
         */
        public readonly mixed $vejpunktId,
        /**
         * Date and time of the last change in Danmarks Adresseregister (DAR) to the geographic point on the road network that represents the starting point of the access route leading to the access point for the address.
         *
         * @var string
         */
        public readonly mixed $vejpunktændret,
        /**
         * Source of the geographic point on the road network that represents the starting point of the access route leading to the access point for the address.
         *
         * @var string
         */
        public readonly mixed $vejpunktKilde,
        /**
         * Accuracy of the geographic point on the road network that represents the starting point of the access route leading to the access point for the address: `A` = exact, `B` = approximate.
         *
         * @var string
         */
        public readonly mixed $vejpunktNøjagtighed,
        /**
         * Technical classification code for the geographic point on the road network that represents the starting point of the access route leading to the access point for the address.
         *
         * @var string
         */
        public readonly mixed $vejpunktTekniskstandard,
        /**
         * Longitude in the WGS84 system of the geographic point on the road network that represents the starting point of the access route leading to the access point for the address.
         *
         * @var string
         */
        public readonly mixed $vejpunktX,
        /**
         * Latitude in the WGS84 system of the geographic point on the road network that represents the starting point of the access route leading to the access point for the address.
         *
         * @var string
         */
        public readonly mixed $vejpunktY,
    ) {}

    /**
     * @param  SdfiAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            country: $attributes['country'] ?? null,
            countryIso: $attributes['country_iso'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
            address: self::string($attributes['address'] ?? null),
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            language: $attributes['language'] ?? null,
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            adresseId: self::string($attributes['adresse_id'] ?? null),
            kvhx: self::string($attributes['kvhx'] ?? null),
            kvh: self::string($attributes['kvh'] ?? null),
            adgangsadresse: $attributes['adgangsadresse'] ?? null,
            status: self::string($attributes['status'] ?? null),
            darstatus: self::string($attributes['darstatus'] ?? null),
            oprettet: self::string($attributes['oprettet'] ?? null),
            ændret: self::string($attributes['ændret'] ?? null),
            ikrafttrædelse: self::string($attributes['ikrafttrædelse'] ?? null),
            nedlagt: self::string($attributes['nedlagt'] ?? null),
            vejkode: self::string($attributes['vejkode'] ?? null),
            vejnavn: self::string($attributes['vejnavn'] ?? null),
            adresseringsvejnavn: self::string($attributes['adresseringsvejnavn'] ?? null),
            husnr: self::string($attributes['husnr'] ?? null),
            etage: self::string($attributes['etage'] ?? null),
            dør: self::string($attributes['dør'] ?? null),
            supplerendebynavnDagiId: self::string($attributes['supplerendebynavn_dagi_id'] ?? null),
            supplerendebynavn: self::string($attributes['supplerendebynavn'] ?? null),
            postnr: self::string($attributes['postnr'] ?? null),
            postnrnavn: self::string($attributes['postnrnavn'] ?? null),
            stormodtagerpostnr: self::string($attributes['stormodtagerpostnr'] ?? null),
            stormodtagerpostnrnavn: self::string($attributes['stormodtagerpostnrnavn'] ?? null),
            betegnelse: self::string($attributes['betegnelse'] ?? null),
            adressepunktændringsdato: self::string($attributes['adressepunktændringsdato'] ?? null),
            etrs89koordinatøst: self::string($attributes['etrs89koordinat_øst'] ?? null),
            etrs89koordinatNord: self::string($attributes['etrs89koordinat_nord'] ?? null),
            wgs84koordinatBredde: $attributes['wgs84koordinat_bredde'] ?? null,
            wgs84koordinatLængde: $attributes['wgs84koordinat_længde'] ?? null,
            højde: self::string($attributes['højde'] ?? null),
            nøjagtighed: self::string($attributes['nøjagtighed'] ?? null),
            kilde: self::string($attributes['kilde'] ?? null),
            tekniskstandard: self::string($attributes['tekniskstandard'] ?? null),
            tekstretning: self::string($attributes['tekstretning'] ?? null),
            ddknM100: self::string($attributes['ddkn_m100'] ?? null),
            ddknKm1: self::string($attributes['ddkn_km1'] ?? null),
            ddknKm10: self::string($attributes['ddkn_km10'] ?? null),
            kommunekode: self::string($attributes['kommunekode'] ?? null),
            kommunenavn: self::string($attributes['kommunenavn'] ?? null),
            landsdelsnuts3: self::string($attributes['landsdelsnuts3'] ?? null),
            landsdelsnavn: self::string($attributes['landsdelsnavn'] ?? null),
            regionskode: self::string($attributes['regionskode'] ?? null),
            regionsnavn: self::string($attributes['regionsnavn'] ?? null),
            afstemningsområdenummer: self::string($attributes['afstemningsområdenummer'] ?? null),
            afstemningsområdenavn: self::string($attributes['afstemningsområdenavn'] ?? null),
            menighedsrådsafstemningsområdenummer: self::string($attributes['menighedsrådsafstemningsområdenummer'] ?? null),
            menighedsrådsafstemningsområdenavn: self::string($attributes['menighedsrådsafstemningsområdenavn'] ?? null),
            opstillingskredskode: self::string($attributes['opstillingskredskode'] ?? null),
            opstillingskredsnavn: self::string($attributes['opstillingskredsnavn'] ?? null),
            storkredsnummer: self::string($attributes['storkredsnummer'] ?? null),
            storkredsnavn: self::string($attributes['storkredsnavn'] ?? null),
            valglandsdelsbogstav: self::string($attributes['valglandsdelsbogstav'] ?? null),
            valglandsdelsnavn: self::string($attributes['valglandsdelsnavn'] ?? null),
            sognekode: self::string($attributes['sognekode'] ?? null),
            sognenavn: self::string($attributes['sognenavn'] ?? null),
            politikredskode: self::string($attributes['politikredskode'] ?? null),
            politikredsnavn: self::string($attributes['politikredsnavn'] ?? null),
            retskredskode: self::string($attributes['retskredskode'] ?? null),
            retskredsnavn: self::string($attributes['retskredsnavn'] ?? null),
            jordstykkeEjerlavkode: self::string($attributes['jordstykke_ejerlavkode'] ?? null),
            jordstykkeEjerlavnavn: self::string($attributes['jordstykke_ejerlavnavn'] ?? null),
            jordstykkeMatrikelnr: self::string($attributes['jordstykke_matrikelnr'] ?? null),
            jordstykkeEsrejendomsnr: self::string($attributes['jordstykke_esrejendomsnr'] ?? null),
            ejerlavkode: self::string($attributes['ejerlavkode'] ?? null),
            ejerlavnavn: self::string($attributes['ejerlavnavn'] ?? null),
            matrikelnr: self::string($attributes['matrikelnr'] ?? null),
            esrejendomsnr: self::string($attributes['esrejendomsnr'] ?? null),
            zone: self::string($attributes['zone'] ?? null),
            brofast: $attributes['brofast'] ?? null,
            adgangsadresseid: self::string($attributes['adgangsadresseid'] ?? null),
            adgangspunktid: self::string($attributes['adgangspunktid'] ?? null),
            navngivenvejId: self::string($attributes['navngivenvej_id'] ?? null),
            adgangsadresseStatus: self::string($attributes['adgangsadresse_status'] ?? null),
            adgangsadresseDarstatus: self::string($attributes['adgangsadresse_darstatus'] ?? null),
            adgangsadresseOprettet: self::string($attributes['adgangsadresse_oprettet'] ?? null),
            adgangsadresseændret: self::string($attributes['adgangsadresse_ændret'] ?? null),
            adgangsadresseIkrafttrædelse: self::string($attributes['adgangsadresse_ikrafttrædelse'] ?? null),
            adgangsadresseNedlagt: self::string($attributes['adgangsadresse_nedlagt'] ?? null),
            vejpunktId: self::string($attributes['vejpunkt_id'] ?? null),
            vejpunktændret: self::string($attributes['vejpunkt_ændret'] ?? null),
            vejpunktKilde: self::string($attributes['vejpunkt_kilde'] ?? null),
            vejpunktNøjagtighed: self::string($attributes['vejpunkt_nøjagtighed'] ?? null),
            vejpunktTekniskstandard: self::string($attributes['vejpunkt_tekniskstandard'] ?? null),
            vejpunktX: self::string($attributes['vejpunkt_x'] ?? null),
            vejpunktY: self::string($attributes['vejpunkt_y'] ?? null),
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
            'address' => $this->address,
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'language' => $this->language,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'adresse_id' => $this->adresseId,
            'kvhx' => $this->kvhx,
            'kvh' => $this->kvh,
            'adgangsadresse' => $this->adgangsadresse,
            'status' => $this->status,
            'darstatus' => $this->darstatus,
            'oprettet' => $this->oprettet,
            'ændret' => $this->ændret,
            'ikrafttrædelse' => $this->ikrafttrædelse,
            'nedlagt' => $this->nedlagt,
            'vejkode' => $this->vejkode,
            'vejnavn' => $this->vejnavn,
            'adresseringsvejnavn' => $this->adresseringsvejnavn,
            'husnr' => $this->husnr,
            'etage' => $this->etage,
            'dør' => $this->dør,
            'supplerendebynavn_dagi_id' => $this->supplerendebynavnDagiId,
            'supplerendebynavn' => $this->supplerendebynavn,
            'postnr' => $this->postnr,
            'postnrnavn' => $this->postnrnavn,
            'stormodtagerpostnr' => $this->stormodtagerpostnr,
            'stormodtagerpostnrnavn' => $this->stormodtagerpostnrnavn,
            'betegnelse' => $this->betegnelse,
            'adressepunktændringsdato' => $this->adressepunktændringsdato,
            'etrs89koordinat_øst' => $this->etrs89koordinatøst,
            'etrs89koordinat_nord' => $this->etrs89koordinatNord,
            'wgs84koordinat_bredde' => $this->wgs84koordinatBredde,
            'wgs84koordinat_længde' => $this->wgs84koordinatLængde,
            'højde' => $this->højde,
            'nøjagtighed' => $this->nøjagtighed,
            'kilde' => $this->kilde,
            'tekniskstandard' => $this->tekniskstandard,
            'tekstretning' => $this->tekstretning,
            'ddkn_m100' => $this->ddknM100,
            'ddkn_km1' => $this->ddknKm1,
            'ddkn_km10' => $this->ddknKm10,
            'kommunekode' => $this->kommunekode,
            'kommunenavn' => $this->kommunenavn,
            'landsdelsnuts3' => $this->landsdelsnuts3,
            'landsdelsnavn' => $this->landsdelsnavn,
            'regionskode' => $this->regionskode,
            'regionsnavn' => $this->regionsnavn,
            'afstemningsområdenummer' => $this->afstemningsområdenummer,
            'afstemningsområdenavn' => $this->afstemningsområdenavn,
            'menighedsrådsafstemningsområdenummer' => $this->menighedsrådsafstemningsområdenummer,
            'menighedsrådsafstemningsområdenavn' => $this->menighedsrådsafstemningsområdenavn,
            'opstillingskredskode' => $this->opstillingskredskode,
            'opstillingskredsnavn' => $this->opstillingskredsnavn,
            'storkredsnummer' => $this->storkredsnummer,
            'storkredsnavn' => $this->storkredsnavn,
            'valglandsdelsbogstav' => $this->valglandsdelsbogstav,
            'valglandsdelsnavn' => $this->valglandsdelsnavn,
            'sognekode' => $this->sognekode,
            'sognenavn' => $this->sognenavn,
            'politikredskode' => $this->politikredskode,
            'politikredsnavn' => $this->politikredsnavn,
            'retskredskode' => $this->retskredskode,
            'retskredsnavn' => $this->retskredsnavn,
            'jordstykke_ejerlavkode' => $this->jordstykkeEjerlavkode,
            'jordstykke_ejerlavnavn' => $this->jordstykkeEjerlavnavn,
            'jordstykke_matrikelnr' => $this->jordstykkeMatrikelnr,
            'jordstykke_esrejendomsnr' => $this->jordstykkeEsrejendomsnr,
            'ejerlavkode' => $this->ejerlavkode,
            'ejerlavnavn' => $this->ejerlavnavn,
            'matrikelnr' => $this->matrikelnr,
            'esrejendomsnr' => $this->esrejendomsnr,
            'zone' => $this->zone,
            'brofast' => $this->brofast,
            'adgangsadresseid' => $this->adgangsadresseid,
            'adgangspunktid' => $this->adgangspunktid,
            'navngivenvej_id' => $this->navngivenvejId,
            'adgangsadresse_status' => $this->adgangsadresseStatus,
            'adgangsadresse_darstatus' => $this->adgangsadresseDarstatus,
            'adgangsadresse_oprettet' => $this->adgangsadresseOprettet,
            'adgangsadresse_ændret' => $this->adgangsadresseændret,
            'adgangsadresse_ikrafttrædelse' => $this->adgangsadresseIkrafttrædelse,
            'adgangsadresse_nedlagt' => $this->adgangsadresseNedlagt,
            'vejpunkt_id' => $this->vejpunktId,
            'vejpunkt_ændret' => $this->vejpunktændret,
            'vejpunkt_kilde' => $this->vejpunktKilde,
            'vejpunkt_nøjagtighed' => $this->vejpunktNøjagtighed,
            'vejpunkt_tekniskstandard' => $this->vejpunktTekniskstandard,
            'vejpunkt_x' => $this->vejpunktX,
            'vejpunkt_y' => $this->vejpunktY,
        ];
    }
}

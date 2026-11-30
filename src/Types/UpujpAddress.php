<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Japan UPU Address
 *
 * A Japanese address from the Universal Postal Union's address file for Japan. Each address carries its postal code, prefecture, city, district and neighbourhood, a block or house number range and, where present, a building and an organisation name, in kanji, hiragana and Hepburn romanisation.
 *
 * - Records are number ranges, not delivery points. One record covers `str_from_num` to `str_to_num` under the `str_evenodd` scheme, so a single record can stand for many premises. `address` is the one number selected from that range for the query, and `id` carries it after a `|`.
 * - There is no sub-premise detail. The finest elements are the block or house number and a building name. There is no unit, floor or sub-building field.
 * - The dataset carries no coordinates. `latitude` and `longitude` are always the empty string.
 * - The API indexes every address once per script, so the same address comes back as separate records with separate `id`s. `script` is `Hani` (kanji), `Hira` (hiragana) or `Latn` (Hepburn romanisation), and `language` is `ja` on all three. `en` is reserved for English building name synonyms and is not expected in practice.
 *
 * Conventions:
 *
 * - `line_1` is the block or house number alone and repeats `address`. There is no `line_2` or `line_3`. Build the rest of the address from `prefecture`, `city`, `district`, `neighbourhood` and `building_name`.
 * - A kanji or hiragana address is written as `〒`, the postcode, a space, then prefecture, city, district, neighbourhood, number and building name run together with no separators: `〒070-8006 北海道旭川市神楽六条十三丁目12-2`. A romanised address is the same elements comma separated after a bare postcode: `070-8006, Hokkaido, Asahikawa-shi, Kagura 6jo 13-Chome, 12-2`.
 * - On the romanised variant the API title cases the display fields and lower cases the Latin locality suffix before joining it on, giving `Asahikawa-shi` and `Nasu-machi`. The raw source fields are as supplied, so every `*_trans` field stays upper case.
 * - No field is null. A value the source does not carry is the empty string, and every field is present on every record.
 * - `id` is `upujp_` followed by a URL-safe base64 MD5 of the address line, suffixed `|` and the number when the record covers a range and one number has been resolved (`upujp_2ry6tOmv4gOAWU2v5CVxBw|12-2`).
 * - Alongside the resolved fields the record carries the source columns under their original names: `org_*` (organisation), `str_*` (street, number range and building), `sub_*` (district and neighbourhood) and `loc_*` (locality and administrative divisions 1 to 3). Most are empty for a typical residential address.
 *
 * @phpstan-type UpujpAddressArray array{id: string, dataset: 'upujp', country: 'Japan', country_iso: 'JPN', country_iso_2: 'JP', language: 'ja'|'en', script: 'Hani'|'Hira'|'Latn', address: string, line_1: string, building_name: string, neighbourhood: string, district: string, city: string, prefecture: string, postcode: string, latitude: string|float|int, longitude: string|float|int, org_id: string, org_type_ind: string|float|int, org_sub_type_ind: string|float|int, org_loc_id: string, org_dis_id: string, org_nei_id: string, org_org_id: string, org_name: string, org_name_trans: string, org_loc_sfx: string, org_loc_sfx_trans: string, org_adr: string, org_adr_trans: string, org_po_ind: string|float|int, org_po_start: string, org_po_end: string, org_dsc: string, org_dsc_trans: string, org_pcode: string, org_pcode_fin: string, org_script: string, org_language: string, str_id: string, str_key: string, str_loc_id: string, str_dis_id: string, str_nei_id: string, str_org_id: string, str_pfx: string, str_pfx_trans: string, str_qlf_pre: string, str_qlf_pre_trans: string, str_qlf_suc: string, str_qlf_suc_trans: string, str_name: string, str_name_trans: string, str_loc_sfx: string, str_loc_sfx_trans: string, str_type: string, str_type_trans: string, str_type_abv: string, str_type_abv_trans: string, str_adr_num_key: string, str_from_num: string|float|int, str_from_unit: string, str_from_alph: string, str_to_num: string|float|int, str_to_unit: string, str_to_alph: string, str_evenodd: string|float|int, str_dsc: string, str_dsc_trans: string, str_blg_id: string, str_blg_name: string, str_blg_name_trans: string, str_blg_type: string, str_blg_type_trans: string, str_blg_dsc: string, str_blg_dsc_trans: string, str_ref_str_id: string, str_pcode: string, str_script: string, str_language: string, sub_dis_id: string, sub_dis_key: string, sub_loc_id: string, sub_loc_sfx: string, sub_loc_sfx_trans: string, sub_dis_name: string, sub_dis_name_trans: string, sub_dis_sfx: string, sub_dis_sfx_trans: string, sub_dis_dsc: string, sub_dis_dsc_trans: string, sub_dis_pcode: string, sub_dis_pcode_fin: string, sub_nei_id: string, sub_nei_key: string, sub_nei_name: string, sub_nei_name_trans: string, sub_nei_sfx: string, sub_nei_sfx_trans: string, sub_nei_zone_from: string, sub_nei_zone_to: string, sub_nei_dsc: string, sub_nei_dsc_trans: string, sub_nei_pcode: string, sub_script: string, sub_language: string, loc_id: string, loc_key: string, loc_adm1_id: string, loc_adm1_key: string, loc_adm1_name: string, loc_adm1_name_trans: string, loc_adm1_sfx: string, loc_adm1_sfx_trans: string, loc_adm1_abv: string, loc_adm1_abv_trans: string, loc_adm2_id: string, loc_adm2_key: string, loc_adm2_name: string, loc_adm2_name_trans: string, loc_adm2_sfx: string, loc_adm2_sfx_trans: string, loc_adm2_abv: string, loc_adm2_abv_trans: string, loc_adm3_id: string, loc_adm3_key: string, loc_adm3_name: string, loc_adm3_name_trans: string, loc_adm3_sfx: string, loc_adm3_sfx_trans: string, loc_adm3_abv: string, loc_adm3_abv_trans: string, loc_name: string, loc_name_trans: string, loc_sfx: string, loc_sfx_trans: string, loc_pcode: string, loc_pcode_fin: string, loc_dsc: string, loc_dsc_trans: string, loc_script: string, loc_language: string}
 *
 * @implements ResponseContract<UpujpAddressArray>
 */
final class UpujpAddress implements ResponseContract
{
    /** @use ArrayAccessible<UpujpAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Indicates the provenance of an address
         *
         * @var 'upujp'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'Japan'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'JPN'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'JP'
         */
        public readonly mixed $countryIso2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'ja'|'en'
         */
        public readonly mixed $language,
        /**
         * ISO 15924 script of the address elements.
         *
         * @var 'Hani'|'Hira'|'Latn'
         */
        public readonly mixed $script,
        /**
         * Address / House Number uniquely identifying the address along the specified street.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * The block or house number alone, identical to `address`. There is no `line_2` or `line_3`; build the rest of the address from `prefecture`, `city`, `district`, `neighbourhood` and `building_name`.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Preferred building name.
         *
         * @var string
         */
        public readonly mixed $buildingName,
        /**
         * Preferred neighbourhood name.
         *
         * @var string
         */
        public readonly mixed $neighbourhood,
        /**
         * Preferred district name.
         *
         * @var string
         */
        public readonly mixed $district,
        /**
         * Preferred city name.
         *
         * @var string
         */
        public readonly mixed $city,
        /**
         * Preferred prefecture name.
         *
         * @var string
         */
        public readonly mixed $prefecture,
        /**
         * Preferred postal code.
         *
         * @var string
         */
        public readonly mixed $postcode,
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
         * The unique identifier of an organisation.
         *
         * @var string
         */
        public readonly mixed $orgId,
        /**
         * Indicates the type of organisation.
         *
         * @var string|float
         */
        public readonly mixed $orgTypeInd,
        /**
         * Indicates the sub-type of the organisation.
         *
         * @var string|float
         */
        public readonly mixed $orgSubTypeInd,
        /**
         * Locality identifier for the organisation.
         *
         * @var string
         */
        public readonly mixed $orgLocId,
        /**
         * District identifier for the organisation.
         *
         * @var string
         */
        public readonly mixed $orgDisId,
        /**
         * Neighbourhood identifier for the organisation.
         *
         * @var string
         */
        public readonly mixed $orgNeiId,
        /**
         * Associated organisation identifier for the organisation.
         *
         * @var string
         */
        public readonly mixed $orgOrgId,
        /**
         * Name of the organisation.
         *
         * @var string
         */
        public readonly mixed $orgName,
        /**
         * Translated name of the organisation in Latin script.
         *
         * @var string
         */
        public readonly mixed $orgNameTrans,
        /**
         * Suffix of the locality for the organisation.
         *
         * @var string
         */
        public readonly mixed $orgLocSfx,
        /**
         * Translated suffix of the locality for the organisation in Latin script.
         *
         * @var string
         */
        public readonly mixed $orgLocSfxTrans,
        /**
         * Address of the organisation.
         *
         * @var string
         */
        public readonly mixed $orgAdr,
        /**
         * Translated address of the organisation in Latin script.
         *
         * @var string
         */
        public readonly mixed $orgAdrTrans,
        /**
         * Indicates whether the organisation has a post office box.
         *
         * @var string|float
         */
        public readonly mixed $orgPoInd,
        /**
         * Post office box number or start of the post office box range associated with the organisation.
         *
         * @var string
         */
        public readonly mixed $orgPoStart,
        /**
         * End of the post office box range associated with the organisation.
         *
         * @var string
         */
        public readonly mixed $orgPoEnd,
        /**
         * Additional information about the organisation.
         *
         * @var string
         */
        public readonly mixed $orgDsc,
        /**
         * Translated additional information about the organisation in Latin script.
         *
         * @var string
         */
        public readonly mixed $orgDscTrans,
        /**
         * Postal code for the organisation.
         *
         * @var string
         */
        public readonly mixed $orgPcode,
        /**
         * Final postal code for the organisation.
         *
         * @var string
         */
        public readonly mixed $orgPcodeFin,
        /**
         * Script used for the organisation name.
         *
         * @var string
         */
        public readonly mixed $orgScript,
        /**
         * Language used for the organisation name.
         *
         * @var string
         */
        public readonly mixed $orgLanguage,
        /**
         * Identifier of the street (not unique).
         *
         * @var string
         */
        public readonly mixed $strId,
        /**
         * Permanent identifier of the street.
         *
         * @var string
         */
        public readonly mixed $strKey,
        /**
         * Locality identifier for the street.
         *
         * @var string
         */
        public readonly mixed $strLocId,
        /**
         * District identifier for the street.
         *
         * @var string
         */
        public readonly mixed $strDisId,
        /**
         * Neighbourhood identifier for the street.
         *
         * @var string
         */
        public readonly mixed $strNeiId,
        /**
         * Associated organisation identifier for the street.
         *
         * @var string
         */
        public readonly mixed $strOrgId,
        /**
         * Prefix of the street name.
         *
         * @var string
         */
        public readonly mixed $strPfx,
        /**
         * Translated prefix of the street name in Latin script.
         *
         * @var string
         */
        public readonly mixed $strPfxTrans,
        /**
         * Preceding qualifier of the street name.
         *
         * @var string
         */
        public readonly mixed $strQlfPre,
        /**
         * Translated preceding qualifier of the street name in Latin script.
         *
         * @var string
         */
        public readonly mixed $strQlfPreTrans,
        /**
         * Succeeding qualifier of the street name.
         *
         * @var string
         */
        public readonly mixed $strQlfSuc,
        /**
         * Translated succeeding qualifier of the street name in Latin script.
         *
         * @var string
         */
        public readonly mixed $strQlfSucTrans,
        /**
         * Name of the street.
         *
         * @var string
         */
        public readonly mixed $strName,
        /**
         * Translated name of the street in Latin script.
         *
         * @var string
         */
        public readonly mixed $strNameTrans,
        /**
         * Suffix of the locality for the street.
         *
         * @var string
         */
        public readonly mixed $strLocSfx,
        /**
         * Translated suffix of the locality for the street in Latin script.
         *
         * @var string
         */
        public readonly mixed $strLocSfxTrans,
        /**
         * Type of the street.
         *
         * @var string
         */
        public readonly mixed $strType,
        /**
         * Translated type of the street in Latin script.
         *
         * @var string
         */
        public readonly mixed $strTypeTrans,
        /**
         * Abbreviation of the street type.
         *
         * @var string
         */
        public readonly mixed $strTypeAbv,
        /**
         * Translated abbreviation of the street type in Latin script.
         *
         * @var string
         */
        public readonly mixed $strTypeAbvTrans,
        /**
         * Permanent identifier of the address.
         *
         * @var string
         */
        public readonly mixed $strAdrNumKey,
        /**
         * Lowest address number on the street.
         *
         * @var string|float
         */
        public readonly mixed $strFromNum,
        /**
         * Lowest unit number on the street.
         *
         * @var string
         */
        public readonly mixed $strFromUnit,
        /**
         * Extension of the lowest address number on the street.
         *
         * @var string
         */
        public readonly mixed $strFromAlph,
        /**
         * Highest address number on the street.
         *
         * @var string|float
         */
        public readonly mixed $strToNum,
        /**
         * Highest unit number on the street.
         *
         * @var string
         */
        public readonly mixed $strToUnit,
        /**
         * Extension of the highest address number on the street.
         *
         * @var string
         */
        public readonly mixed $strToAlph,
        /**
         * Indicates whether the address range for this street contains even numbers, odd numbers, or both.
         *
         * @var string|float
         */
        public readonly mixed $strEvenodd,
        /**
         * Additional information about the street.
         *
         * @var string
         */
        public readonly mixed $strDsc,
        /**
         * Translated additional information about the street in Latin script.
         *
         * @var string
         */
        public readonly mixed $strDscTrans,
        /**
         * Identifier of the building for the street.
         *
         * @var string
         */
        public readonly mixed $strBlgId,
        /**
         * Name of the building for the street.
         *
         * @var string
         */
        public readonly mixed $strBlgName,
        /**
         * Translated name of the building for the street in Latin script.
         *
         * @var string
         */
        public readonly mixed $strBlgNameTrans,
        /**
         * Type of the building for the street.
         *
         * @var string
         */
        public readonly mixed $strBlgType,
        /**
         * Translated type of the building for the street in Latin script.
         *
         * @var string
         */
        public readonly mixed $strBlgTypeTrans,
        /**
         * Additional information about the building for the street.
         *
         * @var string
         */
        public readonly mixed $strBlgDsc,
        /**
         * Translated additional information about the building for the street in Latin script.
         *
         * @var string
         */
        public readonly mixed $strBlgDscTrans,
        /**
         * Identifier of the associated street.
         *
         * @var string
         */
        public readonly mixed $strRefStrId,
        /**
         * Postal code for the street.
         *
         * @var string
         */
        public readonly mixed $strPcode,
        /**
         * Script used for the street name.
         *
         * @var string
         */
        public readonly mixed $strScript,
        /**
         * Language used for the street name.
         *
         * @var string
         */
        public readonly mixed $strLanguage,
        /**
         * Unique identifier of the district.
         *
         * @var string
         */
        public readonly mixed $subDisId,
        /**
         * Permanent identifier of the district.
         *
         * @var string
         */
        public readonly mixed $subDisKey,
        /**
         * Locality identifier for the subdivision.
         *
         * @var string
         */
        public readonly mixed $subLocId,
        /**
         * Suffix of the locality for the subdivision.
         *
         * @var string
         */
        public readonly mixed $subLocSfx,
        /**
         * Translated suffix of the locality for the subdivision in Latin script.
         *
         * @var string
         */
        public readonly mixed $subLocSfxTrans,
        /**
         * Name of the district.
         *
         * @var string
         */
        public readonly mixed $subDisName,
        /**
         * Translated name of the district in Latin script.
         *
         * @var string
         */
        public readonly mixed $subDisNameTrans,
        /**
         * Suffix of the district.
         *
         * @var string
         */
        public readonly mixed $subDisSfx,
        /**
         * Translated suffix of the district in Latin script.
         *
         * @var string
         */
        public readonly mixed $subDisSfxTrans,
        /**
         * Additional information about the district.
         *
         * @var string
         */
        public readonly mixed $subDisDsc,
        /**
         * Translated additional information about the district in Latin script.
         *
         * @var string
         */
        public readonly mixed $subDisDscTrans,
        /**
         * Postal code for the district.
         *
         * @var string
         */
        public readonly mixed $subDisPcode,
        /**
         * Final postal code for the district.
         *
         * @var string
         */
        public readonly mixed $subDisPcodeFin,
        /**
         * Identifier of the neighbourhood.
         *
         * @var string
         */
        public readonly mixed $subNeiId,
        /**
         * Permanent identifier of the neighbourhood.
         *
         * @var string
         */
        public readonly mixed $subNeiKey,
        /**
         * Name of the neighbourhood.
         *
         * @var string
         */
        public readonly mixed $subNeiName,
        /**
         * Translated name of the neighbourhood in Latin script.
         *
         * @var string
         */
        public readonly mixed $subNeiNameTrans,
        /**
         * Suffix of the neighbourhood.
         *
         * @var string
         */
        public readonly mixed $subNeiSfx,
        /**
         * Translated suffix of the neighbourhood in Latin script.
         *
         * @var string
         */
        public readonly mixed $subNeiSfxTrans,
        /**
         * Start of the range of zone numbers to which the neighbourhood postal code corresponds.
         *
         * @var string
         */
        public readonly mixed $subNeiZoneFrom,
        /**
         * End of the range of zone numbers to which the neighbourhood postal code corresponds.
         *
         * @var string
         */
        public readonly mixed $subNeiZoneTo,
        /**
         * Additional information about the neighbourhood.
         *
         * @var string
         */
        public readonly mixed $subNeiDsc,
        /**
         * Translated additional information about the neighbourhood in Latin script.
         *
         * @var string
         */
        public readonly mixed $subNeiDscTrans,
        /**
         * Postal code for the neighbourhood.
         *
         * @var string
         */
        public readonly mixed $subNeiPcode,
        /**
         * Script used for the subdivision names.
         *
         * @var string
         */
        public readonly mixed $subScript,
        /**
         * Language used for the subdivision names.
         *
         * @var string
         */
        public readonly mixed $subLanguage,
        /**
         * Unique identifier of the locality.
         *
         * @var string
         */
        public readonly mixed $locId,
        /**
         * Permanent identifier of the locality.
         *
         * @var string
         */
        public readonly mixed $locKey,
        /**
         * Identifier of administrative division 1.
         *
         * @var string
         */
        public readonly mixed $locAdm1Id,
        /**
         * Permanent identifier of administrative division 1.
         *
         * @var string
         */
        public readonly mixed $locAdm1Key,
        /**
         * Name of administrative division 1.
         *
         * @var string
         */
        public readonly mixed $locAdm1Name,
        /**
         * Translated name of administrative division 1 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm1NameTrans,
        /**
         * Suffix of administrative division 1.
         *
         * @var string
         */
        public readonly mixed $locAdm1Sfx,
        /**
         * Translated suffix of administrative division 1 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm1SfxTrans,
        /**
         * Abbreviation of administrative division 1.
         *
         * @var string
         */
        public readonly mixed $locAdm1Abv,
        /**
         * Translated abbreviation of administrative division 1 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm1AbvTrans,
        /**
         * Identifier of administrative division 2.
         *
         * @var string
         */
        public readonly mixed $locAdm2Id,
        /**
         * Permanent identifier of administrative division 2.
         *
         * @var string
         */
        public readonly mixed $locAdm2Key,
        /**
         * Name of administrative division 2.
         *
         * @var string
         */
        public readonly mixed $locAdm2Name,
        /**
         * Translated name of administrative division 2 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm2NameTrans,
        /**
         * Suffix of administrative division 2.
         *
         * @var string
         */
        public readonly mixed $locAdm2Sfx,
        /**
         * Translated suffix of administrative division 2 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm2SfxTrans,
        /**
         * Abbreviation of administrative division 2.
         *
         * @var string
         */
        public readonly mixed $locAdm2Abv,
        /**
         * Translated abbreviation of administrative division 2 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm2AbvTrans,
        /**
         * Identifier of administrative division 3.
         *
         * @var string
         */
        public readonly mixed $locAdm3Id,
        /**
         * Permanent identifier of administrative division 3.
         *
         * @var string
         */
        public readonly mixed $locAdm3Key,
        /**
         * Name of administrative division 3.
         *
         * @var string
         */
        public readonly mixed $locAdm3Name,
        /**
         * Translated name of administrative division 3 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm3NameTrans,
        /**
         * Suffix of administrative division 3.
         *
         * @var string
         */
        public readonly mixed $locAdm3Sfx,
        /**
         * Translated suffix of administrative division 3 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm3SfxTrans,
        /**
         * Abbreviation of administrative division 3.
         *
         * @var string
         */
        public readonly mixed $locAdm3Abv,
        /**
         * Translated abbreviation of administrative division 3 in Latin script.
         *
         * @var string
         */
        public readonly mixed $locAdm3AbvTrans,
        /**
         * Name of the locality.
         *
         * @var string
         */
        public readonly mixed $locName,
        /**
         * Translated name of the locality in Latin script.
         *
         * @var string
         */
        public readonly mixed $locNameTrans,
        /**
         * Suffix of the locality.
         *
         * @var string
         */
        public readonly mixed $locSfx,
        /**
         * Translated suffix of the locality in Latin script.
         *
         * @var string
         */
        public readonly mixed $locSfxTrans,
        /**
         * Postal code of the locality.
         *
         * @var string
         */
        public readonly mixed $locPcode,
        /**
         * Final postal code of the locality.
         *
         * @var string
         */
        public readonly mixed $locPcodeFin,
        /**
         * Additional information about the locality.
         *
         * @var string
         */
        public readonly mixed $locDsc,
        /**
         * Translated additional information about the locality in Latin script.
         *
         * @var string
         */
        public readonly mixed $locDscTrans,
        /**
         * Script used for the locality names.
         *
         * @var string
         */
        public readonly mixed $locScript,
        /**
         * Language used for the locality names.
         *
         * @var string
         */
        public readonly mixed $locLanguage,
    ) {}

    /**
     * @param  UpujpAddressArray  $attributes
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
            script: $attributes['script'] ?? null,
            address: self::string($attributes['address'] ?? null),
            line1: self::string($attributes['line_1'] ?? null),
            buildingName: self::string($attributes['building_name'] ?? null),
            neighbourhood: self::string($attributes['neighbourhood'] ?? null),
            district: self::string($attributes['district'] ?? null),
            city: self::string($attributes['city'] ?? null),
            prefecture: self::string($attributes['prefecture'] ?? null),
            postcode: self::string($attributes['postcode'] ?? null),
            latitude: $attributes['latitude'] ?? null,
            longitude: $attributes['longitude'] ?? null,
            orgId: self::string($attributes['org_id'] ?? null),
            orgTypeInd: $attributes['org_type_ind'] ?? null,
            orgSubTypeInd: $attributes['org_sub_type_ind'] ?? null,
            orgLocId: self::string($attributes['org_loc_id'] ?? null),
            orgDisId: self::string($attributes['org_dis_id'] ?? null),
            orgNeiId: self::string($attributes['org_nei_id'] ?? null),
            orgOrgId: self::string($attributes['org_org_id'] ?? null),
            orgName: self::string($attributes['org_name'] ?? null),
            orgNameTrans: self::string($attributes['org_name_trans'] ?? null),
            orgLocSfx: self::string($attributes['org_loc_sfx'] ?? null),
            orgLocSfxTrans: self::string($attributes['org_loc_sfx_trans'] ?? null),
            orgAdr: self::string($attributes['org_adr'] ?? null),
            orgAdrTrans: self::string($attributes['org_adr_trans'] ?? null),
            orgPoInd: $attributes['org_po_ind'] ?? null,
            orgPoStart: self::string($attributes['org_po_start'] ?? null),
            orgPoEnd: self::string($attributes['org_po_end'] ?? null),
            orgDsc: self::string($attributes['org_dsc'] ?? null),
            orgDscTrans: self::string($attributes['org_dsc_trans'] ?? null),
            orgPcode: self::string($attributes['org_pcode'] ?? null),
            orgPcodeFin: self::string($attributes['org_pcode_fin'] ?? null),
            orgScript: self::string($attributes['org_script'] ?? null),
            orgLanguage: self::string($attributes['org_language'] ?? null),
            strId: self::string($attributes['str_id'] ?? null),
            strKey: self::string($attributes['str_key'] ?? null),
            strLocId: self::string($attributes['str_loc_id'] ?? null),
            strDisId: self::string($attributes['str_dis_id'] ?? null),
            strNeiId: self::string($attributes['str_nei_id'] ?? null),
            strOrgId: self::string($attributes['str_org_id'] ?? null),
            strPfx: self::string($attributes['str_pfx'] ?? null),
            strPfxTrans: self::string($attributes['str_pfx_trans'] ?? null),
            strQlfPre: self::string($attributes['str_qlf_pre'] ?? null),
            strQlfPreTrans: self::string($attributes['str_qlf_pre_trans'] ?? null),
            strQlfSuc: self::string($attributes['str_qlf_suc'] ?? null),
            strQlfSucTrans: self::string($attributes['str_qlf_suc_trans'] ?? null),
            strName: self::string($attributes['str_name'] ?? null),
            strNameTrans: self::string($attributes['str_name_trans'] ?? null),
            strLocSfx: self::string($attributes['str_loc_sfx'] ?? null),
            strLocSfxTrans: self::string($attributes['str_loc_sfx_trans'] ?? null),
            strType: self::string($attributes['str_type'] ?? null),
            strTypeTrans: self::string($attributes['str_type_trans'] ?? null),
            strTypeAbv: self::string($attributes['str_type_abv'] ?? null),
            strTypeAbvTrans: self::string($attributes['str_type_abv_trans'] ?? null),
            strAdrNumKey: self::string($attributes['str_adr_num_key'] ?? null),
            strFromNum: $attributes['str_from_num'] ?? null,
            strFromUnit: self::string($attributes['str_from_unit'] ?? null),
            strFromAlph: self::string($attributes['str_from_alph'] ?? null),
            strToNum: $attributes['str_to_num'] ?? null,
            strToUnit: self::string($attributes['str_to_unit'] ?? null),
            strToAlph: self::string($attributes['str_to_alph'] ?? null),
            strEvenodd: $attributes['str_evenodd'] ?? null,
            strDsc: self::string($attributes['str_dsc'] ?? null),
            strDscTrans: self::string($attributes['str_dsc_trans'] ?? null),
            strBlgId: self::string($attributes['str_blg_id'] ?? null),
            strBlgName: self::string($attributes['str_blg_name'] ?? null),
            strBlgNameTrans: self::string($attributes['str_blg_name_trans'] ?? null),
            strBlgType: self::string($attributes['str_blg_type'] ?? null),
            strBlgTypeTrans: self::string($attributes['str_blg_type_trans'] ?? null),
            strBlgDsc: self::string($attributes['str_blg_dsc'] ?? null),
            strBlgDscTrans: self::string($attributes['str_blg_dsc_trans'] ?? null),
            strRefStrId: self::string($attributes['str_ref_str_id'] ?? null),
            strPcode: self::string($attributes['str_pcode'] ?? null),
            strScript: self::string($attributes['str_script'] ?? null),
            strLanguage: self::string($attributes['str_language'] ?? null),
            subDisId: self::string($attributes['sub_dis_id'] ?? null),
            subDisKey: self::string($attributes['sub_dis_key'] ?? null),
            subLocId: self::string($attributes['sub_loc_id'] ?? null),
            subLocSfx: self::string($attributes['sub_loc_sfx'] ?? null),
            subLocSfxTrans: self::string($attributes['sub_loc_sfx_trans'] ?? null),
            subDisName: self::string($attributes['sub_dis_name'] ?? null),
            subDisNameTrans: self::string($attributes['sub_dis_name_trans'] ?? null),
            subDisSfx: self::string($attributes['sub_dis_sfx'] ?? null),
            subDisSfxTrans: self::string($attributes['sub_dis_sfx_trans'] ?? null),
            subDisDsc: self::string($attributes['sub_dis_dsc'] ?? null),
            subDisDscTrans: self::string($attributes['sub_dis_dsc_trans'] ?? null),
            subDisPcode: self::string($attributes['sub_dis_pcode'] ?? null),
            subDisPcodeFin: self::string($attributes['sub_dis_pcode_fin'] ?? null),
            subNeiId: self::string($attributes['sub_nei_id'] ?? null),
            subNeiKey: self::string($attributes['sub_nei_key'] ?? null),
            subNeiName: self::string($attributes['sub_nei_name'] ?? null),
            subNeiNameTrans: self::string($attributes['sub_nei_name_trans'] ?? null),
            subNeiSfx: self::string($attributes['sub_nei_sfx'] ?? null),
            subNeiSfxTrans: self::string($attributes['sub_nei_sfx_trans'] ?? null),
            subNeiZoneFrom: self::string($attributes['sub_nei_zone_from'] ?? null),
            subNeiZoneTo: self::string($attributes['sub_nei_zone_to'] ?? null),
            subNeiDsc: self::string($attributes['sub_nei_dsc'] ?? null),
            subNeiDscTrans: self::string($attributes['sub_nei_dsc_trans'] ?? null),
            subNeiPcode: self::string($attributes['sub_nei_pcode'] ?? null),
            subScript: self::string($attributes['sub_script'] ?? null),
            subLanguage: self::string($attributes['sub_language'] ?? null),
            locId: self::string($attributes['loc_id'] ?? null),
            locKey: self::string($attributes['loc_key'] ?? null),
            locAdm1Id: self::string($attributes['loc_adm1_id'] ?? null),
            locAdm1Key: self::string($attributes['loc_adm1_key'] ?? null),
            locAdm1Name: self::string($attributes['loc_adm1_name'] ?? null),
            locAdm1NameTrans: self::string($attributes['loc_adm1_name_trans'] ?? null),
            locAdm1Sfx: self::string($attributes['loc_adm1_sfx'] ?? null),
            locAdm1SfxTrans: self::string($attributes['loc_adm1_sfx_trans'] ?? null),
            locAdm1Abv: self::string($attributes['loc_adm1_abv'] ?? null),
            locAdm1AbvTrans: self::string($attributes['loc_adm1_abv_trans'] ?? null),
            locAdm2Id: self::string($attributes['loc_adm2_id'] ?? null),
            locAdm2Key: self::string($attributes['loc_adm2_key'] ?? null),
            locAdm2Name: self::string($attributes['loc_adm2_name'] ?? null),
            locAdm2NameTrans: self::string($attributes['loc_adm2_name_trans'] ?? null),
            locAdm2Sfx: self::string($attributes['loc_adm2_sfx'] ?? null),
            locAdm2SfxTrans: self::string($attributes['loc_adm2_sfx_trans'] ?? null),
            locAdm2Abv: self::string($attributes['loc_adm2_abv'] ?? null),
            locAdm2AbvTrans: self::string($attributes['loc_adm2_abv_trans'] ?? null),
            locAdm3Id: self::string($attributes['loc_adm3_id'] ?? null),
            locAdm3Key: self::string($attributes['loc_adm3_key'] ?? null),
            locAdm3Name: self::string($attributes['loc_adm3_name'] ?? null),
            locAdm3NameTrans: self::string($attributes['loc_adm3_name_trans'] ?? null),
            locAdm3Sfx: self::string($attributes['loc_adm3_sfx'] ?? null),
            locAdm3SfxTrans: self::string($attributes['loc_adm3_sfx_trans'] ?? null),
            locAdm3Abv: self::string($attributes['loc_adm3_abv'] ?? null),
            locAdm3AbvTrans: self::string($attributes['loc_adm3_abv_trans'] ?? null),
            locName: self::string($attributes['loc_name'] ?? null),
            locNameTrans: self::string($attributes['loc_name_trans'] ?? null),
            locSfx: self::string($attributes['loc_sfx'] ?? null),
            locSfxTrans: self::string($attributes['loc_sfx_trans'] ?? null),
            locPcode: self::string($attributes['loc_pcode'] ?? null),
            locPcodeFin: self::string($attributes['loc_pcode_fin'] ?? null),
            locDsc: self::string($attributes['loc_dsc'] ?? null),
            locDscTrans: self::string($attributes['loc_dsc_trans'] ?? null),
            locScript: self::string($attributes['loc_script'] ?? null),
            locLanguage: self::string($attributes['loc_language'] ?? null),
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
            'script' => $this->script,
            'address' => $this->address,
            'line_1' => $this->line1,
            'building_name' => $this->buildingName,
            'neighbourhood' => $this->neighbourhood,
            'district' => $this->district,
            'city' => $this->city,
            'prefecture' => $this->prefecture,
            'postcode' => $this->postcode,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'org_id' => $this->orgId,
            'org_type_ind' => $this->orgTypeInd,
            'org_sub_type_ind' => $this->orgSubTypeInd,
            'org_loc_id' => $this->orgLocId,
            'org_dis_id' => $this->orgDisId,
            'org_nei_id' => $this->orgNeiId,
            'org_org_id' => $this->orgOrgId,
            'org_name' => $this->orgName,
            'org_name_trans' => $this->orgNameTrans,
            'org_loc_sfx' => $this->orgLocSfx,
            'org_loc_sfx_trans' => $this->orgLocSfxTrans,
            'org_adr' => $this->orgAdr,
            'org_adr_trans' => $this->orgAdrTrans,
            'org_po_ind' => $this->orgPoInd,
            'org_po_start' => $this->orgPoStart,
            'org_po_end' => $this->orgPoEnd,
            'org_dsc' => $this->orgDsc,
            'org_dsc_trans' => $this->orgDscTrans,
            'org_pcode' => $this->orgPcode,
            'org_pcode_fin' => $this->orgPcodeFin,
            'org_script' => $this->orgScript,
            'org_language' => $this->orgLanguage,
            'str_id' => $this->strId,
            'str_key' => $this->strKey,
            'str_loc_id' => $this->strLocId,
            'str_dis_id' => $this->strDisId,
            'str_nei_id' => $this->strNeiId,
            'str_org_id' => $this->strOrgId,
            'str_pfx' => $this->strPfx,
            'str_pfx_trans' => $this->strPfxTrans,
            'str_qlf_pre' => $this->strQlfPre,
            'str_qlf_pre_trans' => $this->strQlfPreTrans,
            'str_qlf_suc' => $this->strQlfSuc,
            'str_qlf_suc_trans' => $this->strQlfSucTrans,
            'str_name' => $this->strName,
            'str_name_trans' => $this->strNameTrans,
            'str_loc_sfx' => $this->strLocSfx,
            'str_loc_sfx_trans' => $this->strLocSfxTrans,
            'str_type' => $this->strType,
            'str_type_trans' => $this->strTypeTrans,
            'str_type_abv' => $this->strTypeAbv,
            'str_type_abv_trans' => $this->strTypeAbvTrans,
            'str_adr_num_key' => $this->strAdrNumKey,
            'str_from_num' => $this->strFromNum,
            'str_from_unit' => $this->strFromUnit,
            'str_from_alph' => $this->strFromAlph,
            'str_to_num' => $this->strToNum,
            'str_to_unit' => $this->strToUnit,
            'str_to_alph' => $this->strToAlph,
            'str_evenodd' => $this->strEvenodd,
            'str_dsc' => $this->strDsc,
            'str_dsc_trans' => $this->strDscTrans,
            'str_blg_id' => $this->strBlgId,
            'str_blg_name' => $this->strBlgName,
            'str_blg_name_trans' => $this->strBlgNameTrans,
            'str_blg_type' => $this->strBlgType,
            'str_blg_type_trans' => $this->strBlgTypeTrans,
            'str_blg_dsc' => $this->strBlgDsc,
            'str_blg_dsc_trans' => $this->strBlgDscTrans,
            'str_ref_str_id' => $this->strRefStrId,
            'str_pcode' => $this->strPcode,
            'str_script' => $this->strScript,
            'str_language' => $this->strLanguage,
            'sub_dis_id' => $this->subDisId,
            'sub_dis_key' => $this->subDisKey,
            'sub_loc_id' => $this->subLocId,
            'sub_loc_sfx' => $this->subLocSfx,
            'sub_loc_sfx_trans' => $this->subLocSfxTrans,
            'sub_dis_name' => $this->subDisName,
            'sub_dis_name_trans' => $this->subDisNameTrans,
            'sub_dis_sfx' => $this->subDisSfx,
            'sub_dis_sfx_trans' => $this->subDisSfxTrans,
            'sub_dis_dsc' => $this->subDisDsc,
            'sub_dis_dsc_trans' => $this->subDisDscTrans,
            'sub_dis_pcode' => $this->subDisPcode,
            'sub_dis_pcode_fin' => $this->subDisPcodeFin,
            'sub_nei_id' => $this->subNeiId,
            'sub_nei_key' => $this->subNeiKey,
            'sub_nei_name' => $this->subNeiName,
            'sub_nei_name_trans' => $this->subNeiNameTrans,
            'sub_nei_sfx' => $this->subNeiSfx,
            'sub_nei_sfx_trans' => $this->subNeiSfxTrans,
            'sub_nei_zone_from' => $this->subNeiZoneFrom,
            'sub_nei_zone_to' => $this->subNeiZoneTo,
            'sub_nei_dsc' => $this->subNeiDsc,
            'sub_nei_dsc_trans' => $this->subNeiDscTrans,
            'sub_nei_pcode' => $this->subNeiPcode,
            'sub_script' => $this->subScript,
            'sub_language' => $this->subLanguage,
            'loc_id' => $this->locId,
            'loc_key' => $this->locKey,
            'loc_adm1_id' => $this->locAdm1Id,
            'loc_adm1_key' => $this->locAdm1Key,
            'loc_adm1_name' => $this->locAdm1Name,
            'loc_adm1_name_trans' => $this->locAdm1NameTrans,
            'loc_adm1_sfx' => $this->locAdm1Sfx,
            'loc_adm1_sfx_trans' => $this->locAdm1SfxTrans,
            'loc_adm1_abv' => $this->locAdm1Abv,
            'loc_adm1_abv_trans' => $this->locAdm1AbvTrans,
            'loc_adm2_id' => $this->locAdm2Id,
            'loc_adm2_key' => $this->locAdm2Key,
            'loc_adm2_name' => $this->locAdm2Name,
            'loc_adm2_name_trans' => $this->locAdm2NameTrans,
            'loc_adm2_sfx' => $this->locAdm2Sfx,
            'loc_adm2_sfx_trans' => $this->locAdm2SfxTrans,
            'loc_adm2_abv' => $this->locAdm2Abv,
            'loc_adm2_abv_trans' => $this->locAdm2AbvTrans,
            'loc_adm3_id' => $this->locAdm3Id,
            'loc_adm3_key' => $this->locAdm3Key,
            'loc_adm3_name' => $this->locAdm3Name,
            'loc_adm3_name_trans' => $this->locAdm3NameTrans,
            'loc_adm3_sfx' => $this->locAdm3Sfx,
            'loc_adm3_sfx_trans' => $this->locAdm3SfxTrans,
            'loc_adm3_abv' => $this->locAdm3Abv,
            'loc_adm3_abv_trans' => $this->locAdm3AbvTrans,
            'loc_name' => $this->locName,
            'loc_name_trans' => $this->locNameTrans,
            'loc_sfx' => $this->locSfx,
            'loc_sfx_trans' => $this->locSfxTrans,
            'loc_pcode' => $this->locPcode,
            'loc_pcode_fin' => $this->locPcodeFin,
            'loc_dsc' => $this->locDsc,
            'loc_dsc_trans' => $this->locDscTrans,
            'loc_script' => $this->locScript,
            'loc_language' => $this->locLanguage,
        ];
    }
}

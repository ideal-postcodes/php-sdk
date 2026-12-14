<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Address
 *
 * The standard Ideal Postcodes address, which maps both UK and International addresses.
 *
 * Its fields follow the layout UK address databases typically use, and much of it reflects Royal Mail's Postcode Address File, the UK's primary address database.
 *
 * The API converts non-UK addresses into the same UK layout so international addresses will also seamlessly insert into a standard address database. Fidelity to the local details is retained with the `native` address field.
 *
 * Pay attention to the address lines (`line_1`, `line_2` and `line_3`), post town, postcode, county and country. Together they are all you need to identify an address uniquely, in the UK or as an international address.
 *
 * For international addresses, cities map to `post_town` and states map to `county`.
 *
 * Every address carries a `native` object: the raw record from its source dataset, exactly as the dataset supplies it, with local detail the standard fields cannot hold. E.g.
 *
 * - ECAD records say whether an address sits in a Gaeltacht (Irish-speaking) district and whether the building is residential or commercial
 * - USPS records carry the carrier route and congressional district
 * - Kadaster records carry the floor area, year of completion and use (residential, office, retail)
 *
 * The postcode and address list endpoints return the older `AddressListItem` shape instead, where `native` is absent for the Royal Mail PAF family.
 *
 * @phpstan-import-type AbAddressArray from AbAddress
 * @phpstan-import-type AbpAddressArray from AbpAddress
 * @phpstan-import-type BanAddressArray from BanAddress
 * @phpstan-import-type BevAddressArray from BevAddress
 * @phpstan-import-type CannarAddressArray from CannarAddress
 * @phpstan-import-type EcadAddressArray from EcadAddress
 * @phpstan-import-type EcafAddressArray from EcafAddress
 * @phpstan-import-type FodbosaAddressArray from FodbosaAddress
 * @phpstan-import-type GnafAddressArray from GnafAddress
 * @phpstan-import-type HereAddressArray from HereAddress
 * @phpstan-import-type KadasterAddressArray from KadasterAddress
 * @phpstan-import-type KartverketAddressArray from KartverketAddress
 * @phpstan-import-type MoisAddressArray from MoisAddress
 * @phpstan-import-type MrAddressArray from MrAddress
 * @phpstan-import-type NativeRecordArray from NativeRecord
 * @phpstan-import-type NybAddressArray from NybAddress
 * @phpstan-import-type PafAddressArray from PafAddress
 * @phpstan-import-type PafaAddressArray from PafaAddress
 * @phpstan-import-type PafwAddressArray from PafwAddress
 * @phpstan-import-type SdfiAddressArray from SdfiAddress
 * @phpstan-import-type SerpAddressArray from SerpAddress
 * @phpstan-import-type SwtAddressArray from SwtAddress
 * @phpstan-import-type UpujpAddressArray from UpujpAddress
 * @phpstan-import-type UspsAddressArray from UspsAddress
 * @phpstan-type AddressArray array{id: string, dataset: 'paf'|'pafw'|'pafa'|'mr'|'nyb'|'usps'|'ecaf'|'ecad'|'ab'|'abp'|'herewe'|'heret'|'heresa'|'hereo'|'herena'|'heremeas'|'heremea'|'herem'|'herei'|'herehk'|'hereee'|'hereap'|'gnaf'|'kadaster'|'kartverket'|'sdfi'|'cannar'|'fodbosa'|'mois'|'upujp'|'bev'|'ban'|'swt'|'serp', country_iso: 'GBR'|'IMN'|'JEY'|'GGY'|'USA'|'PRI'|'GUM'|'IRL'|'VAT'|'FRA'|'GRL'|'NLD'|'LUX'|'AUT'|'GIB'|'LIE'|'FIN'|'ISL'|'CHE'|'PRT'|'BEL'|'MCO'|'ITA'|'FRO'|'NOR'|'DNK'|'SMR'|'MLT'|'AND'|'SWE'|'DEU'|'ESP'|'SJM'|'BRN'|'IDN'|'KHM'|'MMR'|'MYS'|'PHL'|'SGP'|'THA'|'TLS'|'VNM'|'ALB'|'ARM'|'AZE'|'BGR'|'BIH'|'BLR'|'CYP'|'CZE'|'EST'|'GEO'|'GRC'|'HRV'|'HUN'|'KAZ'|'KGZ'|'LTU'|'LVA'|'MDA'|'MKD'|'MNE'|'POL'|'ROU'|'RUS'|'SRB'|'SVK'|'SVN'|'TUR'|'UKR'|'UZB'|'XKX'|'HKG'|'BGD'|'IND'|'LKA'|'MAC'|'AGO'|'ARE'|'BFA'|'BHR'|'BWA'|'CMR'|'EGY'|'GHA'|'ISR'|'JOR'|'KEN'|'KWT'|'LBN'|'LSO'|'MAR'|'MOZ'|'MUS'|'MYT'|'NAM'|'NGA'|'OMN'|'QAT'|'REU'|'SAU'|'SEN'|'SWZ'|'TUN'|'ZAF'|'ZMB'|'ZWE'|'BHS'|'BLZ'|'BMU'|'CAN'|'CRI'|'CYM'|'DOM'|'GTM'|'HND'|'HTI'|'JAM'|'MEX'|'NIC'|'PAN'|'SLV'|'VGB'|'AUS'|'CCK'|'CXR'|'FJI'|'NCL'|'NFK'|'NZL'|'PYF'|'TON'|'VUT'|'ABW'|'ARG'|'BLM'|'BOL'|'BRA'|'BRB'|'CHL'|'COL'|'CUW'|'DMA'|'ECU'|'GLP'|'GUF'|'GUY'|'MAF'|'MTQ'|'PER'|'PRY'|'SUR'|'TTO'|'URY'|'VEN'|'TWN'|'CHN'|'JPN'|'KOR'|'LAO'|'MNG'|'PNG'|'PRK'|'SLB'|'TJK'|'TKM'|'BTN'|'IOT'|'MDV'|'NPL'|'PAK'|'AFG'|'BDI'|'BEN'|'CAF'|'CIV'|'COD'|'COG'|'COM'|'CPV'|'DJI'|'DZA'|'ERI'|'ESH'|'ETH'|'GAB'|'GIN'|'GMB'|'GNB'|'GNQ'|'IRN'|'IRQ'|'LBR'|'LBY'|'MDG'|'MLI'|'MRT'|'MWI'|'NER'|'RWA'|'SHN'|'SLE'|'SOM'|'SSD'|'STP'|'SYC'|'TCD'|'TGO'|'TZA'|'UGA'|'SDN'|'SYR'|'YEM'|'CUB'|'SPM'|'TCA'|'COK'|'KIR'|'NIU'|'NRU'|'PCN'|'TKL'|'TUV'|'WLF'|'WSM'|'AIA'|'ATG'|'BES'|'FLK'|'GRD'|'KNA'|'LCA'|'MSR'|'SGS'|'SXM'|'VCT'|'ASM'|'FSM'|'MHL'|'MNP'|'PLW'|'VIR', country_iso_2: 'GB'|'IM'|'JE'|'GG'|'US'|'PR'|'GU'|'IE'|'VA'|'FR'|'GL'|'NL'|'LU'|'AT'|'GI'|'LI'|'FI'|'IS'|'CH'|'PT'|'BE'|'MC'|'IT'|'FO'|'NO'|'DK'|'SM'|'MT'|'AD'|'SE'|'DE'|'ES'|'SJ'|'BS'|'BZ'|'BM'|'CA'|'CR'|'KY'|'DO'|'GT'|'HN'|'HT'|'JM'|'MX'|'NI'|'PA'|'SV'|'VG'|'AU'|'CC'|'CX'|'FJ'|'NC'|'NF'|'NZ'|'PF'|'TO'|'VU'|'AW'|'AR'|'BL'|'BO'|'BR'|'BB'|'CL'|'CO'|'CW'|'DM'|'EC'|'GP'|'GD'|'GF'|'GY'|'MF'|'MQ'|'PE'|'PY'|'SR'|'TT'|'UY'|'VE'|'TW'|'BN'|'ID'|'KH'|'MM'|'MY'|'PH'|'SG'|'TH'|'TL'|'VN'|'AL'|'AM'|'AZ'|'BG'|'BA'|'BY'|'CY'|'CZ'|'EE'|'GE'|'GR'|'HR'|'HU'|'KZ'|'KG'|'XK'|'LT'|'LV'|'MD'|'MK'|'ME'|'PL'|'RO'|'RU'|'RS'|'SK'|'SI'|'TR'|'UA'|'UZ'|'HK'|'BD'|'IN'|'LK'|'MO'|'AO'|'AE'|'BF'|'BH'|'BW'|'CM'|'EG'|'GH'|'IL'|'JO'|'KE'|'KW'|'LB'|'LS'|'MA'|'MZ'|'MU'|'YT'|'NA'|'NG'|'OM'|'QA'|'RE'|'SA'|'SN'|'SZ'|'TN'|'ZA'|'ZM'|'ZW'|'CN'|'JP'|'KR'|'LA'|'MN'|'PG'|'KP'|'SB'|'TJ'|'TM'|'BT'|'IO'|'MV'|'NP'|'PK'|'AF'|'BI'|'BJ'|'CF'|'CI'|'CD'|'CG'|'KM'|'CV'|'DJ'|'DZ'|'ER'|'EH'|'ET'|'GA'|'GN'|'GM'|'GW'|'GQ'|'IR'|'IQ'|'LR'|'LY'|'MG'|'ML'|'MR'|'MW'|'NE'|'RW'|'SH'|'SL'|'SO'|'SS'|'ST'|'SC'|'TD'|'TG'|'TZ'|'UG'|'SD'|'SY'|'YE'|'CU'|'PM'|'TC'|'CK'|'KI'|'NU'|'NR'|'PN'|'TK'|'TV'|'WF'|'WS'|'AI'|'AG'|'BQ'|'FK'|'KN'|'LC'|'MS'|'GS'|'SX'|'VC'|'AS'|'FM'|'MH'|'MP'|'PW'|'VI', country: 'United Kingdom'|'England'|'Scotland'|'Wales'|'Northern Ireland'|'Isle of Man'|'Jersey'|'Guernsey'|'Channel Islands'|'Guam'|'United States'|'Puerto Rico'|'Ireland'|'Vatican City'|'France'|'Greenland'|'Netherlands'|'Luxembourg'|'Austria'|'Gibraltar'|'Liechtenstein'|'Finland'|'Iceland'|'Switzerland'|'Portugal'|'Belgium'|'Monaco'|'Italy'|'Faroe Islands'|'Norway'|'Denmark'|'San Marino'|'Malta'|'Andorra'|'Sweden'|'Germany'|'Spain'|'Svalbard and Jan Mayen'|'Bahamas'|'Belize'|'Bermuda'|'Canada'|'Costa Rica'|'Cayman Islands'|'Dominican Republic'|'Guatemala'|'Honduras'|'Haiti'|'Jamaica'|'Mexico'|'Nicaragua'|'Panama'|'El Salvador'|'British Virgin Islands'|'Australia'|'Cocos (Keeling) Islands'|'Christmas Island'|'Fiji'|'New Caledonia'|'Norfolk Island'|'New Zealand'|'French Polynesia'|'Tonga'|'Vanuatu'|'Aruba'|'Argentina'|'Saint Barthélemy'|'Bolivia'|'Brazil'|'Barbados'|'Chile'|'Colombia'|'Curaçao'|'Dominica'|'Ecuador'|'Guadeloupe'|'Grenada'|'French Guiana'|'Guyana'|'Saint Martin (French part)'|'Martinique'|'Peru'|'Paraguay'|'Suriname'|'Trinidad and Tobago'|'Uruguay'|'Venezuela'|'Taiwan'|'Brunei Darussalam'|'Indonesia'|'Cambodia'|'Myanmar'|'Malaysia'|'Philippines'|'Singapore'|'Thailand'|'Timor-Leste'|'Vietnam'|'Albania'|'Armenia'|'Azerbaijan'|'Bulgaria'|'Bosnia and Herzegovina'|'Belarus'|'Cyprus'|'Czech Republic'|'Estonia'|'Georgia'|'Greece'|'Croatia'|'Hungary'|'Kazakhstan'|'Kyrgyzstan'|'Kosovo'|'Lithuania'|'Latvia'|'Moldova'|'North Macedonia'|'Montenegro'|'Poland'|'Romania'|'Russia'|'Serbia'|'Slovakia'|'Slovenia'|'Turkey'|'Ukraine'|'Uzbekistan'|'Hong Kong'|'Bangladesh'|'India'|'Sri Lanka'|'Macau'|'Angola'|'United Arab Emirates'|'Burkina Faso'|'Bahrain'|'Botswana'|'Cameroon'|'Egypt'|'Ghana'|'Israel'|'Jordan'|'Kenya'|'Kuwait'|'Lebanon'|'Lesotho'|'Morocco'|'Mozambique'|'Mauritius'|'Mayotte'|'Namibia'|'Nigeria'|'Oman'|'Qatar'|'Réunion'|'Saudi Arabia'|'Senegal'|'Eswatini'|'Tunisia'|'South Africa'|'Zambia'|'Zimbabwe'|'China'|'Japan'|'South Korea'|'Laos'|'Mongolia'|'Papua New Guinea'|'North Korea'|'Solomon Islands'|'Tajikistan'|'Turkmenistan'|'Bhutan'|'British Indian Ocean Territory'|'Maldives'|'Nepal'|'Pakistan'|'Afghanistan'|'Burundi'|'Benin'|'Central African Republic'|'Côte d\'Ivoire'|'Democratic Republic of the Congo'|'Republic of the Congo'|'Comoros'|'Cape Verde'|'Djibouti'|'Algeria'|'Eritrea'|'Western Sahara'|'Ethiopia'|'Gabon'|'Guinea'|'Gambia'|'Guinea-Bissau'|'Equatorial Guinea'|'Iran'|'Iraq'|'Liberia'|'Libya'|'Madagascar'|'Mali'|'Mauritania'|'Malawi'|'Niger'|'Rwanda'|'Saint Helena'|'Sierra Leone'|'Somalia'|'South Sudan'|'São Tomé and Príncipe'|'Seychelles'|'Chad'|'Togo'|'Tanzania'|'Uganda'|'Sudan'|'Syria'|'Yemen'|'Cuba'|'Saint Pierre and Miquelon'|'Turks and Caicos Islands'|'Cook Islands'|'Kiribati'|'Niue'|'Nauru'|'Pitcairn Islands'|'Tokelau'|'Tuvalu'|'Wallis and Futuna'|'Samoa'|'Anguilla'|'Antigua and Barbuda'|'Bonaire, Sint Eustatius and Saba'|'Falkland Islands (Malvinas)'|'Saint Kitts and Nevis'|'Saint Lucia'|'Montserrat'|'South Georgia and the South Sandwich Islands'|'Sint Maarten (Dutch part)'|'Saint Vincent and the Grenadines'|'American Samoa'|'Federated States of Micronesia'|'Marshall Islands'|'Northern Mariana Islands'|'Palau'|'United States Virgin Islands', language: 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh', line_1: string, line_2: string, line_3: string, post_town: string, postcode: string, county: string, county_code: string, uprn: string, udprn: int|'', umprn: string|float|int, postcode_outward: string, postcode_inward: string, dependant_locality: string, double_dependant_locality: string, thoroughfare: string, dependant_thoroughfare: string, building_number: string, building_name: string, sub_building_name: string, po_box: string, department_name: string, organisation_name: string, postcode_type: 'S'|'L'|'', su_organisation_indicator: string, delivery_point_suffix: string, premise: string, administrative_county: string, postal_county: string, traditional_county: string, district: string, ward: string, longitude: string|float|int, latitude: string|float|int, eastings: string|float|int, northings: string|float|int, native?: NativeRecordArray|null}
 *
 * @implements ResponseContract<AddressArray>
 */
final class Address implements ResponseContract
{
    /** @use ArrayAccessible<AddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Indicates the provenance of an address.
         *
         * @var 'paf'|'pafw'|'pafa'|'mr'|'nyb'|'usps'|'ecaf'|'ecad'|'ab'|'abp'|'herewe'|'heret'|'heresa'|'hereo'|'herena'|'heremeas'|'heremea'|'herem'|'herei'|'herehk'|'hereee'|'hereap'|'gnaf'|'kadaster'|'kartverket'|'sdfi'|'cannar'|'fodbosa'|'mois'|'upujp'|'bev'|'ban'|'swt'|'serp'
         */
        public readonly mixed $dataset,
        /**
         * 3-letter country code (ISO 3166-1)
         *
         * @var 'GBR'|'IMN'|'JEY'|'GGY'|'USA'|'PRI'|'GUM'|'IRL'|'VAT'|'FRA'|'GRL'|'NLD'|'LUX'|'AUT'|'GIB'|'LIE'|'FIN'|'ISL'|'CHE'|'PRT'|'BEL'|'MCO'|'ITA'|'FRO'|'NOR'|'DNK'|'SMR'|'MLT'|'AND'|'SWE'|'DEU'|'ESP'|'SJM'|'BRN'|'IDN'|'KHM'|'MMR'|'MYS'|'PHL'|'SGP'|'THA'|'TLS'|'VNM'|'ALB'|'ARM'|'AZE'|'BGR'|'BIH'|'BLR'|'CYP'|'CZE'|'EST'|'GEO'|'GRC'|'HRV'|'HUN'|'KAZ'|'KGZ'|'LTU'|'LVA'|'MDA'|'MKD'|'MNE'|'POL'|'ROU'|'RUS'|'SRB'|'SVK'|'SVN'|'TUR'|'UKR'|'UZB'|'XKX'|'HKG'|'BGD'|'IND'|'LKA'|'MAC'|'AGO'|'ARE'|'BFA'|'BHR'|'BWA'|'CMR'|'EGY'|'GHA'|'ISR'|'JOR'|'KEN'|'KWT'|'LBN'|'LSO'|'MAR'|'MOZ'|'MUS'|'MYT'|'NAM'|'NGA'|'OMN'|'QAT'|'REU'|'SAU'|'SEN'|'SWZ'|'TUN'|'ZAF'|'ZMB'|'ZWE'|'BHS'|'BLZ'|'BMU'|'CAN'|'CRI'|'CYM'|'DOM'|'GTM'|'HND'|'HTI'|'JAM'|'MEX'|'NIC'|'PAN'|'SLV'|'VGB'|'AUS'|'CCK'|'CXR'|'FJI'|'NCL'|'NFK'|'NZL'|'PYF'|'TON'|'VUT'|'ABW'|'ARG'|'BLM'|'BOL'|'BRA'|'BRB'|'CHL'|'COL'|'CUW'|'DMA'|'ECU'|'GLP'|'GUF'|'GUY'|'MAF'|'MTQ'|'PER'|'PRY'|'SUR'|'TTO'|'URY'|'VEN'|'TWN'|'CHN'|'JPN'|'KOR'|'LAO'|'MNG'|'PNG'|'PRK'|'SLB'|'TJK'|'TKM'|'BTN'|'IOT'|'MDV'|'NPL'|'PAK'|'AFG'|'BDI'|'BEN'|'CAF'|'CIV'|'COD'|'COG'|'COM'|'CPV'|'DJI'|'DZA'|'ERI'|'ESH'|'ETH'|'GAB'|'GIN'|'GMB'|'GNB'|'GNQ'|'IRN'|'IRQ'|'LBR'|'LBY'|'MDG'|'MLI'|'MRT'|'MWI'|'NER'|'RWA'|'SHN'|'SLE'|'SOM'|'SSD'|'STP'|'SYC'|'TCD'|'TGO'|'TZA'|'UGA'|'SDN'|'SYR'|'YEM'|'CUB'|'SPM'|'TCA'|'COK'|'KIR'|'NIU'|'NRU'|'PCN'|'TKL'|'TUV'|'WLF'|'WSM'|'AIA'|'ATG'|'BES'|'FLK'|'GRD'|'KNA'|'LCA'|'MSR'|'SGS'|'SXM'|'VCT'|'ASM'|'FSM'|'MHL'|'MNP'|'PLW'|'VIR'
         */
        public readonly mixed $countryIso,
        /**
         * 2-letter country code (ISO 3166-1)
         *
         * @var 'GB'|'IM'|'JE'|'GG'|'US'|'PR'|'GU'|'IE'|'VA'|'FR'|'GL'|'NL'|'LU'|'AT'|'GI'|'LI'|'FI'|'IS'|'CH'|'PT'|'BE'|'MC'|'IT'|'FO'|'NO'|'DK'|'SM'|'MT'|'AD'|'SE'|'DE'|'ES'|'SJ'|'BS'|'BZ'|'BM'|'CA'|'CR'|'KY'|'DO'|'GT'|'HN'|'HT'|'JM'|'MX'|'NI'|'PA'|'SV'|'VG'|'AU'|'CC'|'CX'|'FJ'|'NC'|'NF'|'NZ'|'PF'|'TO'|'VU'|'AW'|'AR'|'BL'|'BO'|'BR'|'BB'|'CL'|'CO'|'CW'|'DM'|'EC'|'GP'|'GD'|'GF'|'GY'|'MF'|'MQ'|'PE'|'PY'|'SR'|'TT'|'UY'|'VE'|'TW'|'BN'|'ID'|'KH'|'MM'|'MY'|'PH'|'SG'|'TH'|'TL'|'VN'|'AL'|'AM'|'AZ'|'BG'|'BA'|'BY'|'CY'|'CZ'|'EE'|'GE'|'GR'|'HR'|'HU'|'KZ'|'KG'|'XK'|'LT'|'LV'|'MD'|'MK'|'ME'|'PL'|'RO'|'RU'|'RS'|'SK'|'SI'|'TR'|'UA'|'UZ'|'HK'|'BD'|'IN'|'LK'|'MO'|'AO'|'AE'|'BF'|'BH'|'BW'|'CM'|'EG'|'GH'|'IL'|'JO'|'KE'|'KW'|'LB'|'LS'|'MA'|'MZ'|'MU'|'YT'|'NA'|'NG'|'OM'|'QA'|'RE'|'SA'|'SN'|'SZ'|'TN'|'ZA'|'ZM'|'ZW'|'CN'|'JP'|'KR'|'LA'|'MN'|'PG'|'KP'|'SB'|'TJ'|'TM'|'BT'|'IO'|'MV'|'NP'|'PK'|'AF'|'BI'|'BJ'|'CF'|'CI'|'CD'|'CG'|'KM'|'CV'|'DJ'|'DZ'|'ER'|'EH'|'ET'|'GA'|'GN'|'GM'|'GW'|'GQ'|'IR'|'IQ'|'LR'|'LY'|'MG'|'ML'|'MR'|'MW'|'NE'|'RW'|'SH'|'SL'|'SO'|'SS'|'ST'|'SC'|'TD'|'TG'|'TZ'|'UG'|'SD'|'SY'|'YE'|'CU'|'PM'|'TC'|'CK'|'KI'|'NU'|'NR'|'PN'|'TK'|'TV'|'WF'|'WS'|'AI'|'AG'|'BQ'|'FK'|'KN'|'LC'|'MS'|'GS'|'SX'|'VC'|'AS'|'FM'|'MH'|'MP'|'PW'|'VI'
         */
        public readonly mixed $countryIso2,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'United Kingdom'|'England'|'Scotland'|'Wales'|'Northern Ireland'|'Isle of Man'|'Jersey'|'Guernsey'|'Channel Islands'|'Guam'|'United States'|'Puerto Rico'|'Ireland'|'Vatican City'|'France'|'Greenland'|'Netherlands'|'Luxembourg'|'Austria'|'Gibraltar'|'Liechtenstein'|'Finland'|'Iceland'|'Switzerland'|'Portugal'|'Belgium'|'Monaco'|'Italy'|'Faroe Islands'|'Norway'|'Denmark'|'San Marino'|'Malta'|'Andorra'|'Sweden'|'Germany'|'Spain'|'Svalbard and Jan Mayen'|'Bahamas'|'Belize'|'Bermuda'|'Canada'|'Costa Rica'|'Cayman Islands'|'Dominican Republic'|'Guatemala'|'Honduras'|'Haiti'|'Jamaica'|'Mexico'|'Nicaragua'|'Panama'|'El Salvador'|'British Virgin Islands'|'Australia'|'Cocos (Keeling) Islands'|'Christmas Island'|'Fiji'|'New Caledonia'|'Norfolk Island'|'New Zealand'|'French Polynesia'|'Tonga'|'Vanuatu'|'Aruba'|'Argentina'|'Saint Barthélemy'|'Bolivia'|'Brazil'|'Barbados'|'Chile'|'Colombia'|'Curaçao'|'Dominica'|'Ecuador'|'Guadeloupe'|'Grenada'|'French Guiana'|'Guyana'|'Saint Martin (French part)'|'Martinique'|'Peru'|'Paraguay'|'Suriname'|'Trinidad and Tobago'|'Uruguay'|'Venezuela'|'Taiwan'|'Brunei Darussalam'|'Indonesia'|'Cambodia'|'Myanmar'|'Malaysia'|'Philippines'|'Singapore'|'Thailand'|'Timor-Leste'|'Vietnam'|'Albania'|'Armenia'|'Azerbaijan'|'Bulgaria'|'Bosnia and Herzegovina'|'Belarus'|'Cyprus'|'Czech Republic'|'Estonia'|'Georgia'|'Greece'|'Croatia'|'Hungary'|'Kazakhstan'|'Kyrgyzstan'|'Kosovo'|'Lithuania'|'Latvia'|'Moldova'|'North Macedonia'|'Montenegro'|'Poland'|'Romania'|'Russia'|'Serbia'|'Slovakia'|'Slovenia'|'Turkey'|'Ukraine'|'Uzbekistan'|'Hong Kong'|'Bangladesh'|'India'|'Sri Lanka'|'Macau'|'Angola'|'United Arab Emirates'|'Burkina Faso'|'Bahrain'|'Botswana'|'Cameroon'|'Egypt'|'Ghana'|'Israel'|'Jordan'|'Kenya'|'Kuwait'|'Lebanon'|'Lesotho'|'Morocco'|'Mozambique'|'Mauritius'|'Mayotte'|'Namibia'|'Nigeria'|'Oman'|'Qatar'|'Réunion'|'Saudi Arabia'|'Senegal'|'Eswatini'|'Tunisia'|'South Africa'|'Zambia'|'Zimbabwe'|'China'|'Japan'|'South Korea'|'Laos'|'Mongolia'|'Papua New Guinea'|'North Korea'|'Solomon Islands'|'Tajikistan'|'Turkmenistan'|'Bhutan'|'British Indian Ocean Territory'|'Maldives'|'Nepal'|'Pakistan'|'Afghanistan'|'Burundi'|'Benin'|'Central African Republic'|'Côte d\'Ivoire'|'Democratic Republic of the Congo'|'Republic of the Congo'|'Comoros'|'Cape Verde'|'Djibouti'|'Algeria'|'Eritrea'|'Western Sahara'|'Ethiopia'|'Gabon'|'Guinea'|'Gambia'|'Guinea-Bissau'|'Equatorial Guinea'|'Iran'|'Iraq'|'Liberia'|'Libya'|'Madagascar'|'Mali'|'Mauritania'|'Malawi'|'Niger'|'Rwanda'|'Saint Helena'|'Sierra Leone'|'Somalia'|'South Sudan'|'São Tomé and Príncipe'|'Seychelles'|'Chad'|'Togo'|'Tanzania'|'Uganda'|'Sudan'|'Syria'|'Yemen'|'Cuba'|'Saint Pierre and Miquelon'|'Turks and Caicos Islands'|'Cook Islands'|'Kiribati'|'Niue'|'Nauru'|'Pitcairn Islands'|'Tokelau'|'Tuvalu'|'Wallis and Futuna'|'Samoa'|'Anguilla'|'Antigua and Barbuda'|'Bonaire, Sint Eustatius and Saba'|'Falkland Islands (Malvinas)'|'Saint Kitts and Nevis'|'Saint Lucia'|'Montserrat'|'South Georgia and the South Sandwich Islands'|'Sint Maarten (Dutch part)'|'Saint Vincent and the Grenadines'|'American Samoa'|'Federated States of Micronesia'|'Marshall Islands'|'Northern Mariana Islands'|'Palau'|'United States Virgin Islands'
         */
        public readonly mixed $country,
        /**
         * Language represented by 2-letter ISO Code (639-1)
         *
         * @var 'en'|'ar'|'as'|'az'|'be'|'bg'|'bn'|'bs'|'ca'|'cs'|'cy'|'da'|'de'|'el'|'es'|'et'|'eu'|'fi'|'fo'|'fr'|'ga'|'gl'|'gn'|'he'|'hi'|'hr'|'hu'|'hy'|'id'|'is'|'it'|'ja'|'ka'|'kk'|'km'|'kn'|'ko'|'lt'|'lv'|'mk'|'mn'|'ms'|'mt'|'my'|'nl'|'no'|'pl'|'pt'|'rm'|'ro'|'ru'|'sk'|'sl'|'sq'|'sr'|'sv'|'ta'|'th'|'tr'|'uk'|'uz'|'vi'|'wa'|'zh'
         */
        public readonly mixed $language,
        /**
         * First address line. Often contains premise and thoroughfare information. For a commercial premise the first line is the full name of the registered organisation. Never empty.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line. Often contains thoroughfare and locality information. May be empty.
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
         * The town or city used to route mail to the address. For UK addresses this is the Royal Mail post town, which is a routing instruction rather than the nearest town geographically. Present on every address.
         *
         * @var string
         */
        public readonly mixed $postTown,
        /**
         * Correctly formatted postcode. Capitalised and spaced. Empty (`""`) where the address has no postcode.
         *
         * @var string
         */
        public readonly mixed $postcode,
        /**
         * Whatever county data is available for the address. Normally the postal county. If that is not present it falls back to the administrative county, then to the traditional county. May be empty where none of the three is present.
         *
         * @var string
         */
        public readonly mixed $county,
        /**
         * Short code representing the county or province. May be empty (`""`)
         *
         * @var string
         */
        public readonly mixed $countyCode,
        /**
         * UPRN stands for Unique Property Reference Number and is maintained by the Ordnance Survey (OS). Local governments in the UK have allocated a unique number for each piece of land or property.
         *
         * @var string
         */
        public readonly mixed $uprn,
        /**
         * UDPRN stands for 'Unique Delivery Point Reference Number'. Royal Mail assigns a unique UDPRN code for each premise on PAF. Simple, unique reference number for each Delivery Point. Unlikely to be reused when an address expires.
         *
         * @var int|''
         */
        public readonly mixed $udprn,
        /**
         * A small minority of individual premises (as identified by a UDPRN) may have multiple occupants behind the same letterbox. These are known as Multiple Residence occupants and can be queried via the Multiple Residence dataset. Simple, unique reference number for each Multiple Residence occupant.
         *
         * @var string|float
         */
        public readonly mixed $umprn,
        /**
         * The first part of a postcode is known as the outward code. e.g. The outward code of BR8 7RE is BR8. Enables mail to be sorted to the correct local area for delivery. This part of the code contains the area and the district to which the mail is to be delivered, e.g. 'PO1', 'SW1A' or 'B23'.
         *
         * @var string
         */
        public readonly mixed $postcodeOutward,
        /**
         * The second part of a postcode is known as the inward code. e.g. The inward code of BR8 7RE is 7RE.
         *
         * @var string
         */
        public readonly mixed $postcodeInward,
        /**
         * A locality that qualifies the thoroughfare. Used where the same thoroughfare name occurs more than once in a post town and no dependant thoroughfare distinguishes them. May be empty.
         *
         * @var string
         */
        public readonly mixed $dependantLocality,
        /**
         * Supplements dependant locality. Supplied where the dependant locality itself occurs twice in the same locality. May be empty.
         *
         * @var string
         */
        public readonly mixed $doubleDependantLocality,
        /**
         * Also known as the street or road name. May be empty.
         *
         * @var string
         */
        public readonly mixed $thoroughfare,
        /**
         * Supplements thoroughfare. Used where a thoroughfare name occurs twice in the same post town, to identify the address uniquely. May be empty.
         *
         * @var string
         */
        public readonly mixed $dependantThoroughfare,
        /**
         * Number identifying the premise on a thoroughfare or dependant thoroughfare. May be empty.
         *
         * @var string
         */
        public readonly mixed $buildingNumber,
        /**
         * Name of a residential or commercial premise. May be empty.
         *
         * @var string
         */
        public readonly mixed $buildingName,
        /**
         * Identifies a unit where a premise is split into flats, apartments or business units. Cannot be present without either building_name or building_number. E.g. Flat 1, A, 10B. May be empty.
         *
         * @var string
         */
        public readonly mixed $subBuildingName,
        /**
         * PO Box number for the address, occasionally a combination of numbers and letters. Allocated to Large User postcodes only. May be empty.
         *
         * @var string
         */
        public readonly mixed $poBox,
        /**
         * Supplements organisation name to identify a department within the organisation. May be empty.
         *
         * @var string
         */
        public readonly mixed $departmentName,
        /**
         * Name of the business or organisation at this address. May be empty.
         *
         * @var string
         */
        public readonly mixed $organisationName,
        /**
         * Royal Mail postcode user type. UK addresses only.
         *
         * @var 'S'|'L'|''
         */
        public readonly mixed $postcodeType,
        /**
         * `Y` where an organisation is present at a small user postcode. Empty (`""`) otherwise. UK addresses only.
         *
         * @var string
         */
        public readonly mixed $suOrganisationIndicator,
        /**
         * Two-character code (the first numeric, the second alphabetical) which, added to the postcode, uniquely identifies a delivery point. May be reused once a delivery point is deleted, though not until every remaining code in the range has been allocated. Always `1A` for a large user postcode, since each large user has its own postcode. Empty (`""`) where not available.
         *
         * @var string
         */
        public readonly mixed $deliveryPointSuffix,
        /**
         * A pre-computed string which sensibly combines building_number, building_name and sub_building_name. Those three fields hold raw dataset values and can be difficult to parse if you are unaware of how they work together, so we also provide this single, simple premise string. Ideal if you want to pull premise information and thoroughfare information separately instead of using our address lines data.
         *
         * @var string
         */
        public readonly mixed $premise,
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
        /**
         * Traditional counties are provided by the Association of British Counties. It is historical data, and can date from the 1800s. May be empty.
         *
         * @var string
         */
        public readonly mixed $traditionalCounty,
        /**
         * The current district/unitary authority to which the postcode has been assigned. May be empty.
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
         * Eastings reference using the [Ordnance Survey National Grid reference system](https://en.wikipedia.org/wiki/Ordnance_Survey_National_Grid).
         *
         * @var string|float
         */
        public readonly mixed $eastings,
        /**
         * Northings reference using the [Ordnance Survey National Grid reference system](https://en.wikipedia.org/wiki/Ordnance_Survey_National_Grid).
         *
         * @var string|float
         */
        public readonly mixed $northings,
        /**
         * The raw dataset record backing an address, exactly as the dataset supplies it. One schema per dataset; `dataset` on the record says which.
         *
         * @var PafAddress|MrAddress|NybAddress|PafaAddress|PafwAddress|AbAddress|AbpAddress|UspsAddress|EcadAddress|EcafAddress|HereAddress|GnafAddress|KadasterAddress|KartverketAddress|SdfiAddress|CannarAddress|FodbosaAddress|MoisAddress|UpujpAddress|BevAddress|BanAddress|SwtAddress|SerpAddress|array<string, mixed>|null
         */
        public readonly mixed $native,
    ) {}

    /**
     * @param  AddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            countryIso: $attributes['country_iso'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
            country: $attributes['country'] ?? null,
            language: $attributes['language'] ?? null,
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            line3: self::string($attributes['line_3'] ?? null),
            postTown: self::string($attributes['post_town'] ?? null),
            postcode: self::string($attributes['postcode'] ?? null),
            county: self::string($attributes['county'] ?? null),
            countyCode: self::string($attributes['county_code'] ?? null),
            uprn: self::string($attributes['uprn'] ?? null),
            udprn: $attributes['udprn'] ?? null,
            umprn: $attributes['umprn'] ?? null,
            postcodeOutward: self::string($attributes['postcode_outward'] ?? null),
            postcodeInward: self::string($attributes['postcode_inward'] ?? null),
            dependantLocality: self::string($attributes['dependant_locality'] ?? null),
            doubleDependantLocality: self::string($attributes['double_dependant_locality'] ?? null),
            thoroughfare: self::string($attributes['thoroughfare'] ?? null),
            dependantThoroughfare: self::string($attributes['dependant_thoroughfare'] ?? null),
            buildingNumber: self::string($attributes['building_number'] ?? null),
            buildingName: self::string($attributes['building_name'] ?? null),
            subBuildingName: self::string($attributes['sub_building_name'] ?? null),
            poBox: self::string($attributes['po_box'] ?? null),
            departmentName: self::string($attributes['department_name'] ?? null),
            organisationName: self::string($attributes['organisation_name'] ?? null),
            postcodeType: $attributes['postcode_type'] ?? null,
            suOrganisationIndicator: self::string($attributes['su_organisation_indicator'] ?? null),
            deliveryPointSuffix: self::string($attributes['delivery_point_suffix'] ?? null),
            premise: self::string($attributes['premise'] ?? null),
            administrativeCounty: self::string($attributes['administrative_county'] ?? null),
            postalCounty: self::string($attributes['postal_county'] ?? null),
            traditionalCounty: self::string($attributes['traditional_county'] ?? null),
            district: self::string($attributes['district'] ?? null),
            ward: self::string($attributes['ward'] ?? null),
            longitude: $attributes['longitude'] ?? null,
            latitude: $attributes['latitude'] ?? null,
            eastings: $attributes['eastings'] ?? null,
            northings: $attributes['northings'] ?? null,
            native: self::object($attributes['native'] ?? null, NativeRecord::from(...)),
        );
    }

    public function toArray(): array
    {
        $array = [
            'id' => $this->id,
            'dataset' => $this->dataset,
            'country_iso' => $this->countryIso,
            'country_iso_2' => $this->countryIso2,
            'country' => $this->country,
            'language' => $this->language,
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'line_3' => $this->line3,
            'post_town' => $this->postTown,
            'postcode' => $this->postcode,
            'county' => $this->county,
            'county_code' => $this->countyCode,
            'uprn' => $this->uprn,
            'udprn' => $this->udprn,
            'umprn' => $this->umprn,
            'postcode_outward' => $this->postcodeOutward,
            'postcode_inward' => $this->postcodeInward,
            'dependant_locality' => $this->dependantLocality,
            'double_dependant_locality' => $this->doubleDependantLocality,
            'thoroughfare' => $this->thoroughfare,
            'dependant_thoroughfare' => $this->dependantThoroughfare,
            'building_number' => $this->buildingNumber,
            'building_name' => $this->buildingName,
            'sub_building_name' => $this->subBuildingName,
            'po_box' => $this->poBox,
            'department_name' => $this->departmentName,
            'organisation_name' => $this->organisationName,
            'postcode_type' => $this->postcodeType,
            'su_organisation_indicator' => $this->suOrganisationIndicator,
            'delivery_point_suffix' => $this->deliveryPointSuffix,
            'premise' => $this->premise,
            'administrative_county' => $this->administrativeCounty,
            'postal_county' => $this->postalCounty,
            'traditional_county' => $this->traditionalCounty,
            'district' => $this->district,
            'ward' => $this->ward,
            'longitude' => $this->longitude,
            'latitude' => $this->latitude,
            'eastings' => $this->eastings,
            'northings' => $this->northings,
        ];

        if ($this->native !== null) {
            $array['native'] = ($this->native instanceof ResponseContract ? $this->native->toArray() : $this->native);
        }

        return $array;
    }
}

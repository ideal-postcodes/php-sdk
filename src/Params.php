<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes;

/**
 * Array shapes for each operation's query parameters (`…Params`) and JSON
 * body (`…Body`). The operation methods import them, so static analysis and IDEs
 * know every accepted key. Keys are the API's own parameter names.
 *
 * @phpstan-type PostcodesParams array{filter?: string|list<string>|null, page?: int|null, tags?: string|list<string>|null, remove_organisation?: 'true'|null, dataset?: string|list<string>|null, context?: string|null}
 * @phpstan-type UpdateKeyDetailsBody array{name?: string, daily_limit?: array{limit?: int|null}, monthly_limit?: array{limit?: int|null}, individual_limit?: array{limit?: int|null}, allowed_urls?: list<string>, redact_days?: int, notifications?: array{emails?: list<string>, enabled?: bool, balance_threshold?: int|null, no_balance?: bool, limit_reached?: bool}, ip_forwarding?: bool, datasets?: array{pafa?: bool, pafw?: bool, usps?: bool, hereap?: bool, herehk?: bool, herei?: bool, herem?: bool, heremea?: bool, heremeas?: bool, herena?: bool, hereo?: bool, heresa?: bool, heret?: bool, hereee?: bool, herewe?: bool, phone?: bool, email?: bool, gnaf?: bool, kadaster?: bool, kartverket?: bool, sdfi?: bool, cannar?: bool, fodbosa?: bool, mois?: bool, upujp?: bool, bev?: bool, ban?: bool, swt?: bool, ab?: bool, abp?: bool, nip?: bool, gbrcleanse?: bool, uspscleanse?: bool}}
 * @phpstan-type KeyUsageParams array{start?: int|null, end?: int|null, tags?: string|list<string>|null, licensee?: string|null}
 * @phpstan-type KeyLogsParams array{start?: int|null, end?: int|null, licensee?: string|null}
 * @phpstan-type AddressCleanseParams array{tags?: string|list<string>|null, remove_organisation?: 'true'|null, context?: string|null}
 * @phpstan-type AddressCleanseBody array{query: string, postcode?: string, post_town?: string, county?: string}
 * @phpstan-type FindAddressParams array{query?: string|null, dataset?: string|list<string>|null, context?: string|null, limit?: int|null, bias_lonlat?: string|null, bias_ip?: 'true'|null, box?: string|list<string>|null, postcode_outward?: string|null, postcode?: string|null, postcode_area?: string|null, postcode_sector?: string|null, post_town?: string|null, uprn?: int|null, country?: string|null, postcode_type?: string|null, su_organisation_indicator?: string|null, bias_postcode_outward?: string|null, bias_postcode?: string|null, bias_postcode_area?: string|null, bias_postcode_sector?: string|null, bias_post_town?: string|null, bias_thoroughfare?: string|null, bias_country?: string|null, postal_code?: string|null, postal_code_2?: string|null, postal_code_3?: string|null, city?: string|null, state?: string|null, state_code?: string|null, bias_postal_code?: string|null, bias_postal_code_2?: string|null, bias_postal_code_3?: string|null, bias_city?: string|null, bias_state?: string|null, bias_state_code?: string|null, is_pobox?: 'true'|'false'|null, is_business?: 'true'|'false'|null}
 * @phpstan-type ResolveAddressParams array{tags?: string|list<string>|null, remove_organisation?: 'true'|null}
 * @phpstan-type AddressesParams array{query?: string|null, limit?: int|null, page?: int|null, filter?: string|list<string>|null, lon?: float|int|null, lat?: float|int|null, postcode_outward?: string|null, postcode?: string|null, postcode_area?: string|null, postcode_sector?: string|null, post_town?: string|null, uprn?: int|null, country?: string|null, postcode_type?: string|null, su_organisation_indicator?: string|null, box?: string|list<string>|null, bias_postcode_outward?: string|null, bias_postcode?: string|null, bias_postcode_area?: string|null, bias_postcode_sector?: string|null, bias_post_town?: string|null, bias_thoroughfare?: string|null, bias_country?: string|null, bias_lonlat?: string|null, tags?: string|list<string>|null, remove_organisation?: 'true'|null, dataset?: string|list<string>|null}
 * @phpstan-type FindPlaceParams array{query?: string|null, country_iso?: string|list<string>|null, bias_country_iso?: string|list<string>|null, bias_lonlat?: string|null, bias_ip?: 'true'|null}
 * @phpstan-type ResolvePlaceParams array{tags?: string|list<string>|null}
 * @phpstan-type ListLicenseesParams array{starting_after?: string|null, limit?: int|null, query?: string|null}
 * @phpstan-type CreateLicenseeBody array{name?: string, address?: string, postcode?: string, whitelist?: list<string>, daily?: array{limit?: int|null}}
 * @phpstan-type UpdateLicenseeBody array{name?: string, address?: string, postcode?: string, whitelist?: list<string>, daily?: array{limit?: int|null}}
 * @phpstan-type CreateConfigBody array{name: string, payload: string}
 * @phpstan-type UpdateConfigBody array{payload?: string}
 * @phpstan-type EmailValidationParams array{query: string, tags?: string|list<string>|null}
 * @phpstan-type PhoneNumberValidationParams array{query: string, current_carrier?: 'true'|null, tags?: string|list<string>|null}
 */
final class Params
{
    private function __construct() {}
}

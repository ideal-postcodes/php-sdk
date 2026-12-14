<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes;

use IdealPostcodes\Responses\AddressResponse;
use IdealPostcodes\Responses\ApiKeyDetailsResponse;
use IdealPostcodes\Responses\ApiKeyResponse;
use IdealPostcodes\Responses\ApiKeyUsageResponse;
use IdealPostcodes\Responses\AutocompleteResponse;
use IdealPostcodes\Responses\CleanseResponse;
use IdealPostcodes\Responses\ConfigResponse;
use IdealPostcodes\Responses\ConfigsResponse;
use IdealPostcodes\Responses\DeleteConfigResponse;
use IdealPostcodes\Responses\DeleteLicenseeResponse;
use IdealPostcodes\Responses\EmailResponse;
use IdealPostcodes\Responses\GbrResolveAddressResponse;
use IdealPostcodes\Responses\LicenseeResponse;
use IdealPostcodes\Responses\LicenseesResponse;
use IdealPostcodes\Responses\PhoneNumberResponse;
use IdealPostcodes\Responses\PlaceResponse;
use IdealPostcodes\Responses\PostcodeResponse;
use IdealPostcodes\Responses\ResolvePlaceResponse;
use IdealPostcodes\ValueObjects\Payload;

/**
 * One method per API operation, named from its `operationId`.
 *
 * @phpstan-import-type PostcodesParams from Params
 * @phpstan-import-type UpdateKeyDetailsBody from Params
 * @phpstan-import-type KeyUsageParams from Params
 * @phpstan-import-type KeyLogsParams from Params
 * @phpstan-import-type AddressCleanseBody from Params
 * @phpstan-import-type AddressCleanseParams from Params
 * @phpstan-import-type FindAddressParams from Params
 * @phpstan-import-type ResolveAddressParams from Params
 * @phpstan-import-type AddressesParams from Params
 * @phpstan-import-type FindPlaceParams from Params
 * @phpstan-import-type ResolvePlaceParams from Params
 * @phpstan-import-type ListLicenseesParams from Params
 * @phpstan-import-type CreateLicenseeBody from Params
 * @phpstan-import-type UpdateLicenseeBody from Params
 * @phpstan-import-type CreateConfigBody from Params
 * @phpstan-import-type UpdateConfigBody from Params
 * @phpstan-import-type EmailValidationParams from Params
 * @phpstan-import-type PhoneNumberValidationParams from Params
 * @phpstan-import-type PostcodeResponseArray from PostcodeResponse
 * @phpstan-import-type ApiKeyResponseArray from ApiKeyResponse
 * @phpstan-import-type ApiKeyDetailsResponseArray from ApiKeyDetailsResponse
 * @phpstan-import-type ApiKeyUsageResponseArray from ApiKeyUsageResponse
 * @phpstan-import-type CleanseResponseArray from CleanseResponse
 * @phpstan-import-type AutocompleteResponseArray from AutocompleteResponse
 * @phpstan-import-type GbrResolveAddressResponseArray from GbrResolveAddressResponse
 * @phpstan-import-type AddressResponseArray from AddressResponse
 * @phpstan-import-type PlaceResponseArray from PlaceResponse
 * @phpstan-import-type ResolvePlaceResponseArray from ResolvePlaceResponse
 * @phpstan-import-type LicenseesResponseArray from LicenseesResponse
 * @phpstan-import-type LicenseeResponseArray from LicenseeResponse
 * @phpstan-import-type DeleteLicenseeResponseArray from DeleteLicenseeResponse
 * @phpstan-import-type ConfigsResponseArray from ConfigsResponse
 * @phpstan-import-type ConfigResponseArray from ConfigResponse
 * @phpstan-import-type DeleteConfigResponseArray from DeleteConfigResponse
 * @phpstan-import-type EmailResponseArray from EmailResponse
 * @phpstan-import-type PhoneNumberResponseArray from PhoneNumberResponse
 *
 * @internal used by Client
 */
trait Operations
{
    /**
     * Lookup Postcode.
     *
     * Returns the complete list of addresses for a postcode. Postcode searches are space and case insensitive.
     *
     * @param  PostcodesParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/postcodes
     */
    public function postcodes(string $postcode, array $params = []): PostcodeResponse
    {
        /** @var PostcodeResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/postcodes/{postcode}', Auth::ApiKey, ['postcode' => $postcode], $params));

        return PostcodeResponse::from($data);
    }

    /**
     * Availability.
     *
     * Returns whether an API key can be used now, the search contexts it is licensed for and the context that best matches the caller's IP address. The response reports these as `available`, `contexts` and `context`.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/key-availability
     */
    public function keyAvailability(string $key): ApiKeyResponse
    {
        /** @var ApiKeyResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/keys/{key}', Auth::None, ['key' => $key]));

        return ApiKeyResponse::from($data);
    }

    /**
     * Details.
     *
     * Returns private data on a key: remaining lookups, licensed datasets, usage limits, notification settings and the search contexts the key can serve.
     *
     * Needs the Management Key.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/key-details
     */
    public function keyDetails(string $key): ApiKeyDetailsResponse
    {
        /** @var ApiKeyDetailsResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/keys/{key}/details', Auth::ManagementKey, ['key' => $key]));

        return ApiKeyDetailsResponse::from($data);
    }

    /**
     * Update Details.
     *
     * Updates a key's settings and returns its private details. Only the fields you send change. A key on an unlimited plan ignores changes to `datasets`, `daily_limit` and `monthly_limit`. Datasets set by your plan cannot be changed here: sending one with a different value returns a 400.
     *
     * Needs the Management Key.
     *
     * @param  UpdateKeyDetailsBody  $body
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/update-key-details
     */
    public function updateKeyDetails(string $key, array $body): ApiKeyDetailsResponse
    {
        /** @var ApiKeyDetailsResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('PUT', '/keys/{key}/details', Auth::ManagementKey, ['key' => $key], [], $body));

        return ApiKeyDetailsResponse::from($data);
    }

    /**
     * Usage Stats.
     *
     * Reports the number of lookups a key consumed over a date range, as a total and a daily breakdown.
     *
     * Needs the Management Key.
     *
     * @param  KeyUsageParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/key-usage
     */
    public function keyUsage(string $key, array $params = []): ApiKeyUsageResponse
    {
        /** @var ApiKeyUsageResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/keys/{key}/usage', Auth::ManagementKey, ['key' => $key], $params));

        return ApiKeyUsageResponse::from($data);
    }

    /**
     * Logs (CSV).
     *
     * Returns a CSV of the paid lookups made on a key, with the information recorded against each one.
     *
     * Needs the Management Key.
     *
     * @param  KeyLogsParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/key-logs
     */
    public function keyLogs(string $key, array $params = []): string
    {
        return $this->transporter->requestContent(new Payload('GET', '/keys/{key}/lookups', Auth::ManagementKey, ['key' => $key], $params));
    }

    /**
     * Cleanse Address.
     *
     * Returns the closest match for a freeform address, with match levels for each element. The more impaired the input, the harder it is to cleanse.
     *
     * @param  AddressCleanseBody  $body
     * @param  AddressCleanseParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/address-cleanse
     */
    public function addressCleanse(array $body, array $params = []): CleanseResponse
    {
        /** @var CleanseResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('POST', '/cleanse/addresses', Auth::ApiKey, [], $params, $body));

        return CleanseResponse::from($data);
    }

    /**
     * Find Address.
     *
     * Returns address suggestions for a partial address, ordered by relevance. Use it to power real-time address autofill.
     *
     * @param  FindAddressParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/find-address
     */
    public function findAddress(array $params = []): AutocompleteResponse
    {
        /** @var AutocompleteResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/autocomplete/addresses', Auth::ApiKey, [], $params));

        return AutocompleteResponse::from($data);
    }

    /**
     * Resolve Address.
     *
     * Returns the complete address for an autocomplete suggestion, identified by its address ID.
     *
     * @param  ResolveAddressParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/resolve-address
     */
    public function resolveAddress(string $address, array $params = []): GbrResolveAddressResponse
    {
        /** @var GbrResolveAddressResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/autocomplete/addresses/{address}/gbr', Auth::ApiKey, ['address' => $address], $params));

        return GbrResolveAddressResponse::from($data);
    }

    /**
     * Extract Addresses.
     *
     * Returns a list of UK addresses matching the query, ordered by relevance score. `limit` defaults to 10 and caps at 100. `page` defaults to 0.
     *
     * @param  AddressesParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/addresses
     */
    public function addresses(array $params = []): AddressResponse
    {
        /** @var AddressResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/addresses', Auth::ApiKey, [], $params));

        return AddressResponse::from($data);
    }

    /**
     * Find Place.
     *
     * Returns place suggestions for a query, ranked by relevance. Places cover countries, administrative areas at every level (such as states, counties and districts), capitals and towns that are the seat of an administrative area. Other towns and villages are not covered, nor are districts within a town or city: a county seat matches, a district inside it does not. Historical places are excluded.
     *
     * @param  FindPlaceParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/find-place
     */
    public function findPlace(array $params = []): PlaceResponse
    {
        /** @var PlaceResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/places', Auth::ApiKey, [], $params));

        return PlaceResponse::from($data);
    }

    /**
     * Resolve Place.
     *
     * Returns the full place for a place ID taken from a `/places` suggestion.
     *
     * @param  ResolvePlaceParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/resolve-place
     */
    public function resolvePlace(string $place, array $params = []): ResolvePlaceResponse
    {
        /** @var ResolvePlaceResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/places/{place}', Auth::ApiKey, ['place' => $place], $params));

        return ResolvePlaceResponse::from($data);
    }

    /**
     * List.
     *
     * Returns a key's licensees, oldest first, up to 100 per request. The list omits cancelled licensees. The key must be enabled for sublicensing.
     *
     * Needs the Management Key.
     *
     * @param  ListLicenseesParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/list-licensees
     */
    public function listLicensees(string $key, array $params = []): LicenseesResponse
    {
        /** @var LicenseesResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/keys/{key}/licensees', Auth::ManagementKey, ['key' => $key], $params));

        return LicenseesResponse::from($data);
    }

    /**
     * Create.
     *
     * Creates a licensee on a key and returns it with its generated `sl_` key. The key must be enabled for sublicensing.
     *
     * Needs the Management Key.
     *
     * @param  CreateLicenseeBody  $body
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/create-licensee
     */
    public function createLicensee(string $key, array $body): LicenseeResponse
    {
        /** @var LicenseeResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('POST', '/keys/{key}/licensees', Auth::ManagementKey, ['key' => $key], [], $body));

        return LicenseeResponse::from($data);
    }

    /**
     * Retrieve.
     *
     * Returns a licensee by its `sl_` key. A cancelled or unknown licensee returns `404`.
     *
     * Needs the Management Key.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/retrieve-licensee
     */
    public function retrieveLicensee(string $key, string $licensee): LicenseeResponse
    {
        /** @var LicenseeResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/keys/{key}/licensees/{licensee}', Auth::ManagementKey, ['key' => $key, 'licensee' => $licensee]));

        return LicenseeResponse::from($data);
    }

    /**
     * Cancel.
     *
     * Cancels a licensee. Its key stops working and it drops out of the licensee list. Contact us to reverse it.
     *
     * Needs the Management Key.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/delete-licensee
     */
    public function deleteLicensee(string $key, string $licensee): DeleteLicenseeResponse
    {
        /** @var DeleteLicenseeResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('DELETE', '/keys/{key}/licensees/{licensee}', Auth::ManagementKey, ['key' => $key, 'licensee' => $licensee]));

        return DeleteLicenseeResponse::from($data);
    }

    /**
     * Update.
     *
     * Updates a licensee's address, postcode, allowed URLs and daily limit. Returns the updated licensee. The name is fixed at creation.
     *
     * Needs the Management Key.
     *
     * @param  UpdateLicenseeBody  $body
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/update-licensee
     */
    public function updateLicensee(string $key, string $licensee, array $body): LicenseeResponse
    {
        /** @var LicenseeResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('POST', '/keys/{key}/licensees/{licensee}', Auth::ManagementKey, ['key' => $key, 'licensee' => $licensee], [], $body));

        return LicenseeResponse::from($data);
    }

    /**
     * Regenerate Key.
     *
     * Regenerates a licensee's key and returns the licensee with the new key. The previous key stops working immediately, so update any integration that uses it.
     *
     * Needs the Management Key.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/regenerate-licensee-key
     */
    public function regenerateLicenseeKey(string $key, string $licensee): LicenseeResponse
    {
        /** @var LicenseeResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('POST', '/keys/{key}/licensees/{licensee}/regenerate-key', Auth::ManagementKey, ['key' => $key, 'licensee' => $licensee]));

        return LicenseeResponse::from($data);
    }

    /**
     * List.
     *
     * Returns every configuration stored against a key, oldest first.
     *
     * Needs the Management Key.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/list-configs
     */
    public function listConfigs(string $key): ConfigsResponse
    {
        /** @var ConfigsResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/keys/{key}/configs', Auth::ManagementKey, ['key' => $key]));

        return ConfigsResponse::from($data);
    }

    /**
     * Create.
     *
     * Creates a named configuration on a key and returns it.
     *
     * Needs the Management Key.
     *
     * @param  CreateConfigBody  $body
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/create-config
     */
    public function createConfig(string $key, array $body): ConfigResponse
    {
        /** @var ConfigResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('POST', '/keys/{key}/configs', Auth::ManagementKey, ['key' => $key], [], $body));

        return ConfigResponse::from($data);
    }

    /**
     * Retrieve.
     *
     * Returns a configuration by name. This request needs no Management Key, so a browser integration can read its own configuration at runtime.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/retrieve-config
     */
    public function retrieveConfig(string $key, string $config): ConfigResponse
    {
        /** @var ConfigResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/keys/{key}/configs/{config}', Auth::None, ['key' => $key, 'config' => $config]));

        return ConfigResponse::from($data);
    }

    /**
     * Delete.
     *
     * Permanently deletes a configuration object.
     *
     * Needs the Management Key.
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/delete-config
     */
    public function deleteConfig(string $key, string $config): DeleteConfigResponse
    {
        /** @var DeleteConfigResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('DELETE', '/keys/{key}/configs/{config}', Auth::ManagementKey, ['key' => $key, 'config' => $config]));

        return DeleteConfigResponse::from($data);
    }

    /**
     * Update.
     *
     * Replaces a configuration's payload and returns the updated configuration. The name is fixed at creation.
     *
     * Needs the Management Key.
     *
     * @param  UpdateConfigBody  $body
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/update-config
     */
    public function updateConfig(string $key, string $config, array $body): ConfigResponse
    {
        /** @var ConfigResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('POST', '/keys/{key}/configs/{config}', Auth::ManagementKey, ['key' => $key, 'config' => $config], [], $body));

        return ConfigResponse::from($data);
    }

    /**
     * Email Validation.
     *
     * Validates an email address and reports whether it is deliverable.
     *
     * @param  EmailValidationParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/email-validation
     */
    public function emailValidation(array $params): EmailResponse
    {
        /** @var EmailResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/emails', Auth::ApiKey, [], $params));

        return EmailResponse::from($data);
    }

    /**
     * Phone Number Validation.
     *
     * Validates a phone number and returns its country, its national and international formats and the network it was originally assigned to.
     *
     * @param  PhoneNumberValidationParams  $params
     *
     * @see https://docs.ideal-postcodes.co.uk/docs/sdks/php/endpoints/phone-number-validation
     */
    public function phoneNumberValidation(array $params): PhoneNumberResponse
    {
        /** @var PhoneNumberResponseArray $data */
        $data = $this->transporter->requestObject(new Payload('GET', '/phone_numbers', Auth::ApiKey, [], $params));

        return PhoneNumberResponse::from($data);
    }
}

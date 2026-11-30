<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * PAF Alias Address
 *
 * The Royal Mail PAF record backing a `pafa` address, with the alias applied. Alias data holds alternative address details the public uses when addressing mail, which are not required for delivery.
 *
 * This is the parent delivery point, not the alias row: the alias text replaces the building name, organisation name or department name, so those three fields carry the alias and the rest is the parent PAF record. The alias row's own columns (`alias_text`, `category`, `currency`) are not yet returned. `id` is the parent UDPRN plus a hash of the alias text, since a delivery point can carry several aliases.
 *
 * @phpstan-type PafaAddressArray array{dataset: 'pafa', postcode: string, post_town: string, dependant_locality: string, double_dependant_locality: string, thoroughfare: string, dependant_thoroughfare: string, building_number: string, building_name: string, sub_building_name: string, department_name: string, organisation_name: string, udprn: int, postcode_type: 'S'|'L'|'', su_organisation_indicator: string, delivery_point_suffix: string, po_box: string}
 *
 * @implements ResponseContract<PafaAddressArray>
 */
final class PafaAddress implements ResponseContract
{
    /** @use ArrayAccessible<PafaAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var 'pafa'
         */
        public readonly mixed $dataset,
        /**
         * Postcode, space separated
         *
         * @var string
         */
        public readonly mixed $postcode,
        /**
         * Royal Mail post town, title cased
         *
         * @var string
         */
        public readonly mixed $postTown,
        /**
         * Dependant locality. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $dependantLocality,
        /**
         * Double dependant locality. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $doubleDependantLocality,
        /**
         * Street name
         *
         * @var string
         */
        public readonly mixed $thoroughfare,
        /**
         * Dependant street name. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $dependantThoroughfare,
        /**
         * Building number. Empty string when not present, or when PAF merges it into the building name
         *
         * @var string
         */
        public readonly mixed $buildingNumber,
        /**
         * Building name. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $buildingName,
        /**
         * Sub building name. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $subBuildingName,
        /**
         * Department name within an organisation. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $departmentName,
        /**
         * Organisation name. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $organisationName,
        /**
         * Unique Delivery Point Reference Number
         *
         * @var int
         */
        public readonly mixed $udprn,
        /**
         * Postcode type.
         *
         * @var 'S'|'L'|''
         */
        public readonly mixed $postcodeType,
        /**
         * Small user organisation indicator. `Y` where the small user postcode is held by an organisation
         *
         * @var string
         */
        public readonly mixed $suOrganisationIndicator,
        /**
         * Royal Mail delivery point suffix
         *
         * @var string
         */
        public readonly mixed $deliveryPointSuffix,
        /**
         * PO Box number. Empty string when not present
         *
         * @var string
         */
        public readonly mixed $poBox,
    ) {}

    /**
     * @param  PafaAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            dataset: $attributes['dataset'] ?? null,
            postcode: self::string($attributes['postcode'] ?? null),
            postTown: self::string($attributes['post_town'] ?? null),
            dependantLocality: self::string($attributes['dependant_locality'] ?? null),
            doubleDependantLocality: self::string($attributes['double_dependant_locality'] ?? null),
            thoroughfare: self::string($attributes['thoroughfare'] ?? null),
            dependantThoroughfare: self::string($attributes['dependant_thoroughfare'] ?? null),
            buildingNumber: self::string($attributes['building_number'] ?? null),
            buildingName: self::string($attributes['building_name'] ?? null),
            subBuildingName: self::string($attributes['sub_building_name'] ?? null),
            departmentName: self::string($attributes['department_name'] ?? null),
            organisationName: self::string($attributes['organisation_name'] ?? null),
            udprn: self::int($attributes['udprn'] ?? null),
            postcodeType: $attributes['postcode_type'] ?? null,
            suOrganisationIndicator: self::string($attributes['su_organisation_indicator'] ?? null),
            deliveryPointSuffix: self::string($attributes['delivery_point_suffix'] ?? null),
            poBox: self::string($attributes['po_box'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'dataset' => $this->dataset,
            'postcode' => $this->postcode,
            'post_town' => $this->postTown,
            'dependant_locality' => $this->dependantLocality,
            'double_dependant_locality' => $this->doubleDependantLocality,
            'thoroughfare' => $this->thoroughfare,
            'dependant_thoroughfare' => $this->dependantThoroughfare,
            'building_number' => $this->buildingNumber,
            'building_name' => $this->buildingName,
            'sub_building_name' => $this->subBuildingName,
            'department_name' => $this->departmentName,
            'organisation_name' => $this->organisationName,
            'udprn' => $this->udprn,
            'postcode_type' => $this->postcodeType,
            'su_organisation_indicator' => $this->suOrganisationIndicator,
            'delivery_point_suffix' => $this->deliveryPointSuffix,
            'po_box' => $this->poBox,
        ];
    }
}

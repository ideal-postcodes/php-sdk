<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * API Key Dataset Availability
 *
 * Indicates which datasets are available and added by default to the address responses
 *
 * @phpstan-type ApiKeyDatasetsArray array{paf: bool, pafa: bool, pafw: bool, mr: bool, nyb: bool, ab: bool, abp?: bool, nip: bool, usps: bool, ecad: bool, ecaf: bool, gnaf: bool, hereap: bool, herehk: bool, herei: bool, herem: bool, heremea: bool, heremeas: bool, herena: bool, hereo: bool, heresa: bool, heret: bool, hereee: bool, herewe: bool, phone: bool, email: bool, kadaster: bool, kartverket: bool, mois: bool, sdfi: bool, cannar: bool, fodbosa: bool, upujp: bool, bev: bool, ban: bool, swt: bool, gbrcleanse: bool, uspscleanse: bool, serp: bool}
 *
 * @implements ResponseContract<ApiKeyDatasetsArray>
 */
final class ApiKeyDatasets implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyDatasetsArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * UK Main Address File (Postcode Address File)
         *
         * @var bool
         */
        public readonly mixed $paf,
        /**
         * UK Property Alias dataset
         *
         * @var bool
         */
        public readonly mixed $pafa,
        /**
         * UK Welsh Language Dataset
         *
         * @var bool
         */
        public readonly mixed $pafw,
        /**
         * UK Multiple Residence Dataset
         *
         * @var bool
         */
        public readonly mixed $mr,
        /**
         * UK Not Yet Built Dataset
         *
         * @var bool
         */
        public readonly mixed $nyb,
        /**
         * UK AddressBase dataset
         *
         * @var bool
         */
        public readonly mixed $ab,
        /**
         * UK AddressBase Premium dataset
         *
         * @var bool|null
         */
        public readonly mixed $abp,
        /**
         * Northern Ireland Pointer Dataset
         *
         * @var bool
         */
        public readonly mixed $nip,
        /**
         * US Address Dataset
         *
         * @var bool
         */
        public readonly mixed $usps,
        /**
         * Republic of Ireland: Eircode Address Database
         *
         * @var bool
         */
        public readonly mixed $ecad,
        /**
         * Republic of Ireland: Eircode Address File
         *
         * @var bool
         */
        public readonly mixed $ecaf,
        /**
         * Australia: Geocoded National Address File
         *
         * @var bool
         */
        public readonly mixed $gnaf,
        /**
         * Asia Pacific Address File
         *
         * @var bool
         */
        public readonly mixed $hereap,
        /**
         * Hong Kong Address File
         *
         * @var bool
         */
        public readonly mixed $herehk,
        /**
         * India Address File
         *
         * @var bool
         */
        public readonly mixed $herei,
        /**
         * Macau Address File
         *
         * @var bool
         */
        public readonly mixed $herem,
        /**
         * Middle East and Africa Address File
         *
         * @var bool
         */
        public readonly mixed $heremea,
        /**
         * Middle East and Africa Standalone Intermediate Maps Address File
         *
         * @var bool
         */
        public readonly mixed $heremeas,
        /**
         * North America Address File
         *
         * @var bool
         */
        public readonly mixed $herena,
        /**
         * Oceania Address File
         *
         * @var bool
         */
        public readonly mixed $hereo,
        /**
         * South America Address File
         *
         * @var bool
         */
        public readonly mixed $heresa,
        /**
         * Taiwan Address File
         *
         * @var bool
         */
        public readonly mixed $heret,
        /**
         * Eastern Europe Address File
         *
         * @var bool
         */
        public readonly mixed $hereee,
        /**
         * Western Europe Address File
         *
         * @var bool
         */
        public readonly mixed $herewe,
        /**
         * Phone validation is enabled
         *
         * @var bool
         */
        public readonly mixed $phone,
        /**
         * Email validation is enabled
         *
         * @var bool
         */
        public readonly mixed $email,
        /**
         * Netherlands: Kadaster BAG 2.0 Address File
         *
         * @var bool
         */
        public readonly mixed $kadaster,
        /**
         * Norway: Kartverket Address File
         *
         * @var bool
         */
        public readonly mixed $kartverket,
        /**
         * South Korea: MOIS Address File
         *
         * @var bool
         */
        public readonly mixed $mois,
        /**
         * Denmark: Danmarks Adresseregister (DAR)
         *
         * @var bool
         */
        public readonly mixed $sdfi,
        /**
         * Canada: Statistics Canada National Address Register
         *
         * @var bool
         */
        public readonly mixed $cannar,
        /**
         * Belgium: FOD BOSA Address File
         *
         * @var bool
         */
        public readonly mixed $fodbosa,
        /**
         * Japan: UPU Address File
         *
         * @var bool
         */
        public readonly mixed $upujp,
        /**
         * Austria: BEV Address File
         *
         * @var bool
         */
        public readonly mixed $bev,
        /**
         * France: BAN (Base Adresse Nationale)
         *
         * @var bool
         */
        public readonly mixed $ban,
        /**
         * Switzerland and Liechtenstein: Swisstopo Address File
         *
         * @var bool
         */
        public readonly mixed $swt,
        /**
         * UK GBR Cleanse
         *
         * @var bool
         */
        public readonly mixed $gbrcleanse,
        /**
         * US CASS Cleanse
         *
         * @var bool
         */
        public readonly mixed $uspscleanse,
        /**
         * Canada: address validation against Canada Post data
         *
         * @var bool
         */
        public readonly mixed $serp,
    ) {}

    /**
     * @param  ApiKeyDatasetsArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            paf: $attributes['paf'] ?? null,
            pafa: $attributes['pafa'] ?? null,
            pafw: $attributes['pafw'] ?? null,
            mr: $attributes['mr'] ?? null,
            nyb: $attributes['nyb'] ?? null,
            ab: $attributes['ab'] ?? null,
            abp: $attributes['abp'] ?? null,
            nip: $attributes['nip'] ?? null,
            usps: $attributes['usps'] ?? null,
            ecad: $attributes['ecad'] ?? null,
            ecaf: $attributes['ecaf'] ?? null,
            gnaf: $attributes['gnaf'] ?? null,
            hereap: $attributes['hereap'] ?? null,
            herehk: $attributes['herehk'] ?? null,
            herei: $attributes['herei'] ?? null,
            herem: $attributes['herem'] ?? null,
            heremea: $attributes['heremea'] ?? null,
            heremeas: $attributes['heremeas'] ?? null,
            herena: $attributes['herena'] ?? null,
            hereo: $attributes['hereo'] ?? null,
            heresa: $attributes['heresa'] ?? null,
            heret: $attributes['heret'] ?? null,
            hereee: $attributes['hereee'] ?? null,
            herewe: $attributes['herewe'] ?? null,
            phone: $attributes['phone'] ?? null,
            email: $attributes['email'] ?? null,
            kadaster: $attributes['kadaster'] ?? null,
            kartverket: $attributes['kartverket'] ?? null,
            mois: $attributes['mois'] ?? null,
            sdfi: $attributes['sdfi'] ?? null,
            cannar: $attributes['cannar'] ?? null,
            fodbosa: $attributes['fodbosa'] ?? null,
            upujp: $attributes['upujp'] ?? null,
            bev: $attributes['bev'] ?? null,
            ban: $attributes['ban'] ?? null,
            swt: $attributes['swt'] ?? null,
            gbrcleanse: $attributes['gbrcleanse'] ?? null,
            uspscleanse: $attributes['uspscleanse'] ?? null,
            serp: $attributes['serp'] ?? null,
        );
    }

    public function toArray(): array
    {
        $array = [
            'paf' => $this->paf,
            'pafa' => $this->pafa,
            'pafw' => $this->pafw,
            'mr' => $this->mr,
            'nyb' => $this->nyb,
            'ab' => $this->ab,
            'nip' => $this->nip,
            'usps' => $this->usps,
            'ecad' => $this->ecad,
            'ecaf' => $this->ecaf,
            'gnaf' => $this->gnaf,
            'hereap' => $this->hereap,
            'herehk' => $this->herehk,
            'herei' => $this->herei,
            'herem' => $this->herem,
            'heremea' => $this->heremea,
            'heremeas' => $this->heremeas,
            'herena' => $this->herena,
            'hereo' => $this->hereo,
            'heresa' => $this->heresa,
            'heret' => $this->heret,
            'hereee' => $this->hereee,
            'herewe' => $this->herewe,
            'phone' => $this->phone,
            'email' => $this->email,
            'kadaster' => $this->kadaster,
            'kartverket' => $this->kartverket,
            'mois' => $this->mois,
            'sdfi' => $this->sdfi,
            'cannar' => $this->cannar,
            'fodbosa' => $this->fodbosa,
            'upujp' => $this->upujp,
            'bev' => $this->bev,
            'ban' => $this->ban,
            'swt' => $this->swt,
            'gbrcleanse' => $this->gbrcleanse,
            'uspscleanse' => $this->uspscleanse,
            'serp' => $this->serp,
        ];

        if ($this->abp !== null) {
            $array['abp'] = $this->abp;
        }

        return $array;
    }
}

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Licensee
 *
 * @phpstan-import-type LicenseeDailyUsageArray from LicenseeDailyUsage
 * @phpstan-type LicenseeArray array{id: string, key: string, createdAt: string, name: string, address: string, postcode: string, whitelist: list<string>, daily: LicenseeDailyUsageArray}
 *
 * @implements ResponseContract<LicenseeArray>
 */
final class Licensee implements ResponseContract
{
    /** @use ArrayAccessible<LicenseeArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * An immutable ID provided for every licensee. Primarily used for paginated list requests.
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Uniquely identifies a licensee for a key.
         *
         * @var string
         */
        public readonly mixed $key,
        /**
         * Timestamp for when the licensee was created
         *
         * @var string
         */
        public readonly mixed $createdAt,
        /**
         * Licensee individual or organisation name
         *
         * @var string
         */
        public readonly mixed $name,
        /**
         * Licensee's first, second and third line address as well as post town concatenated by commas
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * Licensee's postcode
         *
         * @var string
         */
        public readonly mixed $postcode,
        /**
         * A list of allowed URLs. An empty list disables the check.
         *
         * @var list<string>
         */
        public readonly mixed $whitelist,
        /**
         * @var LicenseeDailyUsage
         */
        public readonly mixed $daily,
    ) {}

    /**
     * @param  LicenseeArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            key: self::string($attributes['key'] ?? null),
            createdAt: self::string($attributes['createdAt'] ?? null),
            name: self::string($attributes['name'] ?? null),
            address: self::string($attributes['address'] ?? null),
            postcode: self::string($attributes['postcode'] ?? null),
            whitelist: self::map($attributes['whitelist'] ?? [], static fn ($item) => self::string($item)),
            daily: self::object($attributes['daily'] ?? null, LicenseeDailyUsage::from(...)),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key,
            'createdAt' => $this->createdAt,
            'name' => $this->name,
            'address' => $this->address,
            'postcode' => $this->postcode,
            'whitelist' => $this->whitelist,
            'daily' => self::export($this->daily),
        ];
    }
}

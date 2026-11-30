<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * LicenseesResponseResult
 *
 * List of licensees
 *
 * @phpstan-import-type LicenseeArray from Licensee
 * @phpstan-type LicenseesResultArray array{licensees: list<LicenseeArray>, hasMore: bool}
 *
 * @implements ResponseContract<LicenseesResultArray>
 */
final class LicenseesResult implements ResponseContract
{
    /** @use ArrayAccessible<LicenseesResultArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var list<Licensee>
         */
        public readonly mixed $licensees,
        /**
         * Returns true if there are more licensees listed after the maximum number of results as implied by `limit`
         *
         * @var bool
         */
        public readonly mixed $hasMore,
    ) {}

    /**
     * @param  LicenseesResultArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            licensees: self::map($attributes['licensees'] ?? [], static fn ($item) => self::object($item, Licensee::from(...))),
            hasMore: $attributes['hasMore'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'licensees' => self::exportList($this->licensees),
            'hasMore' => $this->hasMore,
        ];
    }
}

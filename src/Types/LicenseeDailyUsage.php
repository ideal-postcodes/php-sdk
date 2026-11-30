<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * LicenseeDaily
 *
 * @phpstan-type LicenseeDailyUsageArray array{limit: int|null, count: int, updatedAt: string}
 *
 * @implements ResponseContract<LicenseeDailyUsageArray>
 */
final class LicenseeDailyUsage implements ResponseContract
{
    /** @use ArrayAccessible<LicenseeDailyUsageArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * The maximum number of lookups this licensee can perform in a day. `null` indicates the limit is not active
         *
         * @var int|null
         */
        public readonly mixed $limit,
        /**
         * The number of lookups performed by the licensee on the day represented by `licensees.daily.updatedAt`
         *
         * @var int
         */
        public readonly mixed $count,
        /**
         * The timestamp when the limit was last used.
         *
         * @var string
         */
        public readonly mixed $updatedAt,
    ) {}

    /**
     * @param  LicenseeDailyUsageArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            limit: self::int($attributes['limit'] ?? null),
            count: self::int($attributes['count'] ?? null),
            updatedAt: self::string($attributes['updatedAt'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'limit' => $this->limit,
            'count' => $this->count,
            'updatedAt' => $this->updatedAt,
        ];
    }
}

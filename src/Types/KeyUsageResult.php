<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Key Usage
 *
 * @phpstan-import-type KeyUsageDayArray from KeyUsageDay
 * @phpstan-type KeyUsageResultArray array{start: string, end: string, total: int, dailyCount: list<KeyUsageDayArray>}
 *
 * @implements ResponseContract<KeyUsageResultArray>
 */
final class KeyUsageResult implements ResponseContract
{
    /** @use ArrayAccessible<KeyUsageResultArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Start date in ISO 8601 format.
         *
         * @var string
         */
        public readonly mixed $start,
        /**
         * End date in ISO 8601 format.
         *
         * @var string
         */
        public readonly mixed $end,
        /**
         * Total of paid lookups performed in specified period.
         *
         * @var int
         */
        public readonly mixed $total,
        /**
         * An array of objects representing number of paid lookups made on specific days, ordered by date. Each object contains a `date` attribute, which represents the day and a `count` attribute, which represents the number of paid lookups made on that day.
         *
         * @var list<KeyUsageDay>
         */
        public readonly mixed $dailyCount,
    ) {}

    /**
     * @param  KeyUsageResultArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            start: self::string($attributes['start'] ?? null),
            end: self::string($attributes['end'] ?? null),
            total: self::int($attributes['total'] ?? null),
            dailyCount: self::map($attributes['dailyCount'] ?? [], static fn ($item) => self::object($item, KeyUsageDay::from(...))),
        );
    }

    public function toArray(): array
    {
        return [
            'start' => $this->start,
            'end' => $this->end,
            'total' => $this->total,
            'dailyCount' => self::exportList($this->dailyCount),
        ];
    }
}

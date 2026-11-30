<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * KeyUsageResultDailyCountItem
 *
 * @phpstan-type KeyUsageDayArray array{date: string, count: int}
 *
 * @implements ResponseContract<KeyUsageDayArray>
 */
final class KeyUsageDay implements ResponseContract
{
    /** @use ArrayAccessible<KeyUsageDayArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var string
         */
        public readonly mixed $date,
        /**
         * @var int
         */
        public readonly mixed $count,
    ) {}

    /**
     * @param  KeyUsageDayArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            date: self::string($attributes['date'] ?? null),
            count: self::int($attributes['count'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'date' => $this->date,
            'count' => $this->count,
        ];
    }
}

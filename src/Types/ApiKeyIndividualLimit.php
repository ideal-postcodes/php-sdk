<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * API Key Individual Limit
 *
 * @phpstan-type ApiKeyIndividualLimitArray array{limit: int|null}
 *
 * @implements ResponseContract<ApiKeyIndividualLimitArray>
 */
final class ApiKeyIndividualLimit implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyIndividualLimitArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * `number` or `null` Limit set on the number of lookups that can be performed from a single IP address. `null` means the limit is currently disabled.
         *
         * @var int|null
         */
        public readonly mixed $limit,
    ) {}

    /**
     * @param  ApiKeyIndividualLimitArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            limit: self::int($attributes['limit'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'limit' => $this->limit,
        ];
    }
}

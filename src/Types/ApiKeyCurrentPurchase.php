<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * API Key Batch Purchase
 *
 * @phpstan-type ApiKeyCurrentPurchaseArray array{expires: string|null, purchased: int, consumed: int}
 *
 * @implements ResponseContract<ApiKeyCurrentPurchaseArray>
 */
final class ApiKeyCurrentPurchase implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyCurrentPurchaseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * `string` or `null` The date when this purchase will expire in simplified extended ISO format (ISO 8601). This is typically 365 days from the time of first use. This field will be `null` if the purchase has not yet been used.
         *
         * @var string|null
         */
        public readonly mixed $expires,
        /**
         * Number of procured lookups from this purchase.
         *
         * @var int
         */
        public readonly mixed $purchased,
        /**
         * Number of consumed lookups off this purchase.
         *
         * @var int
         */
        public readonly mixed $consumed,
    ) {}

    /**
     * @param  ApiKeyCurrentPurchaseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            expires: self::string($attributes['expires'] ?? null),
            purchased: self::int($attributes['purchased'] ?? null),
            consumed: self::int($attributes['consumed'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'expires' => $this->expires,
            'purchased' => $this->purchased,
            'consumed' => $this->consumed,
        ];
    }
}

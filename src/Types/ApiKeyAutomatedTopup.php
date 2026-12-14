<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * API Key Automated Topup
 *
 * Automated top-up status
 *
 * @phpstan-type ApiKeyAutomatedTopupArray array{enabled: bool}
 *
 * @implements ResponseContract<ApiKeyAutomatedTopupArray>
 */
final class ApiKeyAutomatedTopup implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyAutomatedTopupArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Indicates whether automated top-ups are enabled
         *
         * @var bool
         */
        public readonly mixed $enabled,
    ) {}

    /**
     * @param  ApiKeyAutomatedTopupArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            enabled: $attributes['enabled'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'enabled' => $this->enabled,
        ];
    }
}

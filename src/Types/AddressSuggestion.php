<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Address Suggestion
 *
 * Represents an address suggestion for any address in the world
 *
 * @phpstan-type AddressSuggestionArray array{id: string, suggestion: string, urls: array<string, mixed>}
 *
 * @implements ResponseContract<AddressSuggestionArray>
 */
final class AddressSuggestion implements ResponseContract
{
    /** @use ArrayAccessible<AddressSuggestionArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Address Suggestion to be displayed to the user
         *
         * @var string
         */
        public readonly mixed $suggestion,
        /**
         * Always an empty object (`{}`). Retrieve the full address with `id`
         *
         * @var array<string, mixed>
         */
        public readonly mixed $urls,
    ) {}

    /**
     * @param  AddressSuggestionArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            suggestion: self::string($attributes['suggestion'] ?? null),
            urls: $attributes['urls'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'suggestion' => $this->suggestion,
            'urls' => $this->urls,
        ];
    }
}

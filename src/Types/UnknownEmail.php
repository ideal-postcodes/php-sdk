<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Unknown Email Object
 *
 * @phpstan-type UnknownEmailArray array{result: 'unknown', deliverable: null|null, disposable: null|null, free: null|null, role: null|null, catchall: null|null, suggestions: list<string>}
 *
 * @implements ResponseContract<UnknownEmailArray>
 */
final class UnknownEmail implements ResponseContract
{
    /** @use ArrayAccessible<UnknownEmailArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * `unknown`: the address could not be checked. Every other field is null and `suggestions` is empty
         *
         * @var 'unknown'
         */
        public readonly mixed $result,
        /**
         * Deliverability is not known
         *
         * @var null
         */
        public readonly mixed $deliverable,
        /**
         * Disposability is not known
         *
         * @var null
         */
        public readonly mixed $disposable,
        /**
         * Free email provider is not known
         *
         * @var null
         */
        public readonly mixed $free,
        /**
         * Role is not known
         *
         * @var null
         */
        public readonly mixed $role,
        /**
         * Catch-all status is not known
         *
         * @var null
         */
        public readonly mixed $catchall,
        /**
         * Suggestions will be empty
         *
         * @var list<string>
         */
        public readonly mixed $suggestions,
    ) {}

    /**
     * @param  UnknownEmailArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: $attributes['result'] ?? null,
            deliverable: $attributes['deliverable'] ?? null,
            disposable: $attributes['disposable'] ?? null,
            free: $attributes['free'] ?? null,
            role: $attributes['role'] ?? null,
            catchall: $attributes['catchall'] ?? null,
            suggestions: self::map($attributes['suggestions'] ?? [], static fn ($item) => self::string($item)),
        );
    }

    public function toArray(): array
    {
        return [
            'result' => $this->result,
            'deliverable' => $this->deliverable,
            'disposable' => $this->disposable,
            'free' => $this->free,
            'role' => $this->role,
            'catchall' => $this->catchall,
            'suggestions' => $this->suggestions,
        ];
    }
}

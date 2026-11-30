<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * DeleteLicenseeResponseResult
 *
 * @phpstan-type DeletedLicenseeArray array{deleted: int}
 *
 * @implements ResponseContract<DeletedLicenseeArray>
 */
final class DeletedLicensee implements ResponseContract
{
    /** @use ArrayAccessible<DeletedLicenseeArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var int
         */
        public readonly mixed $deleted,
    ) {}

    /**
     * @param  DeletedLicenseeArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            deleted: self::int($attributes['deleted'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'deleted' => $this->deleted,
        ];
    }
}

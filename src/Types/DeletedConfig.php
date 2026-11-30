<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * DeleteConfigResponseResult
 *
 * @phpstan-type DeletedConfigArray array{deleted: int}
 *
 * @implements ResponseContract<DeletedConfigArray>
 */
final class DeletedConfig implements ResponseContract
{
    /** @use ArrayAccessible<DeletedConfigArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var int
         */
        public readonly mixed $deleted,
    ) {}

    /**
     * @param  DeletedConfigArray  $attributes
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

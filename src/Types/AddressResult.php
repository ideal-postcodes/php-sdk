<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * AddressResponseResult
 *
 * @phpstan-import-type AddressListItemArray from AddressListItem
 * @phpstan-type AddressResultArray array{hits: list<AddressListItemArray>, total: int, limit: int, page: int}
 *
 * @implements ResponseContract<AddressResultArray>
 */
final class AddressResult implements ResponseContract
{
    /** @use ArrayAccessible<AddressResultArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * List of matching addresses
         *
         * @var list<AddressListItem>
         */
        public readonly mixed $hits,
        /**
         * @var int
         */
        public readonly mixed $total,
        /**
         * @var int
         */
        public readonly mixed $limit,
        /**
         * @var int
         */
        public readonly mixed $page,
    ) {}

    /**
     * @param  AddressResultArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            hits: self::map($attributes['hits'] ?? [], static fn ($item) => self::object($item, AddressListItem::from(...))),
            total: self::int($attributes['total'] ?? null),
            limit: self::int($attributes['limit'] ?? null),
            page: self::int($attributes['page'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'hits' => self::exportList($this->hits),
            'total' => $this->total,
            'limit' => $this->limit,
            'page' => $this->page,
        ];
    }
}

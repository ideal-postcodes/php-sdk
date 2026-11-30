<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\AddressListItem;

/**
 * Postcode Response
 *
 * @phpstan-import-type AddressListItemArray from AddressListItem
 * @phpstan-type PostcodeResponseArray array{result: list<AddressListItemArray>, code: 2000, message: 'Success', page: int, limit: int, total: int}
 *
 * @implements ResponseContract<PostcodeResponseArray>
 */
final class PostcodeResponse implements ResponseContract
{
    /** @use ArrayAccessible<PostcodeResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * All addresses listed at the postcode.
         *
         * @var list<AddressListItem>
         */
        public readonly mixed $result,
        /**
         * @var 2000
         */
        public readonly mixed $code,
        /**
         * @var 'Success'
         */
        public readonly mixed $message,
        /**
         * @var int
         */
        public readonly mixed $page,
        /**
         * @var int
         */
        public readonly mixed $limit,
        /**
         * @var int
         */
        public readonly mixed $total,
    ) {}

    /**
     * @param  PostcodeResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::map($attributes['result'] ?? [], static fn ($item) => self::object($item, AddressListItem::from(...))),
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
            page: self::int($attributes['page'] ?? null),
            limit: self::int($attributes['limit'] ?? null),
            total: self::int($attributes['total'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'result' => self::exportList($this->result),
            'code' => $this->code,
            'message' => $this->message,
            'page' => $this->page,
            'limit' => $this->limit,
            'total' => $this->total,
        ];
    }
}

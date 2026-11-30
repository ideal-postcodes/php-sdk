<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\AddressResult;

/**
 * Address Search Response
 *
 * @phpstan-import-type AddressResultArray from AddressResult
 * @phpstan-type AddressResponseArray array{code: 2000, message: 'Success', result: AddressResultArray}
 *
 * @implements ResponseContract<AddressResponseArray>
 */
final class AddressResponse implements ResponseContract
{
    /** @use ArrayAccessible<AddressResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var 2000
         */
        public readonly mixed $code,
        /**
         * @var 'Success'
         */
        public readonly mixed $message,
        /**
         * @var AddressResult
         */
        public readonly mixed $result,
    ) {}

    /**
     * @param  AddressResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
            result: self::object($attributes['result'] ?? null, AddressResult::from(...)),
        );
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'message' => $this->message,
            'result' => self::export($this->result),
        ];
    }
}

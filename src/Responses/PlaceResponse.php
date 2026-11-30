<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\PlaceResult;

/**
 * Place Search Response
 *
 * @phpstan-import-type PlaceResultArray from PlaceResult
 * @phpstan-type PlaceResponseArray array{code: 2000, message: 'Success', result: PlaceResultArray}
 *
 * @implements ResponseContract<PlaceResponseArray>
 */
final class PlaceResponse implements ResponseContract
{
    /** @use ArrayAccessible<PlaceResponseArray> */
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
         * @var PlaceResult
         */
        public readonly mixed $result,
    ) {}

    /**
     * @param  PlaceResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
            result: self::object($attributes['result'] ?? null, PlaceResult::from(...)),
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

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\Place;

/**
 * Place Resolution Response
 *
 * @phpstan-import-type PlaceArray from Place
 * @phpstan-type ResolvePlaceResponseArray array{code: 2000, message: 'Success', result: PlaceArray}
 *
 * @implements ResponseContract<ResolvePlaceResponseArray>
 */
final class ResolvePlaceResponse implements ResponseContract
{
    /** @use ArrayAccessible<ResolvePlaceResponseArray> */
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
         * A geographical place: an administrative division, capital or seat of administration city drawn from GeoNames. `GET /places` returns a suggestion for each match and `GET /places/{place}` resolves a suggestion id to the full place. `native` holds the underlying GeoNames record.
         *
         * @var Place
         */
        public readonly mixed $result,
    ) {}

    /**
     * @param  ResolvePlaceResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
            result: self::object($attributes['result'] ?? null, Place::from(...)),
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

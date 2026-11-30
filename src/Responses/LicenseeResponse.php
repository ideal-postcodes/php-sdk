<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\Licensee;

/**
 * Licensee Response
 *
 * @phpstan-import-type LicenseeArray from Licensee
 * @phpstan-type LicenseeResponseArray array{result: LicenseeArray, code: 2000, message: 'Success'}
 *
 * @implements ResponseContract<LicenseeResponseArray>
 */
final class LicenseeResponse implements ResponseContract
{
    /** @use ArrayAccessible<LicenseeResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Licensee
         *
         * @var Licensee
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
    ) {}

    /**
     * @param  LicenseeResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, Licensee::from(...)),
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'result' => self::export($this->result),
            'code' => $this->code,
            'message' => $this->message,
        ];
    }
}

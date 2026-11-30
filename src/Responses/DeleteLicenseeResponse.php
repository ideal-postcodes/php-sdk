<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\DeletedLicensee;

/**
 * Licensee Delete Response
 *
 * @phpstan-import-type DeletedLicenseeArray from DeletedLicensee
 * @phpstan-type DeleteLicenseeResponseArray array{result: DeletedLicenseeArray, code: 2000, message: 'Success'}
 *
 * @implements ResponseContract<DeleteLicenseeResponseArray>
 */
final class DeleteLicenseeResponse implements ResponseContract
{
    /** @use ArrayAccessible<DeleteLicenseeResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var DeletedLicensee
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
     * @param  DeleteLicenseeResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, DeletedLicensee::from(...)),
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

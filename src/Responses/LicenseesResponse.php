<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\LicenseesResult;

/**
 * Licensee List Response
 *
 * @phpstan-import-type LicenseesResultArray from LicenseesResult
 * @phpstan-type LicenseesResponseArray array{result: LicenseesResultArray, message: 'Success', code: 2000}
 *
 * @implements ResponseContract<LicenseesResponseArray>
 */
final class LicenseesResponse implements ResponseContract
{
    /** @use ArrayAccessible<LicenseesResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * List of licensees
         *
         * @var LicenseesResult
         */
        public readonly mixed $result,
        /**
         * @var 'Success'
         */
        public readonly mixed $message,
        /**
         * @var 2000
         */
        public readonly mixed $code,
    ) {}

    /**
     * @param  LicenseesResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, LicenseesResult::from(...)),
            message: $attributes['message'] ?? null,
            code: $attributes['code'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'result' => self::export($this->result),
            'message' => $this->message,
            'code' => $this->code,
        ];
    }
}

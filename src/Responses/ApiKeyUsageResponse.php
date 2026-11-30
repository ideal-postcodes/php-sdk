<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\KeyUsageResult;

/**
 * Key Usage Response
 *
 * @phpstan-import-type KeyUsageResultArray from KeyUsageResult
 * @phpstan-type ApiKeyUsageResponseArray array{result: KeyUsageResultArray, code: 2000, message: 'Success'}
 *
 * @implements ResponseContract<ApiKeyUsageResponseArray>
 */
final class ApiKeyUsageResponse implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyUsageResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Key Usage
         *
         * @var KeyUsageResult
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
     * @param  ApiKeyUsageResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, KeyUsageResult::from(...)),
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

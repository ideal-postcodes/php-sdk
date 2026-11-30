<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\ApiKey;

/**
 * API Key Response
 *
 * @phpstan-import-type ApiKeyArray from ApiKey
 * @phpstan-type ApiKeyResponseArray array{result: ApiKeyArray, message: 'Success', code: 2000}
 *
 * @implements ResponseContract<ApiKeyResponseArray>
 */
final class ApiKeyResponse implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Key
         *
         * @var ApiKey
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
     * @param  ApiKeyResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, ApiKey::from(...)),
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

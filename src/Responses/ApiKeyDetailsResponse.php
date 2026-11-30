<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\ApiKeyDetails;

/**
 * API Key Details Response
 *
 * @phpstan-import-type ApiKeyDetailsArray from ApiKeyDetails
 * @phpstan-type ApiKeyDetailsResponseArray array{result: ApiKeyDetailsArray, code: 2000, message: 'Success'}
 *
 * @implements ResponseContract<ApiKeyDetailsResponseArray>
 */
final class ApiKeyDetailsResponse implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyDetailsResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * API Key Details
         *
         * @var ApiKeyDetails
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
     * @param  ApiKeyDetailsResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, ApiKeyDetails::from(...)),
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

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\ConfigsResult;

/**
 * Config List Response
 *
 * @phpstan-import-type ConfigsResultArray from ConfigsResult
 * @phpstan-type ConfigsResponseArray array{result: ConfigsResultArray, message: 'Success', code: 2000}
 *
 * @implements ResponseContract<ConfigsResponseArray>
 */
final class ConfigsResponse implements ResponseContract
{
    /** @use ArrayAccessible<ConfigsResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * List of configurations
         *
         * @var ConfigsResult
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
     * @param  ConfigsResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, ConfigsResult::from(...)),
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

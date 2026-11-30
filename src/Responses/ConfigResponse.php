<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\Config;

/**
 * Config Response
 *
 * @phpstan-import-type ConfigArray from Config
 * @phpstan-type ConfigResponseArray array{result: ConfigArray, code: 2000, message: 'Success'}
 *
 * @implements ResponseContract<ConfigResponseArray>
 */
final class ConfigResponse implements ResponseContract
{
    /** @use ArrayAccessible<ConfigResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Config Object
         *
         * @var Config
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
     * @param  ConfigResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, Config::from(...)),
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

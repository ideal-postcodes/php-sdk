<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\DeletedConfig;

/**
 * Config Delete Response
 *
 * @phpstan-import-type DeletedConfigArray from DeletedConfig
 * @phpstan-type DeleteConfigResponseArray array{result: DeletedConfigArray, code: 2000, message: 'Success'}
 *
 * @implements ResponseContract<DeleteConfigResponseArray>
 */
final class DeleteConfigResponse implements ResponseContract
{
    /** @use ArrayAccessible<DeleteConfigResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var DeletedConfig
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
     * @param  DeleteConfigResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, DeletedConfig::from(...)),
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

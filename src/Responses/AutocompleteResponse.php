<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\AutocompleteResult;

/**
 * Address Autocomplete Response
 *
 * @phpstan-import-type AutocompleteResultArray from AutocompleteResult
 * @phpstan-type AutocompleteResponseArray array{result: AutocompleteResultArray, code: 2000, message: 'Success'}
 *
 * @implements ResponseContract<AutocompleteResponseArray>
 */
final class AutocompleteResponse implements ResponseContract
{
    /** @use ArrayAccessible<AutocompleteResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var AutocompleteResult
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
     * @param  AutocompleteResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: self::object($attributes['result'] ?? null, AutocompleteResult::from(...)),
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

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\GbrCleanseMatch;
use IdealPostcodes\Types\GbrCleanseNoMatch;

/**
 * Address Cleanse Response
 *
 * @phpstan-import-type GbrCleanseMatchArray from GbrCleanseMatch
 * @phpstan-import-type GbrCleanseNoMatchArray from GbrCleanseNoMatch
 * @phpstan-type CleanseResponseArray array{code: 2000, message: 'Success', result: GbrCleanseMatchArray|GbrCleanseNoMatchArray}
 *
 * @implements ResponseContract<CleanseResponseArray>
 */
final class CleanseResponse implements ResponseContract
{
    /** @use ArrayAccessible<CleanseResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var 2000
         */
        public readonly mixed $code,
        /**
         * @var 'Success'
         */
        public readonly mixed $message,
        /**
         * @var GbrCleanseMatch|GbrCleanseNoMatch
         */
        public readonly mixed $result,
    ) {}

    /**
     * @param  CleanseResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
            result: self::object($attributes['result'] ?? null, self::hydrateResult(...)),
        );
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'message' => $this->message,
            'result' => self::export($this->result),
        ];
    }

    /**
     * @param  GbrCleanseMatchArray|GbrCleanseNoMatchArray  $value
     */
    private static function hydrateResult(array $value): GbrCleanseMatch|GbrCleanseNoMatch
    {
        if (self::matches($value, ['match' => [null]], [])) {
            /** @var GbrCleanseNoMatchArray $variant */
            $variant = $value;

            return GbrCleanseNoMatch::from($variant);
        }

        /** @var GbrCleanseMatchArray $variant */
        $variant = $value;

        return GbrCleanseMatch::from($variant);
    }
}

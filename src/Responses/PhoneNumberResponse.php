<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Responses;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;
use IdealPostcodes\Types\InvalidPhoneNumber;
use IdealPostcodes\Types\PhoneNumber;

/**
 * Phone Number Verification Response
 *
 * @phpstan-import-type InvalidPhoneNumberArray from InvalidPhoneNumber
 * @phpstan-import-type PhoneNumberArray from PhoneNumber
 * @phpstan-type PhoneNumberResponseArray array{code: 2000, message: 'Success', result: PhoneNumberArray|InvalidPhoneNumberArray}
 *
 * @implements ResponseContract<PhoneNumberResponseArray>
 */
final class PhoneNumberResponse implements ResponseContract
{
    /** @use ArrayAccessible<PhoneNumberResponseArray> */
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
         * @var PhoneNumber|InvalidPhoneNumber
         */
        public readonly mixed $result,
    ) {}

    /**
     * @param  PhoneNumberResponseArray  $attributes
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
     * @param  PhoneNumberArray|InvalidPhoneNumberArray  $value
     */
    private static function hydrateResult(array $value): PhoneNumber|InvalidPhoneNumber
    {
        if (self::matches($value, ['valid' => [false]], [])) {
            /** @var InvalidPhoneNumberArray $variant */
            $variant = $value;

            return InvalidPhoneNumber::from($variant);
        }

        /** @var PhoneNumberArray $variant */
        $variant = $value;

        return PhoneNumber::from($variant);
    }
}

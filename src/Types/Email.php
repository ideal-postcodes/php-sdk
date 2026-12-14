<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Email Object
 *
 * @phpstan-type EmailArray array{result: 'deliverable'|'not_deliverable', deliverable: bool, disposable: bool, free: bool, role: bool, catchall: bool, suggestions: list<string>}
 *
 * @implements ResponseContract<EmailArray>
 */
final class Email implements ResponseContract
{
    /** @use ArrayAccessible<EmailArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * `not_deliverable` when the address was found not to accept email, otherwise `deliverable`. Agrees with `deliverable`
         *
         * @var 'deliverable'|'not_deliverable'
         */
        public readonly mixed $result,
        /**
         * Returns `true` if the email can be delivered
         *
         * @var bool
         */
        public readonly mixed $deliverable,
        /**
         * Returns `true` if email comes from a disposable email service like temp-mail
         *
         * @var bool
         */
        public readonly mixed $disposable,
        /**
         * Returns `true` if the email originates from a free service like Outlook or Gmail.
         *
         * @var bool
         */
        public readonly mixed $free,
        /**
         * Returns `true` if the address belongs to a role rather than a person, such as `admin`, `support` or `postmaster`
         *
         * @var bool
         */
        public readonly mixed $role,
        /**
         * Returns `true` if this domain accepts all emails regardless of username
         *
         * @var bool
         */
        public readonly mixed $catchall,
        /**
         * Returns an array of suggested email addresses if the email address is not deliverable. The suggested emails are not validated.
         *
         * @var list<string>
         */
        public readonly mixed $suggestions,
    ) {}

    /**
     * @param  EmailArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            result: $attributes['result'] ?? null,
            deliverable: $attributes['deliverable'] ?? null,
            disposable: $attributes['disposable'] ?? null,
            free: $attributes['free'] ?? null,
            role: $attributes['role'] ?? null,
            catchall: $attributes['catchall'] ?? null,
            suggestions: self::map($attributes['suggestions'] ?? [], static fn ($item) => self::string($item)),
        );
    }

    public function toArray(): array
    {
        return [
            'result' => $this->result,
            'deliverable' => $this->deliverable,
            'disposable' => $this->disposable,
            'free' => $this->free,
            'role' => $this->role,
            'catchall' => $this->catchall,
            'suggestions' => $this->suggestions,
        ];
    }
}

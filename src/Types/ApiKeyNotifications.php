<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * API Key Notifications
 *
 * @phpstan-type ApiKeyNotificationsArray array{emails: list<string>, enabled: bool, balance_threshold: int|null, no_balance: bool, limit_reached: bool}
 *
 * @implements ResponseContract<ApiKeyNotificationsArray>
 */
final class ApiKeyNotifications implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyNotificationsArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * A list of email addresses designated by you to receive notifications about this key.
         *
         * @var list<string>
         */
        public readonly mixed $emails,
        /**
         * Indicates whether email notifications are enabled.
         *
         * @var bool
         */
        public readonly mixed $enabled,
        /**
         * Balance threshold that triggers a reminder email. null means disabled.
         *
         * @var int|null
         */
        public readonly mixed $balanceThreshold,
        /**
         * Send notice when balance hits zero.
         *
         * @var bool
         */
        public readonly mixed $noBalance,
        /**
         * Send notice when rate limit is reached.
         *
         * @var bool
         */
        public readonly mixed $limitReached,
    ) {}

    /**
     * @param  ApiKeyNotificationsArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            emails: self::map($attributes['emails'] ?? [], static fn ($item) => self::string($item)),
            enabled: $attributes['enabled'] ?? null,
            balanceThreshold: self::int($attributes['balance_threshold'] ?? null),
            noBalance: $attributes['no_balance'] ?? null,
            limitReached: $attributes['limit_reached'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'emails' => $this->emails,
            'enabled' => $this->enabled,
            'balance_threshold' => $this->balanceThreshold,
            'no_balance' => $this->noBalance,
            'limit_reached' => $this->limitReached,
        ];
    }
}

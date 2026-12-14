<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * API Key Details
 *
 * @phpstan-import-type ApiKeyAutomatedTopupArray from ApiKeyAutomatedTopup
 * @phpstan-import-type ApiKeyCurrentPurchaseArray from ApiKeyCurrentPurchase
 * @phpstan-import-type ApiKeyDailyLimitArray from ApiKeyDailyLimit
 * @phpstan-import-type ApiKeyDatasetsArray from ApiKeyDatasets
 * @phpstan-import-type ApiKeyIndividualLimitArray from ApiKeyIndividualLimit
 * @phpstan-import-type ApiKeyMonthlyLimitArray from ApiKeyMonthlyLimit
 * @phpstan-import-type ApiKeyNotificationsArray from ApiKeyNotifications
 * @phpstan-import-type AvailableContextArray from AvailableContext
 * @phpstan-type ApiKeyDetailsArray array{name: string, contexts: list<AvailableContextArray>, lookups_remaining: int, daily_limit: ApiKeyDailyLimitArray, monthly_limit: ApiKeyMonthlyLimitArray, individual_limit: ApiKeyIndividualLimitArray, allowed_urls: list<string>, redact_days: int, notifications: ApiKeyNotificationsArray, datasets: ApiKeyDatasetsArray, automated_topups: ApiKeyAutomatedTopupArray, current_purchases: list<ApiKeyCurrentPurchaseArray>, ip_forwarding: bool, premier_support: bool}
 *
 * @implements ResponseContract<ApiKeyDetailsArray>
 */
final class ApiKeyDetails implements ResponseContract
{
    /** @use ArrayAccessible<ApiKeyDetailsArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * A name for the key
         *
         * @var string
         */
        public readonly mixed $name,
        /**
         * A list of available contexts for a key
         *
         * @var list<AvailableContext>
         */
        public readonly mixed $contexts,
        /**
         * @var int
         */
        public readonly mixed $lookupsRemaining,
        /**
         * API Key Daily Limit
         *
         * @var ApiKeyDailyLimit
         */
        public readonly mixed $dailyLimit,
        /**
         * API Key Monthly Limit
         *
         * @var ApiKeyMonthlyLimit
         */
        public readonly mixed $monthlyLimit,
        /**
         * API Key Individual Limit
         *
         * @var ApiKeyIndividualLimit
         */
        public readonly mixed $individualLimit,
        /**
         * A list of allowed URLs. An empty list disables the check.
         *
         * @var list<string>
         */
        public readonly mixed $allowedUrls,
        /**
         * Number of days to preserve personal data stored in your key usage history. Set to 0 to prevent personal data storage
         *
         * @var int
         */
        public readonly mixed $redactDays,
        /**
         * API Key Notifications
         *
         * @var ApiKeyNotifications
         */
        public readonly mixed $notifications,
        /**
         * Indicates which datasets are available and added by default to the address responses
         *
         * @var ApiKeyDatasets
         */
        public readonly mixed $datasets,
        /**
         * Automated top-up status
         *
         * @var ApiKeyAutomatedTopup
         */
        public readonly mixed $automatedTopups,
        /**
         * Current balance purchases attached to key.
         *
         * @var list<ApiKeyCurrentPurchase>
         */
        public readonly mixed $currentPurchases,
        /**
         * Accept IP addresses forwarded in the `IDPC-Source-IP` header
         *
         * @var bool
         */
        public readonly mixed $ipForwarding,
        /**
         * Whether the key is enrolled in the premier support programme and monitored closely by our devops team. Read-only; managed by our team.
         *
         * @var bool
         */
        public readonly mixed $premierSupport,
    ) {}

    /**
     * @param  ApiKeyDetailsArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            name: self::string($attributes['name'] ?? null),
            contexts: self::map($attributes['contexts'] ?? [], static fn ($item) => self::object($item, AvailableContext::from(...))),
            lookupsRemaining: self::int($attributes['lookups_remaining'] ?? null),
            dailyLimit: self::object($attributes['daily_limit'] ?? null, ApiKeyDailyLimit::from(...)),
            monthlyLimit: self::object($attributes['monthly_limit'] ?? null, ApiKeyMonthlyLimit::from(...)),
            individualLimit: self::object($attributes['individual_limit'] ?? null, ApiKeyIndividualLimit::from(...)),
            allowedUrls: self::map($attributes['allowed_urls'] ?? [], static fn ($item) => self::string($item)),
            redactDays: self::int($attributes['redact_days'] ?? null),
            notifications: self::object($attributes['notifications'] ?? null, ApiKeyNotifications::from(...)),
            datasets: self::object($attributes['datasets'] ?? null, ApiKeyDatasets::from(...)),
            automatedTopups: self::object($attributes['automated_topups'] ?? null, ApiKeyAutomatedTopup::from(...)),
            currentPurchases: self::map($attributes['current_purchases'] ?? [], static fn ($item) => self::object($item, ApiKeyCurrentPurchase::from(...))),
            ipForwarding: $attributes['ip_forwarding'] ?? null,
            premierSupport: $attributes['premier_support'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'contexts' => self::exportList($this->contexts),
            'lookups_remaining' => $this->lookupsRemaining,
            'daily_limit' => self::export($this->dailyLimit),
            'monthly_limit' => self::export($this->monthlyLimit),
            'individual_limit' => self::export($this->individualLimit),
            'allowed_urls' => $this->allowedUrls,
            'redact_days' => $this->redactDays,
            'notifications' => self::export($this->notifications),
            'datasets' => self::export($this->datasets),
            'automated_topups' => self::export($this->automatedTopups),
            'current_purchases' => self::exportList($this->currentPurchases),
            'ip_forwarding' => $this->ipForwarding,
            'premier_support' => $this->premierSupport,
        ];
    }
}

<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * ConfigsResponseResult
 *
 * List of configurations
 *
 * @phpstan-import-type ConfigArray from Config
 * @phpstan-type ConfigsResultArray array{configs: list<ConfigArray>}
 *
 * @implements ResponseContract<ConfigsResultArray>
 */
final class ConfigsResult implements ResponseContract
{
    /** @use ArrayAccessible<ConfigsResultArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var list<Config>
         */
        public readonly mixed $configs,
    ) {}

    /**
     * @param  ConfigsResultArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            configs: self::map($attributes['configs'] ?? [], static fn ($item) => self::object($item, Config::from(...))),
        );
    }

    public function toArray(): array
    {
        return [
            'configs' => self::exportList($this->configs),
        ];
    }
}

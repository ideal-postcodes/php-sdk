<?php

declare(strict_types=1);

use IdealPostcodes\IdealPostcodes;

require __DIR__.'/../vendor/autoload.php';

$client = IdealPostcodes::client('ak_test', getenv('IDPC_MANAGEMENT_KEY') ?: null);

$response = $client->listConfigs('ak_test');

foreach ($response->result->configs as $config) {
    echo $config->name, ' updated ', $config->updatedAt, PHP_EOL;
}

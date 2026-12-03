<?php

declare(strict_types=1);

use IdealPostcodes\IdealPostcodes;

require __DIR__.'/../vendor/autoload.php';

$client = IdealPostcodes::client('ak_test', getenv('IDPC_MANAGEMENT_KEY') ?: null);

$response = $client->regenerateLicenseeKey('ak_test', 'YOUR_LICENSEE_ID');

echo 'New licensee key: ', $response->result->key, PHP_EOL;

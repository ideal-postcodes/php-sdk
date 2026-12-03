<?php

declare(strict_types=1);

use IdealPostcodes\IdealPostcodes;

require __DIR__.'/../vendor/autoload.php';

$client = IdealPostcodes::client('ak_test', getenv('IDPC_MANAGEMENT_KEY') ?: null);

$response = $client->deleteConfig('ak_test', 'woocommerce');

echo 'Deleted: ', $response->result->deleted, PHP_EOL;

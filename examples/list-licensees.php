<?php

declare(strict_types=1);

use IdealPostcodes\IdealPostcodes;

require __DIR__.'/../vendor/autoload.php';

$client = IdealPostcodes::client('ak_test', getenv('IDPC_MANAGEMENT_KEY') ?: null);

$response = $client->listLicensees('ak_test', ['limit' => 10]);

foreach ($response->result->licensees as $licensee) {
    echo $licensee->id, ': ', $licensee->name, ' (', $licensee->key, ')', PHP_EOL;
}

echo 'More pages: ', var_export($response->result->hasMore, true), PHP_EOL;

<?php

declare(strict_types=1);

namespace IdealPostcodes\Exceptions;

use Http\Discovery\Exception as DiscoveryException;
use LogicException;

/**
 * Discovery found no PSR-18 client or PSR-17 factory to send requests with.
 * The discovery exception is `getPrevious()`.
 */
final class MissingHttpClient extends LogicException implements IdealPostcodesException
{
    public function __construct(DiscoveryException $exception)
    {
        parent::__construct(
            'No HTTP client found. Install one with `composer require guzzlehttp/guzzle`, '
            .'or pass a PSR-18 client to Factory::withHttpClient(). '.$exception->getMessage(),
            0,
            $exception,
        );
    }
}

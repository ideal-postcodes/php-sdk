<?php

declare(strict_types=1);

namespace IdealPostcodes\Exceptions;

use InvalidArgumentException;

/**
 * A client was created with no API key, or an empty one.
 */
final class MissingApiKey extends InvalidArgumentException implements IdealPostcodesException
{
    public function __construct()
    {
        parent::__construct('An API key is required. Pass it to IdealPostcodes::client() or Factory::withApiKey().');
    }
}

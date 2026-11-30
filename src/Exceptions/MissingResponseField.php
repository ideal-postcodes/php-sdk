<?php

declare(strict_types=1);

namespace IdealPostcodes\Exceptions;

use UnexpectedValueException;

/**
 * @deprecated Never thrown: a missing field hydrates as null. Kept so existing catch blocks still resolve.
 */
final class MissingResponseField extends UnexpectedValueException implements IdealPostcodesException
{
    /**
     * @param  class-string  $type
     */
    public function __construct(public readonly string $type, public readonly string $field)
    {
        parent::__construct("The API response has no `$field` field, which $type requires.");
    }
}

<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid\Exceptions;

use InvalidArgumentException;

/**
 * Raised when a value is not a UUID, or is not one of the version of the type that reads it.
 */
final class InvalidUuid extends InvalidArgumentException
{
    public function __construct(public readonly string $value)
    {
        $template = 'Value <%s> is not a valid UUID.';

        parent::__construct(message: sprintf($template, addcslashes($value, "\0..\37\177..\377")));
    }
}

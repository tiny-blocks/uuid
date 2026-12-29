<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Models;

use TinyBlocks\Vo\ValueObject;
use TinyBlocks\Vo\ValueObjectBehavior;

final readonly class OrderId implements ValueObject
{
    use ValueObjectBehavior;

    public function __construct(private string $value)
    {
    }

    public function toString(): string
    {
        return $this->value;
    }
}

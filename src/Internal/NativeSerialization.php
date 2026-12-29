<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid\Internal;

trait NativeSerialization
{
    public function __serialize(): array
    {
        return ['value' => $this->value];
    }

    public function __unserialize(array $data): void
    {
        $this->value = static::fromString(value: ($data['value'] ?? ''))->value;
    }
}

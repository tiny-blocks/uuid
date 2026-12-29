<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid\Internal;

use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Vo\ValueObject;
use TinyBlocks\Vo\ValueObjectBehavior;

trait UuidBehavior
{
    use NativeSerialization;
    use ValueObjectBehavior;

    private function __construct(private readonly string $value)
    {
    }

    public static function fromBytes(string $value): static
    {
        return (static::tryFromBytes(value: $value) ?? throw new InvalidUuid(value: $value));
    }

    public static function fromString(string $value): static
    {
        return (static::tryFromString(value: $value) ?? throw new InvalidUuid(value: $value));
    }

    public static function tryFromBytes(string $value): ?static
    {
        return static::tryFromString(value: CanonicalText::ofBytes(bytes: $value));
    }

    public static function tryFromString(string $value): ?static
    {
        $isCanonical = preg_match(self::PATTERN, $value) === 1;
        $canonical = $isCanonical ? $value : CanonicalText::ofAlternativeForm(text: $value);

        return $isCanonical || (!is_null($canonical) && preg_match(self::PATTERN, $canonical) === 1)
            ? new static(value: $canonical)
            : null;
    }

    public function equals(ValueObject $other): bool
    {
        return $other instanceof static && $other->value === $this->value;
    }

    public function toJson(): string
    {
        $template = '"%s"';

        return sprintf($template, $this->value);
    }

    public function toBytes(): string
    {
        return (string)hex2bin(str_replace('-', '', $this->value));
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function jsonSerialize(): string
    {
        return $this->value;
    }
}

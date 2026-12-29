<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

use TinyBlocks\Mapper\ScalarCodec;
use TinyBlocks\Uuid\Internal\UuidBehavior;

/**
 * An identifier of any version, for the places that do not choose which one they receive.
 *
 * <p>It is never equal to an identifier of another type, even with the same text.</p>
 */
#[ScalarCodec(decode: 'fromString', encode: 'toString')]
final readonly class AnyUuid implements Uuid
{
    use UuidBehavior;

    private const string PATTERN = '/\A[\da-f]{8}-[\da-f]{4}-[\da-f]{4}-[\da-f]{4}-[\da-f]{12}\z/';
    private const string RFC_VARIANTS = '89ab';

    /**
     * Creates the AnyUuid whose bits are all one, which sorts after every other.
     *
     * @return AnyUuid The max identifier.
     */
    public static function max(): AnyUuid
    {
        return new AnyUuid(value: 'ffffffff-ffff-ffff-ffff-ffffffffffff');
    }

    /**
     * Creates the AnyUuid whose bits are all zero, which stands for the absence of an identifier.
     *
     * @return AnyUuid The nil identifier.
     */
    public static function nil(): AnyUuid
    {
        return new AnyUuid(value: '00000000-0000-0000-0000-000000000000');
    }

    public function version(): ?Version
    {
        return str_contains(self::RFC_VARIANTS, $this->value[19])
            ? Version::tryFrom((int)hexdec($this->value[14]))
            : null;
    }
}

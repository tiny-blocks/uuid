<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

use Random\RandomException;
use TinyBlocks\Mapper\ScalarCodec;
use TinyBlocks\Uuid\Internal\CanonicalText;
use TinyBlocks\Uuid\Internal\UuidBehavior;

/**
 * A version 4 identifier, made of random bits.
 */
#[ScalarCodec(decode: 'fromString', encode: 'toString')]
final readonly class UuidV4 implements Uuid
{
    use UuidBehavior;

    private const string PATTERN = '/\A[\da-f]{8}-[\da-f]{4}-4[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';

    /**
     * Creates a UuidV4 from 122 random bits.
     *
     * @return UuidV4 The generated identifier.
     * @throws RandomException If the system has no source of random bytes.
     */
    public static function generate(): UuidV4
    {
        return new UuidV4(value: CanonicalText::stampedWith(bytes: random_bytes(16), version: Version::V4));
    }

    public function version(): Version
    {
        return Version::V4;
    }
}

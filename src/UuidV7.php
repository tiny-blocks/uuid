<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

use Random\RandomException;
use TinyBlocks\Mapper\ScalarCodec;
use TinyBlocks\Uuid\Internal\CanonicalText;
use TinyBlocks\Uuid\Internal\Timestamps;
use TinyBlocks\Uuid\Internal\UuidBehavior;

/**
 * A version 7 identifier, which sorts by the moment of its generation.
 */
#[ScalarCodec(decode: 'fromString', encode: 'toString')]
final readonly class UuidV7 implements Uuid
{
    use UuidBehavior;

    private const string PATTERN = '/\A[\da-f]{8}-[\da-f]{4}-7[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';

    /**
     * Creates a UuidV7 from the current time and 62 random bits.
     *
     * <p>Within one execution of PHP, such as a request or the whole life of a worker, each identifier sorts after the
     * one generated before it, even when the clock of the machine moves backward.</p>
     *
     * @return UuidV7 The generated identifier.
     * @throws RandomException If the system has no source of random bytes.
     */
    public static function generate(): UuidV7
    {
        $template = '%s%s';
        $bytes = sprintf($template, Timestamps::unix()->next(), random_bytes(8));

        return new UuidV7(value: CanonicalText::stampedWith(bytes: $bytes, version: Version::V7));
    }

    public function version(): Version
    {
        return Version::V7;
    }
}

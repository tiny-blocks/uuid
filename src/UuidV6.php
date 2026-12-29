<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

use Random\RandomException;
use TinyBlocks\Mapper\ScalarCodec;
use TinyBlocks\Uuid\Internal\CanonicalText;
use TinyBlocks\Uuid\Internal\Timestamps;
use TinyBlocks\Uuid\Internal\UuidBehavior;

/**
 * A version 6 identifier, a version 1 with its time reordered so that it sorts by the moment of its generation.
 */
#[ScalarCodec(decode: 'fromString', encode: 'toString')]
final readonly class UuidV6 implements Uuid
{
    use UuidBehavior;

    private const string PATTERN = '/\A[\da-f]{8}-[\da-f]{4}-6[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';
    private const string MULTICAST_NODE = "\0\0\x01\0\0\0\0\0";

    /**
     * Creates a UuidV6 from the current time and random bits in the place of the clock sequence and of the node.
     *
     * <p>RFC 9562 recommends {@see UuidV7} to the systems that do not already use version 1. Within one execution
     * of PHP, such as a request or the whole life of a worker, each identifier sorts after the one generated before it,
     * even when the clock of the machine moves backward.</p>
     *
     * @return UuidV6 The generated identifier.
     * @throws RandomException If the system has no source of random bytes.
     */
    public static function generate(): UuidV6
    {
        $template = '%s%s';
        $bytes = sprintf($template, Timestamps::gregorian()->next(), (random_bytes(8) | self::MULTICAST_NODE));

        return new UuidV6(value: CanonicalText::stampedWith(bytes: $bytes, version: Version::V6));
    }

    public function version(): Version
    {
        return Version::V6;
    }
}

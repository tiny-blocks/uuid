<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

use TinyBlocks\Mapper\ScalarCodec;
use TinyBlocks\Uuid\Internal\CanonicalText;
use TinyBlocks\Uuid\Internal\UuidBehavior;

/**
 * A version 5 identifier, always the same for the same name and namespace.
 */
#[ScalarCodec(decode: 'fromString', encode: 'toString')]
final readonly class UuidV5 implements Uuid
{
    use UuidBehavior;

    private const string PATTERN = '/\A[\da-f]{8}-[\da-f]{4}-5[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';

    /**
     * Creates a UuidV5 from a name and the namespace where that name is unique.
     *
     * <p>The identifier is a SHA-1 digest of the two. It is not a secret, since whoever knows both can obtain it.</p>
     *
     * @param string $name The name to identify.
     * @param Uuid $namespace The identifier of the namespace.
     * @return UuidV5 The generated identifier.
     */
    public static function generate(string $name, Uuid $namespace): UuidV5
    {
        $template = '%s%s';
        $digest = hash('sha1', sprintf($template, $namespace->toBytes(), $name), true);

        return new UuidV5(value: CanonicalText::stampedWith(bytes: substr($digest, 0, 16), version: Version::V5));
    }

    public function version(): Version
    {
        return Version::V5;
    }
}

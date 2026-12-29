<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

use TinyBlocks\Mapper\ScalarCodec;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\Internal\CanonicalText;
use TinyBlocks\Uuid\Internal\UuidBehavior;

/**
 * A version 8 identifier, whose content the application defines.
 */
#[ScalarCodec(decode: 'fromString', encode: 'toString')]
final readonly class UuidV8 implements Uuid
{
    use UuidBehavior;

    private const string PATTERN = '/\A[\da-f]{8}-[\da-f]{4}-8[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';

    /**
     * Creates a UuidV8 from 16 bytes the application chooses.
     *
     * <p>The 6 bits of the version and of the variant are overwritten. The identifier is only as unique as the other
     * 122 bits.</p>
     *
     * @param string $bytes The 16 bytes of content.
     * @return UuidV8 The generated identifier.
     * @throws InvalidUuid If the length is not 16 bytes.
     */
    public static function generate(string $bytes): UuidV8
    {
        if (strlen($bytes) !== 16) {
            throw new InvalidUuid(value: $bytes);
        }

        return new UuidV8(value: CanonicalText::stampedWith(bytes: $bytes, version: Version::V8));
    }

    public function version(): Version
    {
        return Version::V8;
    }
}

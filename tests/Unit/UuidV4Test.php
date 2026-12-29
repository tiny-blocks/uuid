<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\TestCase;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\UuidV4;
use TinyBlocks\Uuid\Version;

final class UuidV4Test extends TestCase
{
    private const string CANONICAL_FORMAT = '/\A[\da-f]{8}-[\da-f]{4}-4[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';

    public function testGenerateWhenManyThenAllAreDistinct(): void
    {
        /** @Given a number of identifiers to generate */
        $total = 1000;

        /** @When generating them */
        $identifiers = array_map(static fn(): string => UuidV4::generate()->toString(), range(1, $total));

        /** @Then none is repeated */
        self::assertCount($total, array_unique($identifiers));

        /** @And all are version 4 identifiers in the canonical form */
        self::assertSame($identifiers, preg_grep(self::CANONICAL_FORMAT, $identifiers));
    }

    public function testVersionThenGivesTheVersionOfTheType(): void
    {
        /** @Given a version 4 identifier */
        $uuid = UuidV4::fromString(value: '919108f7-52d1-4320-9bac-f847db4148a8');

        /** @When asking for its version */
        $version = $uuid->version();

        /** @Then it is the version of the type */
        self::assertSame(Version::V4, $version);
    }

    public function testFromStringThenExposesTheCanonicalText(): void
    {
        /** @Given the version 4 identifier RFC 9562 gives as an example */
        $value = '919108f7-52d1-4320-9bac-f847db4148a8';

        /** @When an identifier is created from it */
        $uuid = UuidV4::fromString(value: $value);

        /** @Then it exposes the same text */
        self::assertSame($value, $uuid->toString());
    }

    public function testFromStringWhenVersionIsAnotherThenThrowsInvalidUuid(): void
    {
        /** @Given an identifier of another version */
        $value = '017f22e2-79b0-7cc3-98c4-dc0c0c07398f';

        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When creating a UuidV4 from it */
        UuidV4::fromString(value: $value);
    }
}

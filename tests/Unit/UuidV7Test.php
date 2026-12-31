<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\Internal\Timestamps;
use TinyBlocks\Uuid\UuidV7;
use TinyBlocks\Uuid\Version;

final class UuidV7Test extends TestCase
{
    private const string CANONICAL_FORMAT = '/\A[\da-f]{8}-[\da-f]{4}-7[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';

    protected function setUp(): void
    {
        new ReflectionProperty(Timestamps::class, 'unix')->setValue(null, null);
    }

    protected function tearDown(): void
    {
        new ReflectionProperty(Timestamps::class, 'unix')->setValue(null, null);
        ClockMock::release();
    }

    public function testGenerateThenCarriesTheCurrentTime(): void
    {
        /** @Given the millisecond before the generation */
        $before = (int)floor(microtime(true) * 1000);

        /** @When an identifier is generated */
        $uuid = UuidV7::generate();

        /** @Then its first 48 bits are not before that millisecond */
        $milliseconds = hexdec(substr(str_replace('-', '', $uuid->toString()), 0, 12));
        self::assertGreaterThanOrEqual($before, $milliseconds);

        /** @And they are not after the current millisecond */
        self::assertLessThanOrEqual((int)floor(microtime(true) * 1000), $milliseconds);
    }

    public function testVersionThenGivesTheVersionOfTheType(): void
    {
        /** @Given a version 7 identifier */
        $uuid = UuidV7::fromString(value: '017f22e2-79b0-7cc3-98c4-dc0c0c07398f');

        /** @When asking for its version */
        $version = $uuid->version();

        /** @Then it is the version of the type */
        self::assertSame(Version::V7, $version);
    }

    public function testFromStringThenExposesTheCanonicalText(): void
    {
        /** @Given the version 7 identifier RFC 9562 gives as an example */
        $value = '017f22e2-79b0-7cc3-98c4-dc0c0c07398f';

        /** @When an identifier is created from it */
        $uuid = UuidV7::fromString(value: $value);

        /** @Then it exposes the same text */
        self::assertSame($value, $uuid->toString());
    }

    public function testGenerateWhenManyThenEachSortsAfterTheLast(): void
    {
        /** @Given a number of identifiers to generate */
        $total = 1000;

        /** @When generating them */
        $identifiers = array_map(static fn(): string => UuidV7::generate()->toString(), range(1, $total));

        /** @Then they are already in ascending order, without repetition */
        $ordered = array_unique($identifiers);
        sort($ordered);
        self::assertSame($ordered, $identifiers);

        /** @And all are version 7 identifiers in the canonical form */
        self::assertSame($identifiers, preg_grep(self::CANONICAL_FORMAT, $identifiers));
    }

    public function testFromStringWhenVersionIsAnotherThenThrowsInvalidUuid(): void
    {
        /** @Given an identifier of another version */
        $value = '919108f7-52d1-4320-9bac-f847db4148a8';

        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When creating a UuidV7 from it */
        UuidV7::fromString(value: $value);
    }

    public function testGenerateWhenClockIsFrozenThenCarriesTheMicroseconds(): void
    {
        /** @Given a moment half a millisecond after 2022-02-22 19:22:22 UTC */
        ClockMock::freezeAt(seconds: 1_645_557_742, microseconds: 500);

        /** @When an identifier is generated */
        $uuid = UuidV7::generate();

        /** @Then its time is that moment, with the half millisecond */
        self::assertSame('017f22e2-79b0-7800', substr($uuid->toString(), 0, 18));
    }

    public function testGenerateWhenClockMovedBackwardThenKeepsTheAscendingOrder(): void
    {
        /** @Given the last tick was near the end of a block of 4096, far ahead of the clock */
        new ReflectionProperty(Timestamps::class, 'tick')->setValue(Timestamps::unix(), 0x0FFFFFFFFFFFFFE);

        /** @When generating three identifiers */
        $identifiers = array_map(static fn(): string => substr(UuidV7::generate()->toString(), 0, 18), range(1, 3));

        /** @Then each one advances a single tick, into the next block when the current one is over */
        self::assertSame(['0fffffff-ffff-7fff', '10000000-0000-7000', '10000000-0000-7001'], $identifiers);
    }
}

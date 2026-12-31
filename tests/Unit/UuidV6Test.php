<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionProperty;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\Internal\Timestamps;
use TinyBlocks\Uuid\UuidV6;
use TinyBlocks\Uuid\Version;

final class UuidV6Test extends TestCase
{
    private const string CANONICAL_FORMAT = '/\A[\da-f]{8}-[\da-f]{4}-6[\da-f]{3}-[89ab][\da-f]{3}-[\da-f]{12}\z/';

    protected function setUp(): void
    {
        new ReflectionProperty(Timestamps::class, 'gregorian')->setValue(null, null);
    }

    protected function tearDown(): void
    {
        new ReflectionProperty(Timestamps::class, 'gregorian')->setValue(null, null);
        ClockMock::release();
    }

    public function testGenerateThenCarriesTheCurrentTime(): void
    {
        /** @Given the second before the generation */
        $before = time();

        /** @When an identifier is generated */
        $uuid = UuidV6::generate();

        /** @Then its 60 bits of time, in intervals of 100 nanoseconds since 1582-10-15, are not before that second */
        [$high, $middle, $low] = explode('-', $uuid->toString());
        $template = '%s%s%s';
        $ticks = (int)hexdec(sprintf($template, $high, $middle, substr($low, 1)));
        $second = intdiv(($ticks - 0x01B21DD213814000), 10_000_000);
        self::assertGreaterThanOrEqual($before, $second);

        /** @And they are not after the current second */
        self::assertLessThanOrEqual(time(), $second);
    }

    public function testVersionThenGivesTheVersionOfTheType(): void
    {
        /** @Given a version 6 identifier */
        $uuid = UuidV6::fromString(value: '1ec9414c-232a-6b00-b3c8-9f6bdeced846');

        /** @When asking for its version */
        $version = $uuid->version();

        /** @Then it is the version of the type */
        self::assertSame(Version::V6, $version);
    }

    public function testFromStringThenExposesTheCanonicalText(): void
    {
        /** @Given the version 6 identifier RFC 9562 gives as an example */
        $value = '1ec9414c-232a-6b00-b3c8-9f6bdeced846';

        /** @When an identifier is created from it */
        $uuid = UuidV6::fromString(value: $value);

        /** @Then it exposes the same text */
        self::assertSame($value, $uuid->toString());
    }

    public function testGenerateWhenManyThenEachSortsAfterTheLast(): void
    {
        /** @Given a number of identifiers to generate */
        $total = 1000;

        /** @When generating them */
        $identifiers = array_map(static fn(): string => UuidV6::generate()->toString(), range(1, $total));

        /** @Then they are already in ascending order, without repetition */
        $ordered = array_unique($identifiers);
        sort($ordered);
        self::assertSame($ordered, $identifiers);

        /** @And all are version 6 identifiers in the canonical form */
        self::assertSame($identifiers, preg_grep(self::CANONICAL_FORMAT, $identifiers));
    }

    public function testGenerateWhenManyThenNodesAreMulticastAndDistinct(): void
    {
        /** @Given a number of identifiers to generate */
        $total = 100;

        /** @When generating them */
        $nodes = array_map(static fn(): string => substr(UuidV6::generate()->toBytes(), 10), range(1, $total));

        /** @Then no node is repeated */
        self::assertCount($total, array_unique($nodes));

        /** @And every node has the multicast bit, which no network card has */
        $multicast = array_filter($nodes, static fn(string $node): bool => (ord($node[0]) % 2) === 1);
        self::assertSame($nodes, $multicast);

        /** @And the randomness reaches the last byte of the node */
        $endings = array_map(static fn(string $node): string => $node[5], $nodes);
        self::assertGreaterThan(1, count(array_unique($endings)));
    }

    public function testFromStringWhenVersionIsAnotherThenThrowsInvalidUuid(): void
    {
        /** @Given an identifier of another version */
        $value = '017f22e2-79b0-7cc3-98c4-dc0c0c07398f';

        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When creating a UuidV6 from it */
        UuidV6::fromString(value: $value);
    }

    public function testGenerateWhenClockIsFrozenThenCarriesTheMicroseconds(): void
    {
        /** @Given a moment half a millisecond after 2022-02-22 19:22:22 UTC */
        ClockMock::freezeAt(seconds: 1_645_557_742, microseconds: 500);

        /** @When an identifier is generated */
        $uuid = UuidV6::generate();

        /** @Then its time is that moment, with the half millisecond */
        self::assertSame('1ec9414c-232b-6e88', substr($uuid->toString(), 0, 18));
    }

    public function testGenerateWhenClockMovedBackwardThenKeepsTheAscendingOrder(): void
    {
        /** @Given the last tick was near the end of a block of 4096, far ahead of the clock */
        new ReflectionProperty(Timestamps::class, 'tick')->setValue(Timestamps::gregorian(), 0x2FFFFFFFFFFFFFE);

        /** @When generating three identifiers */
        $identifiers = array_map(static fn(): string => substr(UuidV6::generate()->toString(), 0, 18), range(1, 3));

        /** @Then each one advances a single tick, into the next block when the current one is over */
        self::assertSame(['2fffffff-ffff-6fff', '30000000-0000-6000', '30000000-0000-6001'], $identifiers);
    }
}

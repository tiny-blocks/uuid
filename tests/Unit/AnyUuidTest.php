<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Uuid\AnyUuid;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\UuidV7;
use TinyBlocks\Uuid\Version;

final class AnyUuidTest extends TestCase
{
    public function testMaxThenGivesTheMaxIdentifier(): void
    {
        /** @Given the text of the max identifier */
        $expected = 'ffffffff-ffff-ffff-ffff-ffffffffffff';

        /** @When asking for the max identifier */
        $uuid = AnyUuid::max();

        /** @Then it is that text */
        self::assertSame($expected, $uuid->toString());
    }

    public function testNilThenGivesTheNilIdentifier(): void
    {
        /** @Given the text of the nil identifier */
        $expected = '00000000-0000-0000-0000-000000000000';

        /** @When asking for the nil identifier */
        $uuid = AnyUuid::nil();

        /** @Then it is that text */
        self::assertSame($expected, $uuid->toString());
    }

    #[DataProvider('identifiers')]
    public function testVersionThenGivesTheVersionOrNull(string $value, ?Version $expected): void
    {
        /** @Given an identifier */
        $uuid = AnyUuid::fromString(value: $value);

        /** @When asking for its version */
        $version = $uuid->version();

        /** @Then it is the version of RFC 9562, or null when it has none */
        self::assertSame($expected, $version);
    }

    public function testEqualsWhenOtherTypeHasTheSameTextThenReturnsFalse(): void
    {
        /** @Given an identifier of version 7 */
        $uuid = UuidV7::generate();

        /** @And the same text held as an identifier of any version */
        $other = AnyUuid::fromString(value: $uuid->toString());

        /** @When comparing them */
        $areEqual = $other->equals(other: $uuid);

        /** @Then they are not equal */
        self::assertFalse($areEqual);
    }

    public function testFromStringWhenValueIsNotAUuidThenThrowsInvalidUuid(): void
    {
        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When creating an identifier from a text that is not a UUID */
        AnyUuid::fromString(value: 'not-a-valid-uuid');
    }

    public static function identifiers(): array
    {
        return [
            'version 1'            => ['c232ab00-9414-11ec-b3c8-9f6bdeced846', Version::V1],
            'version 2'            => ['000003e8-9414-21ec-b300-9f6bdeced846', Version::V2],
            'version 3'            => ['5df41881-3aed-3515-88a7-2f4a814cf09e', Version::V3],
            'version 4'            => ['919108f7-52d1-4320-9bac-f847db4148a8', Version::V4],
            'version 5'            => ['2ed6657d-e927-568b-95e1-2665a8aea6a2', Version::V5],
            'version 6'            => ['1ec9414c-232a-6b00-b3c8-9f6bdeced846', Version::V6],
            'version 7'            => ['017f22e2-79b0-7cc3-98c4-dc0c0c07398f', Version::V7],
            'version 8'            => ['2489e9ad-2ee2-8e00-8ec9-32d5f69181c0', Version::V8],
            'nil'                  => ['00000000-0000-0000-0000-000000000000', null],
            'max'                  => ['ffffffff-ffff-ffff-ffff-ffffffffffff', null],
            'undefined version'    => ['0190b9a4-7a2c-9000-8000-000000000001', null],
            'variant of NCS'       => ['0190b9a4-7a2c-7000-7000-000000000001', null],
            'variant of Microsoft' => ['0190b9a4-7a2c-7000-c000-000000000001', null]
        ];
    }
}

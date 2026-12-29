<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\UuidV8;
use TinyBlocks\Uuid\Version;

final class UuidV8Test extends TestCase
{
    public function testVersionThenGivesTheVersionOfTheType(): void
    {
        /** @Given a version 8 identifier */
        $uuid = UuidV8::fromString(value: '2489e9ad-2ee2-8e00-8ec9-32d5f69181c0');

        /** @When asking for its version */
        $version = $uuid->version();

        /** @Then it is the version of the type */
        self::assertSame(Version::V8, $version);
    }

    public function testFromStringThenExposesTheCanonicalText(): void
    {
        /** @Given the version 8 identifier RFC 9562 gives as an example */
        $value = '2489e9ad-2ee2-8e00-8ec9-32d5f69181c0';

        /** @When an identifier is created from it */
        $uuid = UuidV8::fromString(value: $value);

        /** @Then it exposes the same text */
        self::assertSame($value, $uuid->toString());
    }

    public function testGenerateThenKeepsTheContentAroundVersionAndVariant(): void
    {
        /** @Given the 16 bytes of content of the example of RFC 9562 */
        $bytes = "\x24\x89\xe9\xad\x2e\xe2\x0e\x00\x0e\xc9\x32\xd5\xf6\x91\x81\xc0";

        /** @When generating an identifier from them */
        $uuid = UuidV8::generate(bytes: $bytes);

        /** @Then only the version and the variant are overwritten */
        self::assertSame('2489e9ad-2ee2-8e00-8ec9-32d5f69181c0', $uuid->toString());
    }

    public function testFromStringWhenVersionIsAnotherThenThrowsInvalidUuid(): void
    {
        /** @Given an identifier of another version */
        $value = '017f22e2-79b0-7cc3-98c4-dc0c0c07398f';

        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When creating a UuidV8 from it */
        UuidV8::fromString(value: $value);
    }

    #[DataProvider('wrongLengths')]
    public function testGenerateWhenLengthIsNotSixteenBytesThenThrowsInvalidUuid(string $bytes): void
    {
        /** @Given content of a length a UUID does not have */
        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When generating an identifier from it */
        UuidV8::generate(bytes: $bytes);
    }

    public static function wrongLengths(): array
    {
        return [
            'fifteen'   => ['fifteen bytes!!'],
            'seventeen' => ['seventeen bytes!!']
        ];
    }
}

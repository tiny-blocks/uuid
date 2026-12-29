<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Test\TinyBlocks\Uuid\Models\OrderId;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\UuidV7;

final class UuidTest extends TestCase
{
    private const string IDENTIFIER = '019e8ba3-5dd3-70c3-8f43-f3dd0224517d';
    private const string IDENTIFIER_BYTES = "\x01\x9e\x8b\xa3\x5d\xd3\x70\xc3\x8f\x43\xf3\xdd\x02\x24\x51\x7d";

    public function testToBytesThenGivesTheSixteenBytes(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @When asking for its bytes */
        $bytes = $uuid->toBytes();

        /** @Then they are the sixteen bytes its digits stand for */
        self::assertSame(self::IDENTIFIER_BYTES, $bytes);
    }

    public function testFromBytesThenExposesTheCanonicalText(): void
    {
        /** @Given the sixteen bytes of an identifier */
        $bytes = self::IDENTIFIER_BYTES;

        /** @When an identifier is created from them */
        $uuid = UuidV7::fromBytes(value: $bytes);

        /** @Then it exposes the canonical text */
        self::assertSame(self::IDENTIFIER, $uuid->toString());
    }

    public function testJsonEncodeThenWritesTheCanonicalText(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @When encoding it with the native function */
        $json = json_encode(['id' => $uuid]);

        /** @Then it is written as its canonical text */
        self::assertSame('{"id":"019e8ba3-5dd3-70c3-8f43-f3dd0224517d"}', $json);
    }

    public function testUnserializeThenGivesAnEqualIdentifier(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @When serializing it and reading it back */
        $restored = unserialize(serialize($uuid));

        /** @Then it is equal to the original */
        self::assertEquals($uuid, $restored);
    }

    public function testEqualsWhenSameIdentifierThenReturnsTrue(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @And the same identifier written in uppercase */
        $other = UuidV7::fromString(value: strtoupper(self::IDENTIFIER));

        /** @When comparing them */
        $areEqual = $uuid->equals(other: $other);

        /** @Then they are equal */
        self::assertTrue($areEqual);
    }

    public function testToJsonThenGivesTheCanonicalTextInQuotes(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @When asking for its JSON */
        $json = $uuid->toJson();

        /** @Then it is the canonical text as a JSON string */
        self::assertSame(json_encode(self::IDENTIFIER), $json);
    }

    public function testHashCodeWhenSameIdentifierThenHashesMatch(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @And another instance of the same identifier */
        $other = UuidV7::fromString(value: self::IDENTIFIER);

        /** @When hashing the first one */
        $hashCode = $uuid->hashCode();

        /** @Then it is the hash of the other one */
        self::assertSame($other->hashCode(), $hashCode);
    }

    public function testEqualsWhenDifferentIdentifierThenReturnsFalse(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @And another identifier of the same version */
        $other = UuidV7::fromString(value: '017f22e2-79b0-7cc3-98c4-dc0c0c07398f');

        /** @When comparing them */
        $areEqual = $uuid->equals(other: $other);

        /** @Then they are not equal */
        self::assertFalse($areEqual);
    }

    #[DataProvider('refusedBytes')]
    public function testTryFromBytesWhenValueIsRefusedThenReturnsNull(string $value): void
    {
        /** @Given bytes that are not the ones of a version 7 UUID */
        /** @When trying to create an identifier from them */
        $uuid = UuidV7::tryFromBytes(value: $value);

        /** @Then there is no identifier */
        self::assertNull($uuid);
    }

    #[DataProvider('refusedTexts')]
    public function testTryFromStringWhenValueIsRefusedThenReturnsNull(string $value): void
    {
        /** @Given a text that is not a version 7 UUID in one of the accepted forms */
        /** @When trying to create an identifier from it */
        $uuid = UuidV7::tryFromString(value: $value);

        /** @Then there is no identifier */
        self::assertNull($uuid);
    }

    public function testFromStringWhenValueIsNotValidThenThrowsInvalidUuid(): void
    {
        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);
        $this->expectExceptionMessage('Value <not-a-valid-uuid> is not a valid UUID.');

        /** @When creating an identifier from a text that is not a UUID */
        UuidV7::fromString(value: 'not-a-valid-uuid');
    }

    #[DataProvider('changedSerializations')]
    public function testUnserializeWhenValueWasChangedThenThrowsInvalidUuid(string $serialized): void
    {
        /** @Given the serialized form of an identifier, with a content that is not a version 7 UUID */
        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When reading it back */
        unserialize($serialized);
    }

    #[DataProvider('writtenForms')]
    public function testFromStringWhenFormIsAcceptedThenExposesTheCanonicalText(string $value): void
    {
        /** @Given a UUID written in one of the accepted forms */
        /** @When an identifier is created from it */
        $uuid = UuidV7::fromString(value: $value);

        /** @Then it exposes the canonical text */
        self::assertSame(self::IDENTIFIER, $uuid->toString());
    }

    public function testEqualsWhenOtherValueObjectHasTheSameTextThenReturnsFalse(): void
    {
        /** @Given an identifier */
        $uuid = UuidV7::fromString(value: self::IDENTIFIER);

        /** @And a value object of another class holding the same text */
        $other = new OrderId(value: self::IDENTIFIER);

        /** @When comparing them */
        $areEqual = $uuid->equals(other: $other);

        /** @Then they are not equal */
        self::assertFalse($areEqual);
    }

    public function testFromBytesWhenLengthIsWrongThenExceptionKeepsTheReceivedBytes(): void
    {
        /** @Given fewer bytes than a UUID has */
        $value = "\x01\x9e";

        try {
            /** @When creating an identifier from them */
            UuidV7::fromBytes(value: $value);
            self::fail('InvalidUuid was expected.');
        } catch (InvalidUuid $exception) {
            /** @Then the exception carries the bytes as they were received */
            self::assertSame($value, $exception->value);
        }
    }

    public function testFromStringWhenValueHasUnprintableBytesThenMessageIsPrintable(): void
    {
        /** @Then an exception whose message escapes the unprintable bytes should be thrown */
        $this->expectException(InvalidUuid::class);
        $this->expectExceptionMessage('Value <a\\000\\033\\n\\177\\377b> is not a valid UUID.');

        /** @When creating an identifier from a text with control characters and an invalid byte */
        UuidV7::fromString(value: "a\0\e\n\x7F\xFFb");
    }

    public static function refusedBytes(): array
    {
        return [
            'none'            => [''],
            'fifteen'         => ["\x01\x9e\x8b\xa3\x5d\xd3\x70\xc3\x8f\x43\xf3\xdd\x02\x24\x51"],
            'seventeen'       => ["\x01\x9e\x8b\xa3\x5d\xd3\x70\xc3\x8f\x43\xf3\xdd\x02\x24\x51\x7d\x00"],
            'another version' => ["\x01\x9e\x8b\xa3\x5d\xd3\x40\xc3\x8f\x43\xf3\xdd\x02\x24\x51\x7d"],
            'canonical text'  => ['019e8ba3-5dd3-70c3-8f43-f3dd0224517d']
        ];
    }

    public static function refusedTexts(): array
    {
        return [
            'nil'                => ['00000000-0000-0000-0000-000000000000'],
            'empty'              => [''],
            'version 4'          => ['f47ac10b-58cc-4372-a567-0e02b2c3d479'],
            'empty group'        => ['0190b9a4-7a2c-7000-8000--000000000001'],
            'text before'        => ['x0190b9a4-7a2c-7000-8000-000000000001'],
            'prefix within'      => ['0190b9a4-uuid:7a2c-7000-8000-000000000001'],
            'trailing break'     => ["0190b9a4-7a2c-7000-8000-000000000001\n"],
            'one digit less'     => ['0190b9a47a2c7000800000000000001'],
            'one digit more'     => ['0190b9a47a2c700080000000000000001'],
            'another variant'    => ['0190b9a4-7a2c-7000-c000-000000000001'],
            'open brace only'    => ['{0190b9a4-7a2c-7000-8000-000000000001'],
            'close brace only'   => ['0190b9a4-7a2c-7000-8000-000000000001}'],
            'digit out of base'  => ['0190b9a4-7a2c-7000-8000-00000000000g'],
            'break after digits' => ["0190b9a47a2c70008000000000000001\n"]
        ];
    }

    public static function writtenForms(): array
    {
        return [
            'urn'             => ['urn:uuid:019e8ba3-5dd3-70c3-8f43-f3dd0224517d'],
            'braces'          => ['{019e8ba3-5dd3-70c3-8f43-f3dd0224517d}'],
            'canonical'       => ['019e8ba3-5dd3-70c3-8f43-f3dd0224517d'],
            'uppercase'       => ['019E8BA3-5DD3-70C3-8F43-F3DD0224517D'],
            'uppercase urn'   => ['URN:UUID:019E8BA3-5DD3-70C3-8F43-F3DD0224517D'],
            'without hyphens' => ['019e8ba35dd370c38f43f3dd0224517d']
        ];
    }

    public static function changedSerializations(): array
    {
        return [
            'without value'   => ['O:22:"TinyBlocks\\Uuid\\UuidV7":0:{}'],
            'not a UUID'      => ['O:22:"TinyBlocks\\Uuid\\UuidV7":1:{s:5:"value";s:3:"bad";}'],
            'another version' => [
                'O:22:"TinyBlocks\\Uuid\\UuidV7":1:{s:5:"value";s:36:"919108f7-52d1-4320-9bac-f847db4148a8";}'
            ]
        ];
    }
}

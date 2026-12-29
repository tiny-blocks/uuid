<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Uuid\AnyUuid;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Uuid\Uuid;
use TinyBlocks\Uuid\UuidV5;
use TinyBlocks\Uuid\UuidV7;
use TinyBlocks\Uuid\Version;

final class UuidV5Test extends TestCase
{
    public function testVersionThenGivesTheVersionOfTheType(): void
    {
        /** @Given a version 5 identifier */
        $uuid = UuidV5::fromString(value: '2ed6657d-e927-568b-95e1-2665a8aea6a2');

        /** @When asking for its version */
        $version = $uuid->version();

        /** @Then it is the version of the type */
        self::assertSame(Version::V5, $version);
    }

    public function testFromStringThenExposesTheCanonicalText(): void
    {
        /** @Given the version 5 identifier RFC 9562 gives as an example */
        $value = '2ed6657d-e927-568b-95e1-2665a8aea6a2';

        /** @When an identifier is created from it */
        $uuid = UuidV5::fromString(value: $value);

        /** @Then it exposes the same text */
        self::assertSame($value, $uuid->toString());
    }

    #[DataProvider('names')]
    public function testGenerateThenGivesTheIdentifierOfTheName(string $name, Uuid $namespace, string $expected): void
    {
        /** @Given a name and the namespace where it is unique */
        /** @When generating the identifier of that name */
        $uuid = UuidV5::generate(name: $name, namespace: $namespace);

        /** @Then it is the version 5 identifier RFC 9562 defines for them */
        self::assertSame($expected, $uuid->toString());
    }

    public function testFromStringWhenVersionIsAnotherThenThrowsInvalidUuid(): void
    {
        /** @Given an identifier of another version */
        $value = '017f22e2-79b0-7cc3-98c4-dc0c0c07398f';

        /** @Then an exception indicating an invalid UUID should be thrown */
        $this->expectException(InvalidUuid::class);

        /** @When creating a UuidV5 from it */
        UuidV5::fromString(value: $value);
    }

    public static function names(): array
    {
        $custom = UuidV7::fromString(value: '019e8ba3-5dd3-70c3-8f43-f3dd0224517d');

        return [
            'DNS'       => [
                'www.example.com',
                AnyUuid::fromString(value: '6ba7b810-9dad-11d1-80b4-00c04fd430c8'),
                '2ed6657d-e927-568b-95e1-2665a8aea6a2'
            ],
            'OID'       => [
                '2.999',
                AnyUuid::fromString(value: '6ba7b812-9dad-11d1-80b4-00c04fd430c8'),
                'b4bacae6-a586-58cd-81cf-dbf7ef515c9e'
            ],
            'URL'       => [
                'https://www.example.com',
                AnyUuid::fromString(value: '6ba7b811-9dad-11d1-80b4-00c04fd430c8'),
                'a0787afd-c170-5773-8d60-02739168de9f'
            ],
            'X500'      => [
                'CN=Example',
                AnyUuid::fromString(value: '6ba7b814-9dad-11d1-80b4-00c04fd430c8'),
                'fc36744a-3783-5ebd-aac6-5c7766b1e223'
            ],
            'empty'     => [
                '',
                $custom,
                '7190ae0e-ba65-5c0e-ba82-b40b642a47c6'
            ],
            'multibyte' => [
                'ação',
                $custom,
                'c702e662-b86e-5c9d-83f9-a019d492a219'
            ]
        ];
    }
}

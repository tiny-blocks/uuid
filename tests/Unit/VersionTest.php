<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Uuid\Version;

final class VersionTest extends TestCase
{
    #[DataProvider('versionProvider')]
    public function testIsTimeOrderedWhenVersionGivenThenOnlyTheOnesThatSortByCreationAre(
        Version $version,
        bool $expected
    ): void {
        /** @Given a version of a UUID */

        /** @When asking whether its identifiers sort by the time they were created */
        $actual = $version->isTimeOrdered();

        /** @Then only versions 6 and 7 do */
        self::assertSame($expected, $actual);
    }

    public static function versionProvider(): array
    {
        return [
            'Version 1' => ['version' => Version::V1, 'expected' => false],
            'Version 2' => ['version' => Version::V2, 'expected' => false],
            'Version 3' => ['version' => Version::V3, 'expected' => false],
            'Version 4' => ['version' => Version::V4, 'expected' => false],
            'Version 5' => ['version' => Version::V5, 'expected' => false],
            'Version 6' => ['version' => Version::V6, 'expected' => true],
            'Version 7' => ['version' => Version::V7, 'expected' => true],
            'Version 8' => ['version' => Version::V8, 'expected' => false]
        ];
    }
}

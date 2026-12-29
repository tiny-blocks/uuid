<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\TestCase;
use Test\TinyBlocks\Uuid\Models\Shipment;
use TinyBlocks\Mapper\Mapper;

final class MapperTest extends TestCase
{
    public function testReadAndWriteWhenObjectHoldsIdentifiersThenKeepsTheirTexts(): void
    {
        /** @Given a source with the text of an identifier of each version */
        $source = [
            'id'      => '019e8ba3-5dd3-70c3-8f43-f3dd0224517d',
            'token'   => '919108f7-52d1-4320-9bac-f847db4148a8',
            'address' => 'a584cbe6-b2be-5463-801a-5f838c15ef08'
        ];

        /** @And the shipment the mapper reads from it */
        $shipment = Mapper::create()->toObject(type: Shipment::class, source: $source);

        /** @When the mapper writes the shipment */
        $written = Mapper::create()->toArray(source: $shipment);

        /** @Then each identifier is the same text */
        self::assertSame($source, $written);
    }
}

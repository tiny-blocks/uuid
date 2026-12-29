<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Models;

use TinyBlocks\Uuid\UuidV4;
use TinyBlocks\Uuid\UuidV5;
use TinyBlocks\Uuid\UuidV7;

final readonly class Shipment
{
    public function __construct(public UuidV7 $id, public UuidV4 $token, public UuidV5 $address)
    {
    }
}

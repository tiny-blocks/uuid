<?php

declare(strict_types=1);

namespace TinyBlocks\Time;

use Test\TinyBlocks\Uuid\Unit\ClockMock;

use function gettimeofday as currentMoment;

function gettimeofday(): array
{
    return (ClockMock::moment() ?? currentMoment());
}

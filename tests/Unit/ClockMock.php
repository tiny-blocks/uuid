<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

final class ClockMock
{
    private static ?array $moment = null;

    private function __construct()
    {
    }

    public static function moment(): ?array
    {
        return ClockMock::$moment;
    }

    public static function release(): void
    {
        ClockMock::$moment = null;
    }

    public static function freezeAt(int $seconds, int $microseconds): void
    {
        ClockMock::$moment = ['sec' => $seconds, 'usec' => $microseconds];
    }
}

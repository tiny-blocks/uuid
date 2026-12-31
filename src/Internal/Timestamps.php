<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid\Internal;

use TinyBlocks\Time\SystemWallClock;

final class Timestamps
{
    private const int UNIX_EPOCH = 0;
    private const int GREGORIAN_EPOCH = 122_192_928_000_000_000;
    private const int UNIX_TICKS_PER_MILLISECOND = 4_096;
    private const int MICROSECONDS_PER_MILLISECOND = 1_000;
    private const int GREGORIAN_TICKS_PER_MILLISECOND = 10_000;

    private static ?Timestamps $unix = null;
    private static ?Timestamps $gregorian = null;

    private int $tick = 0;

    private function __construct(private readonly int $epoch, private readonly int $ticksPerMillisecond)
    {
    }

    public static function unix(): Timestamps
    {
        return Timestamps::$unix ??= new Timestamps(
            epoch: self::UNIX_EPOCH,
            ticksPerMillisecond: self::UNIX_TICKS_PER_MILLISECOND
        );
    }

    public static function gregorian(): Timestamps
    {
        return Timestamps::$gregorian ??= new Timestamps(
            epoch: self::GREGORIAN_EPOCH,
            ticksPerMillisecond: self::GREGORIAN_TICKS_PER_MILLISECOND
        );
    }

    public function next(): string
    {
        $microseconds = new SystemWallClock()->unixMicroseconds();
        $whole = (intdiv($microseconds, self::MICROSECONDS_PER_MILLISECOND) * $this->ticksPerMillisecond);
        $remainder = (($microseconds % self::MICROSECONDS_PER_MILLISECOND) * $this->ticksPerMillisecond);
        $partial = intdiv($remainder, self::MICROSECONDS_PER_MILLISECOND);

        $this->tick = max(++$this->tick, ($this->epoch + $whole + $partial));

        return pack('J', ((($this->tick >> 12) << 16) | ($this->tick & 0xFFF)));
    }
}

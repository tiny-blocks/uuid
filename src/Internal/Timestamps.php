<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid\Internal;

final class Timestamps
{
    private const int UNIX_EPOCH = 0;
    private const int GREGORIAN_EPOCH = 122_192_928_000_000_000;
    private const int UNIX_TICKS_PER_SECOND = 4_096_000;
    private const int GREGORIAN_TICKS_PER_SECOND = 10_000_000;

    private static ?Timestamps $unix = null;
    private static ?Timestamps $gregorian = null;

    private int $tick = 0;

    private function __construct(private readonly int $epoch, private readonly int $ticksPerSecond)
    {
    }

    public static function unix(): Timestamps
    {
        return Timestamps::$unix ??= new Timestamps(
            epoch: self::UNIX_EPOCH,
            ticksPerSecond: self::UNIX_TICKS_PER_SECOND
        );
    }

    public static function gregorian(): Timestamps
    {
        return Timestamps::$gregorian ??= new Timestamps(
            epoch: self::GREGORIAN_EPOCH,
            ticksPerSecond: self::GREGORIAN_TICKS_PER_SECOND
        );
    }

    public function next(): string
    {
        $this->tick = max(++$this->tick, ($this->epoch + (int)(microtime(true) * $this->ticksPerSecond)));

        return pack('J', ((($this->tick >> 12) << 16) | ($this->tick & 0xFFF)));
    }
}

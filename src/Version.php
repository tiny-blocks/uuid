<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

/**
 * Version of a UUID, as RFC 9562 numbers them.
 */
enum Version: int
{
    case V1 = 1;
    case V2 = 2;
    case V3 = 3;
    case V4 = 4;
    case V5 = 5;
    case V6 = 6;
    case V7 = 7;
    case V8 = 8;

    /**
     * Tells whether the identifiers of this version sort by the time they were created.
     *
     * <p>Version 1 carries the time as well, but starts with its lowest bits, so its identifiers do not sort by it.</p>
     *
     * @return bool True for versions 6 and 7.
     */
    public function isTimeOrdered(): bool
    {
        return match ($this) {
            Version::V6,
            Version::V7 => true,
            default     => false
        };
    }
}

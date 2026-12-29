<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid\Internal;

use TinyBlocks\Uuid\Version;

final class CanonicalText
{
    private const array MARKS = ['urn:uuid:', '{', '}', '-'];
    private const string DIGITS = '/\A(.{8})(.{4})(.{4})(.{4})/';
    private const string HYPHENATED = '$1-$2-$3-$4-';
    private const string ALTERNATIVE = '/\A(?:(?:urn:uuid:)?[\da-f]{8}(?:-[\da-f]{4}){3}-[\da-f]{12}'
        . '|{[\da-f]{8}(?:-[\da-f]{4}){3}-[\da-f]{12}}|[\da-f]{32})\z/i';

    private function __construct()
    {
    }

    public static function ofBytes(string $bytes): string
    {
        return (string)preg_replace(self::DIGITS, self::HYPHENATED, bin2hex($bytes));
    }

    public static function stampedWith(string $bytes, Version $version): string
    {
        $bytes[6] = chr((ord($bytes[6]) & 0x0F) | ($version->value << 4));
        $bytes[8] = chr((ord($bytes[8]) & 0x3F) | 0x80);

        return CanonicalText::ofBytes(bytes: $bytes);
    }

    public static function ofAlternativeForm(string $text): ?string
    {
        return preg_match(self::ALTERNATIVE, $text) === 1
            ? CanonicalText::ofBytes(bytes: (string)hex2bin(str_ireplace(self::MARKS, '', $text)))
            : null;
    }
}

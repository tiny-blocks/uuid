<?php

declare(strict_types=1);

namespace TinyBlocks\Uuid;

use JsonSerializable;
use TinyBlocks\Uuid\Exceptions\InvalidUuid;
use TinyBlocks\Vo\ValueObject;

/**
 * A universally unique identifier, compared by its canonical value.
 *
 * <p>Each version is a type of its own, which only holds identifiers of that version. {@see AnyUuid} holds an
 * identifier of any version, for the places that do not choose which one they receive.</p>
 *
 * @see https://www.rfc-editor.org/rfc/rfc9562 RFC 9562, Universally Unique IDentifiers.
 */
interface Uuid extends ValueObject, JsonSerializable
{
    /**
     * Creates a Uuid from its 16 bytes.
     *
     * @param string $value The 16 bytes of the identifier.
     * @return static The created identifier.
     * @throws InvalidUuid If the value is not a UUID this type holds.
     */
    public static function fromBytes(string $value): static;

    /**
     * Creates a Uuid from its text.
     *
     * <p>The canonical form is accepted in any letter case, and so are the 32 digits without hyphens, the canonical
     * form in braces, and the URN.</p>
     *
     * @param string $value The text of the identifier.
     * @return static The created identifier.
     * @throws InvalidUuid If the value is not a UUID this type holds.
     */
    public static function fromString(string $value): static;

    /**
     * Creates a Uuid from its 16 bytes, or returns null when they are not a UUID this type holds.
     *
     * @param string $value The candidate bytes.
     * @return static|null The created identifier, or null when the value is refused.
     */
    public static function tryFromBytes(string $value): ?static;

    /**
     * Creates a Uuid from its text, or returns null when it is not a UUID this type holds.
     *
     * @param string $value The candidate text, in a form {@see Uuid::fromString} accepts.
     * @return static|null The created identifier, or null when the value is refused.
     */
    public static function tryFromString(string $value): ?static;

    /**
     * Returns the Uuid as JSON.
     *
     * @return string The canonical text as a JSON string, quotes included.
     */
    public function toJson(): string;

    /**
     * Returns the Uuid as its 16 bytes.
     *
     * @return string The 16 bytes of the identifier.
     */
    public function toBytes(): string;

    /**
     * Returns the version of the Uuid.
     *
     * @return Version|null The version, or null when the identifier has none, as the nil and the max ones.
     */
    public function version(): ?Version;

    /**
     * Returns the Uuid as its canonical text, in lowercase.
     *
     * @return string The canonical text.
     */
    public function toString(): string;
}

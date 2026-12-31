# Uuid

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/uuid/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [UuidV7](#uuidv7)
    + [UuidV4](#uuidv4)
    + [UuidV5](#uuidv5)
    + [UuidV6](#uuidv6)
    + [UuidV8](#uuidv8)
    + [AnyUuid](#anyuuid)
    + [Uuid](#uuid-1)
    + [Version](#version)
* [FAQ](#faq)
* [License](#license)
* [Contributing](#contributing)

## Overview

[Uuid](https://tiny-blocks.github.io/uuid/) generates, reads, and compares universally unique identifiers, as defined by
[RFC 9562](https://www.rfc-editor.org/rfc/rfc9562), in immutable value objects. Each version is a type of its own, from
`UuidV4` to `UuidV8`, so a parameter typed as `UuidV7` never receives an identifier of another version. `AnyUuid` holds
an identifier of any version, and `Uuid` is the interface they all share.

They are `ValueObject` types of [tiny-blocks/value-object](https://github.com/tiny-blocks/value-object), and
[tiny-blocks/mapper](https://github.com/tiny-blocks/mapper) reads and writes them as text.

## Installation

```bash
composer require tiny-blocks/uuid
```

It needs a 64-bit PHP, because the time of an identifier does not fit in a 32-bit integer.

## How to use

Generate an identifier, store its bytes or its text, and read it back.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Uuid\UuidV7;

$uuid = UuidV7::generate();

UuidV7::fromBytes(value: $uuid->toBytes())->equals(other: $uuid);   # true
UuidV7::fromString(value: $uuid->toString())->equals(other: $uuid); # true
```

To choose a version, see the first question of the [FAQ](#faq). The short examples below use the classes of the same
namespace, `TinyBlocks\Uuid`.

The exceptions are in `TinyBlocks\Uuid\Exceptions`.

### UuidV7

An identifier made of the current time and 62 random bits. It sorts by creation, so it is a good primary key. It is a
[Uuid](#uuid-1), and has the methods of that interface too.

#### UuidV7::generate

Creates an identifier from the current time. Within one execution of PHP, such as a request or the whole life of a
worker, each identifier is greater than the one before it, even when the clock of the machine moves backward.

```php
UuidV7::generate()->toString() < UuidV7::generate()->toString(); # true
```

Raises `Random\RandomException` when the system has no source of random bytes.

### UuidV4

An identifier made of 122 random bits. It does not tell the moment of its creation. It is a [Uuid](#uuid-1), and has the
methods of that interface too.

#### UuidV4::generate

Creates an identifier from random bits.

```php
UuidV4::generate()->equals(other: UuidV4::generate()); # false
```

Raises `Random\RandomException` when the system has no source of random bytes.

### UuidV5

An identifier made of a digest of a name and a namespace. The same input always gives the same identifier. It is a
[Uuid](#uuid-1), and has the methods of that interface too.

#### UuidV5::generate

Creates the identifier of a name. The namespace says where the name is unique. It is any `Uuid`, such as one of your own
or one that RFC 9562 registers. The one below is the namespace of the domain names.

```php
$namespace = AnyUuid::fromString(value: '6ba7b810-9dad-11d1-80b4-00c04fd430c8');
UuidV5::generate(name: 'www.example.com', namespace: $namespace)->toString(); # 2ed6657d-e927-568b-95e1-2665a8aea6a2
```

**The identifier is not a secret.** Whoever knows the name and the namespace can obtain it.

### UuidV6

An identifier made of the time since 1582 and 61 random bits, for systems that already store version 1. RFC 9562
recommends [UuidV7](#uuidv7) to the other ones. It is a [Uuid](#uuid-1), and has the methods of that interface too.

#### UuidV6::generate

Creates an identifier from the current time. It sorts by creation, by the rules of [UuidV7::generate](#uuidv7generate).

```php
UuidV6::generate()->toString() < UuidV6::generate()->toString(); # true
```

Raises `Random\RandomException` when the system has no source of random bytes.

### UuidV8

An identifier with a layout of your own. It is a [Uuid](#uuid-1), and has the methods of that interface too.

#### UuidV8::generate

Creates an identifier from 16 bytes that the application chooses. The 6 bits of the version and of the variant are
overwritten, and the other 122 stay. **The identifier is only as unique as those bits.**

```php
UuidV8::generate(bytes: 'sixteen bytes ok')->toString(); # 73697874-6565-8e20-a279-746573206f6b
```

Raises `InvalidUuid` when the length is not 16 bytes.

### AnyUuid

An identifier of any version, for the places that do not choose which one they receive. It is a [Uuid](#uuid-1), and has
the methods of that interface too.

```php
AnyUuid::fromString(value: 'c232ab00-9414-11ec-b3c8-9f6bdeced846')->version()->value; # 1
```

Use it as the type of a property that [tiny-blocks/mapper](https://github.com/tiny-blocks/mapper) fills with an
identifier of any version, because an interface such as `Uuid` does not say which type to create.

#### AnyUuid::nil

Creates the special identifier of RFC 9562 with all the bits zero.

```php
AnyUuid::nil()->toString(); # 00000000-0000-0000-0000-000000000000
```

#### AnyUuid::max

Creates the special identifier of RFC 9562 with all the bits one.

```php
AnyUuid::max()->toString(); # ffffffff-ffff-ffff-ffff-ffffffffffff
```

### Uuid

The interface that all the types above implement. Each type reads only its own version, and `AnyUuid` reads all of them.

The native `json_encode` writes an identifier as its canonical text, on its own or inside another object:

```php
json_encode(['id' => AnyUuid::nil()]); # {"id":"00000000-0000-0000-0000-000000000000"}
```

#### Uuid::fromString

Creates an identifier from its text.

```php
UuidV7::fromString(value: '019E8BA35DD370C38F43F3DD0224517D')->toString(); # 019e8ba3-5dd3-70c3-8f43-f3dd0224517d
```

These forms are accepted, in any letter case:

| Form            | Example                                         |
|-----------------|-------------------------------------------------|
| Canonical       | `019e8ba3-5dd3-70c3-8f43-f3dd0224517d`          |
| Without hyphens | `019e8ba35dd370c38f43f3dd0224517d`              |
| In braces       | `{019e8ba3-5dd3-70c3-8f43-f3dd0224517d}`        |
| URN             | `urn:uuid:019e8ba3-5dd3-70c3-8f43-f3dd0224517d` |

Go on with the returned identifier and not with the received text, which may be in another of these forms.

Raises `InvalidUuid` when the text is in none of these forms, or is of another version. The exception keeps the received
value in its `value` property.

#### Uuid::tryFromString

Creates an identifier from its text, by the rules of [Uuid::fromString](#uuidfromstring), or returns `null` when it is
refused.

```php
UuidV7::tryFromString(value: 'f47ac10b-58cc-4372-a567-0e02b2c3d479'); # null
```

#### Uuid::fromBytes

Creates an identifier from its 16 bytes, such as the ones that a `BINARY(16)` column stores.

```php
$bytes = hex2bin('019e8ba35dd370c38f43f3dd0224517d');
UuidV7::fromBytes(value: $bytes)->toString(); # 019e8ba3-5dd3-70c3-8f43-f3dd0224517d
```

Raises `InvalidUuid` when the length is not 16 bytes, or when the identifier is of another version. The exception keeps
the received bytes in its `value` property.

#### Uuid::tryFromBytes

Creates an identifier from its 16 bytes, or returns `null` when they are refused.

```php
UuidV7::tryFromBytes(value: 'short'); # null
```

#### Uuid::version

Returns the [Version](#version). An `AnyUuid` returns `null` when the identifier has none, as the ones of
[AnyUuid::nil](#anyuuidnil) and [AnyUuid::max](#anyuuidmax).

```php
UuidV7::generate()->version()->value; # 7
AnyUuid::nil()->version();            # null
```

#### Uuid::equals

Tells whether two identifiers are the same. Identifiers of different types are never equal, even with the same text.

```php
$uuid = UuidV7::fromString(value: '019e8ba3-5dd3-70c3-8f43-f3dd0224517d');
$uuid->equals(other: UuidV7::fromString(value: '019E8BA3-5DD3-70C3-8F43-F3DD0224517D')); # true
$uuid->equals(other: AnyUuid::fromString(value: $uuid->toString()));                     # false
```

#### Uuid::hashCode

Returns a hash that is the same for equal identifiers.

```php
$uuid = UuidV7::generate();
$uuid->hashCode() === UuidV7::fromString(value: $uuid->toString())->hashCode(); # true
```

#### Uuid::toString

Returns the canonical text, in lowercase.

```php
UuidV7::fromString(value: '{019e8ba3-5dd3-70c3-8f43-f3dd0224517d}')->toString(); # 019e8ba3-5dd3-70c3-8f43-f3dd0224517d
```

#### Uuid::toBytes

Returns the 16 bytes, in the order `UUID_TO_BIN` of MySQL gives without its swap flag.

```php
strlen(UuidV7::generate()->toBytes()); # 16
```

#### Uuid::toJson

Returns the canonical text as a JSON string, quotes included.

```php
UuidV7::fromString(value: '019e8ba3-5dd3-70c3-8f43-f3dd0224517d')->toJson(); # "019e8ba3-5dd3-70c3-8f43-f3dd0224517d"
```

### Version

An enum with the versions of RFC 9562, from `V1` to `V8`. The value of each case is its number.

#### Version::isTimeOrdered

Tells whether the identifiers of the version sort by creation, which only versions 6 and 7 do.

```php
Version::V7->isTimeOrdered(); # true
Version::V4->isTimeOrdered(); # false
```

## FAQ

### 01. Which version should I generate?

| Type     | Made of                                | Use it for                                     |
|----------|----------------------------------------|------------------------------------------------|
| `UuidV4` | 122 random bits                        | Identifiers that must not tell their moment    |
| `UuidV5` | A digest of a name and a namespace     | The same identifier for the same input, always |
| `UuidV6` | The time since 1582 and 61 random bits | Systems that already store version 1           |
| `UuidV7` | The current time and 62 random bits    | Primary keys, which sort by creation           |
| `UuidV8` | 122 bits the application chooses       | A layout of your own                           |

Versions 1, 2, and 3 are read by [AnyUuid](#anyuuid) and never generated. RFC 9562 recommends version 7 in the place of
version 1, and version 5 in the place of version 3.

### 02. How do version 7 identifiers stay in order within the same millisecond?

The 12 bits after the milliseconds hold the fraction of the millisecond, which is method 3 of RFC 9562, section 6.2.
When the clock has not moved forward, the last value advances by one. The other 62 bits are random in every identifier,
so processes that generate at the same moment do not depend on each other, and neither do the children of a fork.

## License

**Uuid** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.

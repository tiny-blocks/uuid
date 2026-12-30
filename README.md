# Uuid

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/uuid/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Generating](#generating)
        - [UuidV4](#uuidv4)
        - [UuidV5](#uuidv5)
        - [UuidV6](#uuidv6)
        - [UuidV7](#uuidv7)
        - [UuidV8](#uuidv8)
    + [Reading](#reading)
        - [fromString and tryFromString](#fromstring-and-tryfromstring)
        - [fromBytes and tryFromBytes](#frombytes-and-tryfrombytes)
        - [AnyUuid](#anyuuid)
        - [version](#version)
    + [Converting](#converting)
        - [toString](#tostring)
        - [toBytes](#tobytes)
        - [toJson](#tojson)
    + [Comparing](#comparing)
        - [equals](#equals)
        - [hashCode](#hashcode)
* [FAQ](#faq)
* [License](#license)
* [Contributing](#contributing)

## Overview

Immutable value objects for universally unique identifiers, as defined by
[RFC 9562](https://www.rfc-editor.org/rfc/rfc9562). Each version is a type of its own, from `UuidV4` to `UuidV8`, so a
parameter typed as `UuidV7` never receives an identifier of another version. `AnyUuid` holds an identifier of any
version, and `Uuid` is the contract they all share.

They are `ValueObject` types of [tiny-blocks/value-object](https://github.com/tiny-blocks/value-object), and
[tiny-blocks/mapper](https://github.com/tiny-blocks/mapper) reads and writes them as text. To read an identifier of any
version, type the property as `AnyUuid`, because an interface such as `Uuid` does not say which type to create.

Documentation: [tiny-blocks.github.io/uuid](https://tiny-blocks.github.io/uuid/)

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

use TinyBlocks\Uuid\AnyUuid;
use TinyBlocks\Uuid\UuidV4;
use TinyBlocks\Uuid\UuidV5;
use TinyBlocks\Uuid\UuidV6;
use TinyBlocks\Uuid\UuidV7;
use TinyBlocks\Uuid\UuidV8;

$uuid = UuidV7::generate();

UuidV7::fromBytes(value: $uuid->toBytes())->equals(other: $uuid);   # true
UuidV7::fromString(value: $uuid->toString())->equals(other: $uuid); # true
```

The short examples below use the same imports.

### Generating

| Type     | Made of                                     | Use it for                                     |
|----------|---------------------------------------------|------------------------------------------------|
| `UuidV4` | 122 random bits                             | Identifiers that must not tell their moment    |
| `UuidV5` | A digest of a name and a namespace          | The same identifier for the same input, always |
| `UuidV6` | The time since 1582 and 61 random bits      | Systems that already store version 1           |
| `UuidV7` | The current time and 62 random bits         | Primary keys, which sort by creation           |
| `UuidV8` | 122 bits the application chooses            | A layout of your own                           |

Versions 1, 2, and 3 are read by `AnyUuid` and never generated. RFC 9562 recommends version 7 in the place of version 1,
and version 5 in the place of version 3.

#### UuidV4

```php
UuidV4::generate()->equals(other: UuidV4::generate()); # false
```

#### UuidV5

The namespace says where the name is unique. It is any `Uuid`, such as one of your own or one that RFC 9562 registers.
The one below is the namespace of the domain names.

```php
$namespace = AnyUuid::fromString(value: '6ba7b810-9dad-11d1-80b4-00c04fd430c8');

UuidV5::generate(name: 'www.example.com', namespace: $namespace)->toString(); # 2ed6657d-e927-568b-95e1-2665a8aea6a2
```

**The identifier is not a secret.** Whoever knows the name and the namespace can obtain it.

#### UuidV6

Sorts by creation, as `UuidV7` does. RFC 9562 recommends `UuidV7` to the systems that do not already use version 1.

```php
UuidV6::generate()->toString() < UuidV6::generate()->toString(); # true
```

#### UuidV7

Within one execution of PHP, such as a request or the whole life of a worker, each identifier is greater than the one
before it, even when the clock of the machine moves backward.

```php
UuidV7::generate()->toString() < UuidV7::generate()->toString(); # true
```

#### UuidV8

Overwrites the 6 bits of the version and of the variant, and keeps the other 122. **The identifier is only as unique as
those bits.** Raises `TinyBlocks\Uuid\Exceptions\InvalidUuid` when the length is not 16 bytes.

```php
UuidV8::generate(bytes: 'sixteen bytes ok')->toString(); # 73697874-6565-8e20-a279-746573206f6b
```

### Reading

Every type reads only its own version. Any other value raises `TinyBlocks\Uuid\Exceptions\InvalidUuid`, which keeps the
received value in its `value` property. The methods that start with `try` return `null` in its place.

#### fromString and tryFromString

```php
UuidV7::fromString(value: '019E8BA35DD370C38F43F3DD0224517D')->toString(); # 019e8ba3-5dd3-70c3-8f43-f3dd0224517d
UuidV7::tryFromString(value: 'f47ac10b-58cc-4372-a567-0e02b2c3d479');      # null
```

These forms are accepted, in any letter case:

| Form            | Example                                         |
|-----------------|-------------------------------------------------|
| Canonical       | `019e8ba3-5dd3-70c3-8f43-f3dd0224517d`          |
| Without hyphens | `019e8ba35dd370c38f43f3dd0224517d`              |
| In braces       | `{019e8ba3-5dd3-70c3-8f43-f3dd0224517d}`        |
| URN             | `urn:uuid:019e8ba3-5dd3-70c3-8f43-f3dd0224517d` |

Go on with the returned identifier and not with the received text, which may be in another of these forms.

#### fromBytes and tryFromBytes

Read the 16 bytes a `BINARY(16)` column stores.

```php
$bytes = hex2bin('019e8ba35dd370c38f43f3dd0224517d');

UuidV7::fromBytes(value: $bytes)->toString(); # 019e8ba3-5dd3-70c3-8f43-f3dd0224517d
UuidV7::tryFromBytes(value: 'short');         # null
```

#### AnyUuid

Reads an identifier of any version, for the places that do not choose which one they receive. `nil` and `max` create the
two special identifiers of RFC 9562, with all the bits zero and all the bits one.

```php
AnyUuid::fromString(value: 'c232ab00-9414-11ec-b3c8-9f6bdeced846')->toString(); # c232ab00-9414-11ec-b3c8-9f6bdeced846
AnyUuid::nil()->toString();                                                     # 00000000-0000-0000-0000-000000000000
AnyUuid::max()->toString();                                                     # ffffffff-ffff-ffff-ffff-ffffffffffff
```

#### version

Returns the version, a case of `TinyBlocks\Uuid\Version`. An `AnyUuid` returns `null` when the identifier has none, as
`nil` and `max`.

```php
UuidV7::generate()->version()->value; # 7
AnyUuid::nil()->version();            # null
```

`isTimeOrdered()` tells whether the identifiers of a version sort by creation, which only versions 6 and 7 do.

```php
UuidV7::generate()->version()->isTimeOrdered(); # true
UuidV4::generate()->version()->isTimeOrdered(); # false
```

### Converting

#### toString

Returns the canonical text, in lowercase.

```php
UuidV7::fromString(value: '{019e8ba3-5dd3-70c3-8f43-f3dd0224517d}')->toString(); # 019e8ba3-5dd3-70c3-8f43-f3dd0224517d
```

#### toBytes

Returns the 16 bytes, in the order `UUID_TO_BIN` of MySQL gives without its swap flag.

```php
strlen(UuidV7::generate()->toBytes()); # 16
```

#### toJson

Returns the canonical text as a JSON string, quotes included.

```php
UuidV7::fromString(value: '019e8ba3-5dd3-70c3-8f43-f3dd0224517d')->toJson(); # "019e8ba3-5dd3-70c3-8f43-f3dd0224517d"
```

The native `json_encode` writes the same text, on its own or inside another object.

```php
json_encode(['id' => AnyUuid::nil()]); # {"id":"00000000-0000-0000-0000-000000000000"}
```

### Comparing

#### equals

Tells whether two identifiers are the same. Identifiers of different types are never equal, even with the same text.

```php
$uuid = UuidV7::fromString(value: '019e8ba3-5dd3-70c3-8f43-f3dd0224517d');

$uuid->equals(other: UuidV7::fromString(value: '019E8BA3-5DD3-70C3-8F43-F3DD0224517D')); # true
```

#### hashCode

Returns a hash that is the same for equal identifiers.

```php
$uuid = UuidV7::generate();

$uuid->hashCode() === UuidV7::fromString(value: $uuid->toString())->hashCode(); # true
```

## FAQ

### 01. How do version 7 identifiers stay in order within the same millisecond?

The 12 bits after the milliseconds hold the fraction of the millisecond, which is method 3 of RFC 9562, section 6.2.
When the clock has not moved forward, the last value advances by one. The other 62 bits are random in every identifier,
so processes that generate at the same moment do not depend on each other, and neither do the children of a fork.

## License

**Uuid** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.

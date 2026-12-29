<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Uuid\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use TinyBlocks\Uuid\Internal\CanonicalText;

final class CanonicalTextTest extends TestCase
{
    public function testConstructorWhenReflectedThenIsPrivate(): void
    {
        /** @Given the class that only offers static methods */
        $class = new ReflectionClass(CanonicalText::class);

        /** @And an instance created without its constructor */
        $instance = $class->newInstanceWithoutConstructor();

        /** @When invoking the constructor */
        $class->getConstructor()?->invoke($instance);

        /** @Then it is a private constructor, which nobody else can call */
        self::assertTrue($class->getConstructor()?->isPrivate());
    }
}

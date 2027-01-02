<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionException;


abstract class TestCaseForFinalClass extends TestCase
{
    abstract protected static function payloadProvider(): iterable;

    /**
     * @template T of object
     * @param class-string<T> $className
     * @return T
     *
     * @throws ReflectionException
     */
    protected static function createDummy(string $className): object
    {
        return (new ReflectionClass($className))->newInstanceWithoutConstructor();
    }
}

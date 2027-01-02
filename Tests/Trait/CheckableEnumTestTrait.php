<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests\Trait;

use Phppride\TelegramBot\Interface\CheckableEnum;
use PHPUnit\Framework\Attributes\DataProvider;

trait CheckableEnumTestTrait
{
    /**
     * @return class-string<CheckableEnum> Enum class being tested.
     */
    abstract protected function getTestEnum(): string;

    /**
     * @return iterable Values to check for true.
     */
    abstract public static function trueProvider(): iterable;

    /**
     * @return iterable Values to check for false.
     */
    abstract public static function falseProvider(): iterable;

    #[DataProvider('trueProvider')]
    public function testCheckTrue(string $value): void
    {
        $this->assertTrue($this->getTestEnum()::check($value));
    }

    #[DataProvider('falseProvider')]
    public function testCheckFalse(string $value): void
    {
        $this->assertFalse($this->getTestEnum()::check($value));
    }
}

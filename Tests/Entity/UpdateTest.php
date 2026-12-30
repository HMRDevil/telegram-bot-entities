<?php

namespace Phppride\TelegramBot\Tests\Entity;

use Phppride\TelegramBot\Entity\Update;
use Phppride\TelegramBot\Entity\Message;
use Phppride\TelegramBot\Entity\CallbackQuery;
use Phppride\TelegramBot\Entity\InlineQuery;
use Phppride\TelegramBot\Entity\ChosenInlineResult;
use Phppride\TelegramBot\Entity\Poll;
use Phppride\TelegramBot\Entity\PollAnswer;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;




class UpdateTest extends TestCase
{
    #[DataProvider('multiplePayloadsProvider')]
    public function testThrowsExceptionWhenMultiplePayloadsProvided(array $arguments): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Update(...$arguments, updateId: 123456);
    }

    public static function multiplePayloadsProvider(): iterable
    {
        yield 'message and editedMessage' => [[
            'message' => self::createDummy(Message::class),
            'editedMessage' => self::createDummy(Message::class),
        ]];

        yield 'message and callbackQuery' => [[
            'message' => self::createDummy(Message::class),
            'callbackQuery' => self::createDummy(CallbackQuery::class),
        ]];

        yield 'inlineQuery and chosenInlineResult' => [[
            'inlineQuery' => self::createDummy(InlineQuery::class),
            'chosenInlineResult' => self::createDummy(ChosenInlineResult::class),
        ]];

        yield 'poll and pollAnswer' => [[
            'poll' => self::createDummy(Poll::class),
            'pollAnswer' => self::createDummy(PollAnswer::class),
        ]];
    }

    private static function createDummy(string $className): object
    {
        return (new \ReflectionClass($className))->newInstanceWithoutConstructor();
    }
}

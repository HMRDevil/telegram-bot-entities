<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests\Entity;

use Phppride\TelegramBot\Entity\Update;
use Phppride\TelegramBot\Entity\Message;
use Phppride\TelegramBot\Entity\CallbackQuery;
use Phppride\TelegramBot\Entity\InlineQuery;
use Phppride\TelegramBot\Entity\ChosenInlineResult;
use Phppride\TelegramBot\Entity\Poll;
use Phppride\TelegramBot\Entity\PollAnswer;
use Phppride\TelegramBot\Tests\TestCaseForFinalClass;
use PHPUnit\Framework\Attributes\DataProvider;

class UpdateTest extends TestCaseForFinalClass
{
    #[DataProvider('payloadProvider')]
    public function testThrowsExceptionWhenMultiplePayloadsProvided(array $arguments): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Update(...$arguments);
    }

    public static function payloadProvider(): iterable
    {
        yield 'message and editedMessage' => [[
            'updateId' => (int) 123456,
            'message' => self::createDummy(Message::class),
            'editedMessage' => self::createDummy(Message::class),
        ]];

        yield 'message and callbackQuery' => [[
            'updateId' => (int) 123456,
            'message' => self::createDummy(Message::class),
            'callbackQuery' => self::createDummy(CallbackQuery::class),
        ]];

        yield 'inlineQuery and chosenInlineResult' => [[
            'updateId' => (int) 123456,
            'inlineQuery' => self::createDummy(InlineQuery::class),
            'chosenInlineResult' => self::createDummy(ChosenInlineResult::class),
        ]];

        yield 'poll and pollAnswer' => [[
            'updateId' => (int) 123456,
            'poll' => self::createDummy(Poll::class),
            'pollAnswer' => self::createDummy(PollAnswer::class),
        ]];
    }
}

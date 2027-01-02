<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests\Entity;

use Phppride\TelegramBot\Entity\User;
use Phppride\TelegramBot\Enum\MessageEntityType;
use Phppride\TelegramBot\Entity\MessageEntity;
use Phppride\TelegramBot\Tests\Trait\CheckableEnumTestTrait;
use Phppride\TelegramBot\Tests\TestCaseForFinalClass;
use PHPUnit\Framework\Attributes\DataProvider;

class MessageEntityTest extends TestCaseForFinalClass
{
    use CheckableEnumTestTrait;

    #[DataProvider('falseProvider')]
    public function testConstructExceptionWhenNotValidType(string $type): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("$type is not a valid MessageEntity type");

        new MessageEntity($type, 0, 0);
    }

    public function testConstructExceptionWhenOffsetNegative(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Offset and length cannot be negative values.");

        new MessageEntity(MessageEntityType::BOLD->value, -1, 0);
    }

    public function testConstructExceptionWhenLengthNegative(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Offset and length cannot be negative values.");

        new MessageEntity(MessageEntityType::ITALIC->value, 0, -1);
    }

    public function testConstructExceptionWhenUrlAvailableButShouldNotBe(): void
    {
        $type = MessageEntityType::BANK_CARD_NUMBER->value;

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf("Field “url” cannot exist in the “%s” type of MessageEntity.", $type));

        new MessageEntity($type, 0, 0, 'http://example.com/');
    }

    public function testConstructExceptionWhenUrlInvalidOrUnsupportedScheme(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Telegram URL format.');

        new MessageEntity(MessageEntityType::TEXT_LINK->value, 0, 0, url: 'subdomain.local');
    }

    public function testConstructExceptionWhenUserAvailableButShouldNotBe(): void
    {
        $user = self::createDummy(User::class);
        $type = MessageEntityType::BANK_CARD_NUMBER->value;

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf("Field “user” cannot exist in the “%s” type of MessageEntity.", $type));

        new MessageEntity($type, 0, 0, user: $user);
    }

    public function testConstructExceptionWhenLanguageAvailableButShouldNotBe(): void
    {
        $type = MessageEntityType::BANK_CARD_NUMBER->value;

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf("Field “language” cannot exist in the “%s” type of MessageEntity.", $type));

        new MessageEntity($type, 0, 0, language: 'en');
    }

    public function testConstructExceptionWhenCustomEmojiIdAvailableButShouldNotBe(): void
    {
        $type = MessageEntityType::BANK_CARD_NUMBER->value;

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf("Field “customEmojiId” cannot exist in the “%s” type of MessageEntity.", $type));

        new MessageEntity($type, 0, 0, customEmojiId: 'emoji');
    }

    public function testConstructExceptionWhenUnixTimeAvailableButShouldNotBe(): void
    {
        $type = MessageEntityType::BANK_CARD_NUMBER->value;

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf("Field “unixTime” cannot exist in the “%s” type of MessageEntity.", $type));

        new MessageEntity($type, 0, 0, unixTime: 0);
    }

    public function testConstructExceptionWhenDateTimeFormatAvailableButShouldNotBe(): void
    {
        $type = MessageEntityType::BANK_CARD_NUMBER->value;

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(sprintf("Field “dateTimeFormat” cannot exist in the “%s” type of MessageEntity.", $type));

        new MessageEntity($type, 0, 0, dateTimeFormat: 'date_time_format');
    }

    public function testConstructExceptionWhenInvalidDateTimeFormat(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Telegram date-time format "date_time_format". Expected "r" or a non-empty combination of "w", "d"/"D", "t"/"T".');

        new MessageEntity(MessageEntityType::DATE_TIME->value, 0, 0, dateTimeFormat: 'date_time_format');
    }

    /**
     * @inheritDoc
     */
    public static function trueProvider(): iterable
    {
        foreach (MessageEntityType::cases() as $type) {
            yield [$type->value];
        }
    }

    /**
     * @inheritDoc
     */
    public static function falseProvider(): iterable
    {
        return [
            ['abracadabra_text']
        ];
    }

    /**
     * @inheritDoc
     */
    protected function getTestEnum(): string
    {
        return MessageEntityType::class;
    }

    protected static function payloadProvider(): iterable
    {
        return [];
    }
}

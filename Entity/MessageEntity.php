<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

use Phppride\TelegramBot\Enum\MessageEntityType;
use Phppride\TelegramBot\Trait\ValidateTelegramUrl;
use Phppride\TelegramBot\Trait\ValidateTelegramDateTimeFormat;
use InvalidArgumentException;

/**
 * This object represents one special entity in a text message. For example, hashtags, usernames, URLs, etc.
 *
 * @see https://core.telegram.org/bots/api#messageentity
 */
final class MessageEntity
{
    use ValidateTelegramUrl;
    use ValidateTelegramDateTimeFormat;

    /**
     * @param string $type Type of the entity. Currently, can be “mention” (@username), “hashtag” (#hashtag or #hashtag@chatusername), “cashtag” ($USD or $USD@chatusername), “bot_command” (/start@jobs_bot), “url” (https://telegram.org), “email” (do-not-reply@telegram.org), “phone_number” (+1-212-555-0123), “bank_card_number” (bank card number), “ton_address” (address in the TON blockchain), “bold” (bold text), “italic” (italic text), “underline” (underlined text), “strikethrough” (strikethrough text), “spoiler” (spoiler message), “blockquote” (block quotation), “expandable_blockquote” (collapsed-by-default block quotation), “code” (monowidth string), “pre” (monowidth block), “text_link” (for clickable text URLs), “text_mention” (for users without usernames), “custom_emoji” (for inline custom emoji stickers), or “date_time” (for formatted date and time).
     * @param int $offset Offset in UTF-16 code units to the start of the entity
     * @param int $length Length of the entity in UTF-16 code units
     * @param string|null $url Optional. For “text_link” only, URL that will be opened after the user taps on the text
     * @param User|null $user Optional. For “text_mention” only, the mentioned user
     * @param string|null $language Optional. For “pre” only, the programming language of the entity text
     * @param string|null $customEmojiId Optional. For “custom_emoji” only, unique identifier of the custom emoji. Use getCustomEmojiStickers to get full information about the sticker.
     * @param int|null $unixTime Optional. For “date_time” only, the Unix time associated with the entity
     * @param string|null $dateTimeFormat Optional. For “date_time” only, the string that defines the formatting of the date and time. See date-time entity formatting for more details.
     *
     * @throws InvalidArgumentException If a custom type is specified and not in the allowed list.
     * @throws InvalidArgumentException If the offset or length is negative.
     * @throws InvalidArgumentException If the URL is available in types other than text_link.
     * @throws InvalidArgumentException If the URL is invalid or uses an unsupported scheme.
     * @throws InvalidArgumentException If the user is available in types other than text_mention.
     * @throws InvalidArgumentException If the language is available in types other than pre.
     * @throws InvalidArgumentException If the customEmojiId is available in types other than custom_emoji.
     * @throws InvalidArgumentException If the unixTime or dateTimeFormat is available in types other than date_time.
     * @throws InvalidArgumentException If the provided format string does not match the allowed Telegram specification.
    */
    public function __construct(
        private string $type,
        private int $offset,
        private int $length,
        private ?string $url = null,
        private ?User $user = null,
        private ?string $language = null,
        private ?string $customEmojiId = null,
        private ?int $unixTime = null,
        private ?string $dateTimeFormat = null,
    ) {
        if (!MessageEntityType::check($type)) {
            throw new InvalidArgumentException("$type is not a valid MessageEntity type");
        }
        if ($offset < 0 || $length < 0) {
            throw new InvalidArgumentException("Offset and length cannot be negative values.");
        }
        if ($url !== null && $type !== MessageEntityType::TEXT_LINK->value) {
            throw new InvalidArgumentException(sprintf("Field “url” cannot exist in the “%s” type of MessageEntity.", $type));
        }
        if ($url !== null) {
            $this->validateSupportedUrl($url);
        }
        if ($user !== null && $type !== MessageEntityType::TEXT_MENTION->value) {
            throw new InvalidArgumentException(sprintf("Field “user” cannot exist in the “%s” type of MessageEntity.", $type));
        }
        if ($language !== null && $type !== MessageEntityType::PRE->value) {
            throw new InvalidArgumentException(sprintf("Field “language” cannot exist in the “%s” type of MessageEntity.", $type));
        }
        if ($customEmojiId !== null && $type !== MessageEntityType::CUSTOM_EMOJI->value) {
            throw new InvalidArgumentException(sprintf("Field “customEmojiId” cannot exist in the “%s” type of MessageEntity.", $type));
        }
        if ($unixTime !== null && $type !== MessageEntityType::DATE_TIME->value) {
            throw new InvalidArgumentException(sprintf("Field “unixTime” cannot exist in the “%s” type of MessageEntity.", $type));
        }
        if ($dateTimeFormat !== null && $type !== MessageEntityType::DATE_TIME->value) {
            throw new InvalidArgumentException(sprintf("Field “dateTimeFormat” cannot exist in the “%s” type of MessageEntity.", $type));
        }
        if ($dateTimeFormat !== null) {
            $this->validateDateTimeFormat($dateTimeFormat);
        }
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return int
     */
    public function getOffset(): int
    {
        return $this->offset;
    }

    /**
     * @return int
     */
    public function getLength(): int
    {
        return $this->length;
    }

    /**
     * @return string|null
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @return string|null
     */
    public function getLanguage(): ?string
    {
        return $this->language;
    }

    /**
     * @return string|null
     */
    public function getCustomEmojiId(): ?string
    {
        return $this->customEmojiId;
    }

    /**
     * @return int|null
     */
    public function getUnixTime(): ?int
    {
        return $this->unixTime;
    }

    /**
     * @return string|null
     */
    public function getDateTimeFormat(): ?string
    {
        return $this->dateTimeFormat;
    }
}

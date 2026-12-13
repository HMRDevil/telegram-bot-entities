<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object represents a Telegram user or bot.
 *
 * @see https://core.telegram.org/bots/api#user
 */
final class User
{
    /**
     * @param int $id Unique identifier for this user or bot. This number may have more than 32 significant bits and some programming languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a 64-bit integer or double-precision float type is safe for storing this identifier.
     * @param bool $isBot True, if this user is a bot
     * @param string $firstName User's or bot's first name
     * @param string|null $lastName Optional. User's or bot's last name
     * @param string|null $username Optional. User's or bot's username
     * @param string|null $languageCode Optional. IETF language tag of the user's language
     * @param true|null $isPremium Optional. True, if this user is a Telegram Premium user
     * @param true|null $addedToAttachmentMenu Optional. True, if this user added the bot to the attachment menu
    */
    public function __construct
    (
         private int $id,
         private bool $isBot,
         private string $firstName,
         private ?string $lastName = null,
         private ?string $username = null,
         private ?string $languageCode = null,
         private ?true $isPremium = null,
         private ?true $addedToAttachmentMenu = null
    ) {}

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return bool
     */
    public function getIsBot(): bool
    {
        return $this->isBot;
    }

    /**
     * @return string
     */
    public function getFirstName(): string
    {
        return $this->firstName;
    }

    /**
     * @return string|null
     */
    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    /**
     * @return string|null
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * @return string|null
     */
    public function getLanguageCode(): ?string
    {
        return $this->languageCode;
    }

    /**
     * @return true|null
     */
    public function getIsPremium(): ?true
    {
        return $this->isPremium;
    }

    /**
     * @return true|null
     */
    public function getAddedToAttachmentMenu(): ?true
    {
        return $this->addedToAttachmentMenu;
    }
}

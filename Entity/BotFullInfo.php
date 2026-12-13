<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object contains full information about the bot itself.
 *
 * @see https://core.telegram.org/bots/api#botfullinfo
 */
final class BotFullInfo
{
    /**
     * @param int $id Unique identifier for this bot. This number may have more than 32 significant bits and some programming languages may have difficulty/silent defects in interpreting it. But it has at most 52 significant bits, so a 64-bit integer or double-precision float type is safe for storing this identifier.
     * @param true $isBot Always True
     * @param string $firstName Bot's first name
     * @param bool $canJoinGroups True, if the bot can be added to groups
     * @param bool $canReadAllGroupMessages True, if privacy mode is disabled for the bot
     * @param bool $supportsGuestQueries True, if the bot supports guest queries from chats it is not a member of
     * @param bool $supportsInlineQueries True, if the bot supports inline queries
     * @param bool $needsInlineQueryLocation True, if the bot requests the location of the user with every inline query
     * @param bool $canConnectToBusiness True, if the bot can be connected to a user account to manage it
     * @param bool $hasMainWebApp True, if the bot has a main Web App
     * @param bool $hasTopicsEnabled True, if the bot has forum topic mode enabled in private chats
     * @param bool $allowsUsersToCreateTopics True, if the bot allows users to create and delete topics in private chats
     * @param bool $hasTopicSidebar True, if topics in private chats with the bot are shown in a sidebar
     * @param bool $canManageBots True, if other bots can be created to be controlled by the bot
     * @param bool $supportsJoinRequestQueries True, if the bot supports join request queries and can be assigned to process them
     * @param string|null $username Optional. Bot's username
     * @param String[]|null $activeUsernames Optional. If non-empty, the list of all active usernames of the bot
     * @param string|null $inlineQueryPlaceholder Optional. Placeholder for inline queries, which is shown in the input field after the bot's username; omitted if the default placeholder is used
    */
    public function __construct
    (
         private int $id,
         private true $isBot,
         private string $firstName,
         private bool $canJoinGroups,
         private bool $canReadAllGroupMessages,
         private bool $supportsGuestQueries,
         private bool $supportsInlineQueries,
         private bool $needsInlineQueryLocation,
         private bool $canConnectToBusiness,
         private bool $hasMainWebApp,
         private bool $hasTopicsEnabled,
         private bool $allowsUsersToCreateTopics,
         private bool $hasTopicSidebar,
         private bool $canManageBots,
         private bool $supportsJoinRequestQueries,
         private ?string $username = null,
         private ?array $activeUsernames = null,
         private ?string $inlineQueryPlaceholder = null
    ) {}

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return true
     */
    public function getIsBot(): true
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
     * @return bool
     */
    public function getCanJoinGroups(): bool
    {
        return $this->canJoinGroups;
    }

    /**
     * @return bool
     */
    public function getCanReadAllGroupMessages(): bool
    {
        return $this->canReadAllGroupMessages;
    }

    /**
     * @return bool
     */
    public function getSupportsGuestQueries(): bool
    {
        return $this->supportsGuestQueries;
    }

    /**
     * @return bool
     */
    public function getSupportsInlineQueries(): bool
    {
        return $this->supportsInlineQueries;
    }

    /**
     * @return bool
     */
    public function getNeedsInlineQueryLocation(): bool
    {
        return $this->needsInlineQueryLocation;
    }

    /**
     * @return bool
     */
    public function getCanConnectToBusiness(): bool
    {
        return $this->canConnectToBusiness;
    }

    /**
     * @return bool
     */
    public function getHasMainWebApp(): bool
    {
        return $this->hasMainWebApp;
    }

    /**
     * @return bool
     */
    public function getHasTopicsEnabled(): bool
    {
        return $this->hasTopicsEnabled;
    }

    /**
     * @return bool
     */
    public function getAllowsUsersToCreateTopics(): bool
    {
        return $this->allowsUsersToCreateTopics;
    }

    /**
     * @return bool
     */
    public function getHasTopicSidebar(): bool
    {
        return $this->hasTopicSidebar;
    }

    /**
     * @return bool
     */
    public function getCanManageBots(): bool
    {
        return $this->canManageBots;
    }

    /**
     * @return bool
     */
    public function getSupportsJoinRequestQueries(): bool
    {
        return $this->supportsJoinRequestQueries;
    }

    /**
     * @return string|null
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * @return String[]|null
     */
    public function getActiveUsernames(): ?array
    {
        return $this->activeUsernames;
    }

    /**
     * @return string|null
     */
    public function getInlineQueryPlaceholder(): ?string
    {
        return $this->inlineQueryPlaceholder;
    }
}

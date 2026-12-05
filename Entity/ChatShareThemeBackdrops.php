<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object contains a list of backdrops, which can be used as the background of a theme of the screen for sharing a link to a user or a chat.
 *
 * @see https://core.telegram.org/bots/api#chatsharethemebackdrops
 */
final class ChatShareThemeBackdrops
{
    /**
     * @param ChatShareThemeBackdrop[] $backdrops The list of backdrops
    */
    public function __construct
    (
         private array $backdrops
    ) {}
    
    /**
     * @return ChatShareThemeBackdrop[]
     */
    public function getBackdrops(): array
    {
        return $this->backdrops;
    }
}

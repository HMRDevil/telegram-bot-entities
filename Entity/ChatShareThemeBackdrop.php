<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object describes a backdrop, which can be used as the background of a theme of the screen for sharing a link to a user or a chat.
 *
 * @see https://core.telegram.org/bots/api#chatsharethemebackdrop
 */
final class ChatShareThemeBackdrop
{
    /**
     * @param int $id Unique identifier of the backdrop
     * @param string $name Name of the backdrop
     * @param UniqueGiftBackdropColors $colors Colors of the backdrop
    */
    public function __construct
    (
         private int $id,
         private string $name,
         private UniqueGiftBackdropColors $colors
    ) {}
    
    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return UniqueGiftBackdropColors
     */
    public function getColors(): UniqueGiftBackdropColors
    {
        return $this->colors;
    }
}

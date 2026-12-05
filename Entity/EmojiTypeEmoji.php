<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * A regular emoji.
 *
 * @see https://core.telegram.org/bots/api#emojitypeemoji
 */
final class EmojiTypeEmoji
{
    /**
     * @var string $type Type of the emoji, always “emoji”
     */
    private string $type = 'emoji';

    /**
     * @param string $emoji The emoji
    */
    public function __construct
    (
         private string $emoji
    ) {}

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return string
     */
    public function getEmoji(): string
    {
        return $this->emoji;
    }
}

<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * A custom emoji.
 *
 * @see https://core.telegram.org/bots/api#emojitypecustomemoji
 */
final class EmojiTypeCustomEmoji
{
    /**
     * @var string $type Type of the emoji, always “custom_emoji”
     */
    private string $type = 'custom_emoji';

    /**
     * @param string $customEmojiId Identifier of the custom emoji. Use getCustomEmojiStickers to get full information about the sticker.
    */
    public function __construct
    (
         private string $customEmojiId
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
    public function getCustomEmojiId(): string
    {
        return $this->customEmojiId;
    }
}

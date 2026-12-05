<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * The theme with emoji placed on a background.
 *
 * @see https://core.telegram.org/bots/api#chatsharethemeemoji
 */
final class ChatShareThemeEmoji
{
    /**
     * @var string $type Type of the theme, always “emoji”
     */
    private string $type = 'emoji';

    /**
     * @param EmojiType[] $emojis The emoji; 0-6 regular or custom emoji
     * @param int|null $backgroundBackdropId Optional. Identifier of the backdrop used as the background; omitted if the default background is used. Use getChatShareThemeBackdrops to get details about the backdrop.
    */
    public function __construct
    (
         private array $emojis,
         private ?int $backgroundBackdropId = null
    ) {}

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return EmojiType[]
     */
    public function getEmojis(): array
    {
        return $this->emojis;
    }

    /**
     * @return int|null
     */
    public function getBackgroundBackdropId(): ?int
    {
        return $this->backgroundBackdropId;
    }
}

<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * The theme based on a unique gift owned by the user or the chat.
 *
 * @see https://core.telegram.org/bots/api#chatsharethemeuniquegift
 */
final class ChatShareThemeUniqueGift
{
    /**
     * @var string $type Type of the theme, always “unique_gift”
     */
    private string $type = 'unique_gift';

    /**
     * @param UniqueGift $gift The gift
    */
    public function __construct
    (
         private UniqueGift $gift
    ) {}

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return UniqueGift
     */
    public function getGift(): UniqueGift
    {
        return $this->gift;
    }
}

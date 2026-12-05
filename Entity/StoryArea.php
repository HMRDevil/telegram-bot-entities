<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * Describes a clickable area on a story media.
 *
 * @see https://core.telegram.org/bots/api#storyarea
 */
final class StoryArea
{
    /**
     * @param AreaPosition $position Position of the area
     * @param StoryAreaType $type Type of the area
    */
    public function __construct
    (
         private AreaPosition $position,
         private StoryAreaType $type
    ) {}
    
    /**
     * @return AreaPosition
     */
    public function getPosition(): AreaPosition
    {
        return $this->position;
    }

    /**
     * @return StoryAreaType
     */
    public function getType(): StoryAreaType
    {
        return $this->type;
    }
}

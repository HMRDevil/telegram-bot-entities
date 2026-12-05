<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * Represents the content of a message with a shared widget to be sent as the result of an inline query. Currently, widgets can't be sent in response to inline queries in the production environment.
 *
 * @see https://core.telegram.org/bots/api#inputsharedwidgetmessagecontent
 */
final class InputSharedWidgetMessageContent
{
    /**
     * @param string $widgetId Unique identifier of the shared widget created by the bot
     * @param string|null $chatData Optional. Data of the widget, which is specific to the message, 0-1024 bytes
     * @param string|null $caption Optional. Widget caption, 0-1024 characters after entities parsing
     * @param string|null $parseMode Optional. Mode for parsing entities in the widget caption. See formatting options for more details.
     * @param MessageEntity[]|null $captionEntities Optional. List of special entities that appear in the caption, which can be specified instead of parse_mode
     * @param bool|null $showCaptionAboveMedia Optional. Pass True if the caption must be shown above the widget
    */
    public function __construct
    (
         private string $widgetId,
         private ?string $chatData = null,
         private ?string $caption = null,
         private ?string $parseMode = null,
         private ?array $captionEntities = null,
         private ?bool $showCaptionAboveMedia = null
    ) {}
    
    /**
     * @return string
     */
    public function getWidgetId(): string
    {
        return $this->widgetId;
    }

    /**
     * @return string|null
     */
    public function getChatData(): ?string
    {
        return $this->chatData;
    }

    /**
     * @return string|null
     */
    public function getCaption(): ?string
    {
        return $this->caption;
    }

    /**
     * @return string|null
     */
    public function getParseMode(): ?string
    {
        return $this->parseMode;
    }

    /**
     * @return MessageEntity[]|null
     */
    public function getCaptionEntities(): ?array
    {
        return $this->captionEntities;
    }

    /**
     * @return bool|null
     */
    public function getShowCaptionAboveMedia(): ?bool
    {
        return $this->showCaptionAboveMedia;
    }
}

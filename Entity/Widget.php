<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object describes an HTML widget.
 *
 * @see https://core.telegram.org/bots/api#widget
 */
final class Widget
{
    /**
     * @param string $html HTML code of the widget
     * @param string|null $id Optional. Unique identifier of the shared widget, which can be used to send the widget again using the method sendSharedWidget; omitted if the widget isn't shared
     * @param int|null $width Optional. Width of the widget in logical pixels; omitted if the widget must occupy the whole width of the message bubble
     * @param int|null $height Optional. Height of the widget in logical pixels; omitted if the height of the widget isn't fixed
     * @param string|null $publicData Optional. Public data of the widget, which is available wherever the widget is shown. All messages with a shared widget have the same public data.
     * @param string|null $chatData Optional. Data of the widget, which is specific to the message
    */
    public function __construct
    (
         private string $html,
         private ?string $id = null,
         private ?int $width = null,
         private ?int $height = null,
         private ?string $publicData = null,
         private ?string $chatData = null
    ) {}
    
    /**
     * @return string
     */
    public function getHtml(): string
    {
        return $this->html;
    }

    /**
     * @return string|null
     */
    public function getId(): ?string
    {
        return $this->id;
    }

    /**
     * @return int|null
     */
    public function getWidth(): ?int
    {
        return $this->width;
    }

    /**
     * @return int|null
     */
    public function getHeight(): ?int
    {
        return $this->height;
    }

    /**
     * @return string|null
     */
    public function getPublicData(): ?string
    {
        return $this->publicData;
    }

    /**
     * @return string|null
     */
    public function getChatData(): ?string
    {
        return $this->chatData;
    }
}

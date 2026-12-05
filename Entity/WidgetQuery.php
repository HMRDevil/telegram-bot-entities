<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object represents an incoming query from a widget in a message sent by the bot or via the bot. Use answerWidgetQuery to answer the query. Each user can send at most 5 queries per 5 seconds to the bot from all its widgets.
 *
 * @see https://core.telegram.org/bots/api#widgetquery
 */
final class WidgetQuery
{
    /**
     * @param string $id Unique identifier for this query
     * @param User $from Sender
     * @param string $chatInstance Global identifier, uniquely corresponding to the chat to which the message with the widget was sent
     * @param WidgetQueryType $type Type of the query
     * @param string $data Data of the query, 1-64 bytes
     * @param Chat|null $chat Optional. Chat with the message containing the widget; omitted if the widget is in an inline message
     * @param int|null $messageId Optional. Identifier of the message containing the widget; omitted if the widget is in an inline message
     * @param string|null $inlineMessageId Optional. Identifier of the inline message containing the widget
     * @param string|null $chatType Optional. For widgets in inline messages, type of the chat to which the message was sent. Can be either “sender” for a private chat with the inline query sender, “private”, “group”, “supergroup”, or “channel”.
     * @param string|null $widgetId Optional. Unique identifier of the shared widget, which sent the query; omitted if the widget isn't shared
    */
    public function __construct
    (
         private string $id,
         private User $from,
         private string $chatInstance,
         private WidgetQueryType $type,
         private string $data,
         private ?Chat $chat = null,
         private ?int $messageId = null,
         private ?string $inlineMessageId = null,
         private ?string $chatType = null,
         private ?string $widgetId = null
    ) {}
    
    /**
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * @return User
     */
    public function getFrom(): User
    {
        return $this->from;
    }

    /**
     * @return string
     */
    public function getChatInstance(): string
    {
        return $this->chatInstance;
    }

    /**
     * @return WidgetQueryType
     */
    public function getType(): WidgetQueryType
    {
        return $this->type;
    }

    /**
     * @return string
     */
    public function getData(): string
    {
        return $this->data;
    }

    /**
     * @return Chat|null
     */
    public function getChat(): ?Chat
    {
        return $this->chat;
    }

    /**
     * @return int|null
     */
    public function getMessageId(): ?int
    {
        return $this->messageId;
    }

    /**
     * @return string|null
     */
    public function getInlineMessageId(): ?string
    {
        return $this->inlineMessageId;
    }

    /**
     * @return string|null
     */
    public function getChatType(): ?string
    {
        return $this->chatType;
    }

    /**
     * @return string|null
     */
    public function getWidgetId(): ?string
    {
        return $this->widgetId;
    }
}

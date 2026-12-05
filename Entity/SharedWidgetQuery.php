<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object represents an incoming query from a forwarded message with a shared widget created by the bot. Use answerWidgetQuery to answer the query. Each user can send at most 5 queries per 5 seconds to the bot from all its widgets.
 *
 * @see https://core.telegram.org/bots/api#sharedwidgetquery
 */
final class SharedWidgetQuery
{
    /**
     * @param string $id Unique identifier for this query
     * @param User $from Sender
     * @param WidgetQueryType $type Type of the query
     * @param string $data Data of the query, 1-64 bytes
     * @param string $widgetId Unique identifier of the shared widget, which sent the query
    */
    public function __construct
    (
         private string $id,
         private User $from,
         private WidgetQueryType $type,
         private string $data,
         private string $widgetId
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
     * @return string
     */
    public function getWidgetId(): string
    {
        return $this->widgetId;
    }
}

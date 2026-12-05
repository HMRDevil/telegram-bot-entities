<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * The query contains data signed by a TON wallet of the user who sent the query. The data is signed for the domain bot<bot_id>, where <bot_id> is the identifier of the bot.
 *
 * @see https://core.telegram.org/bots/api#widgetquerytypesigndata
 */
final class WidgetQueryTypeSignData
{
    /**
     * @var string $type Type of the query, always “sign_data”
     */
    private string $type = 'sign_data';

    /**
     * @param WidgetQueryWallet $wallet The wallet that signed the data
     * @param string $signData JSON-serialized signed data
    */
    public function __construct
    (
         private WidgetQueryWallet $wallet,
         private string $signData
    ) {}

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return WidgetQueryWallet
     */
    public function getWallet(): WidgetQueryWallet
    {
        return $this->wallet;
    }

    /**
     * @return string
     */
    public function getSignData(): string
    {
        return $this->signData;
    }
}

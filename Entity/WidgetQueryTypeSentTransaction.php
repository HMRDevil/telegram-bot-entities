<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * The query notifies the bot about a transaction sent from a TON wallet of the user who sent the query.
 *
 * @see https://core.telegram.org/bots/api#widgetquerytypesenttransaction
 */
final class WidgetQueryTypeSentTransaction
{
    /**
     * @var string $type Type of the query, always “sent_transaction”
     */
    private string $type = 'sent_transaction';

    /**
     * @param WidgetQueryWallet $wallet The wallet from which the transaction was sent
     * @param string $msgHash Value of msg_hash of the transaction
    */
    public function __construct
    (
         private WidgetQueryWallet $wallet,
         private string $msgHash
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
    public function getMsgHash(): string
    {
        return $this->msgHash;
    }
}

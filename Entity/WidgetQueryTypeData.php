<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * The query contains data for the bot.
 *
 * @see https://core.telegram.org/bots/api#widgetquerytypedata
 */
final class WidgetQueryTypeData
{
    /**
     * @var string $type Type of the query, always “data”
     */
    private string $type = 'data';

    /**
     * @param TonWalletCard|null $walletCard Optional. TON wallet card of the user who sent the query, if it was sent to the bot along with the query
    */
    public function __construct
    (
         private ?TonWalletCard $walletCard = null
    ) {}

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return TonWalletCard|null
     */
    public function getWalletCard(): ?TonWalletCard
    {
        return $this->walletCard;
    }
}

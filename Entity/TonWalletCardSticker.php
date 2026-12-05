<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object describes a sticker on a TON wallet card.
 *
 * @see https://core.telegram.org/bots/api#tonwalletcardsticker
 */
final class TonWalletCardSticker
{
    /**
     * @param AreaPosition $position Position of the sticker on the card
     * @param TonNft $nft The NFT shown as the sticker
    */
    public function __construct
    (
         private AreaPosition $position,
         private TonNft $nft
    ) {}
    
    /**
     * @return AreaPosition
     */
    public function getPosition(): AreaPosition
    {
        return $this->position;
    }

    /**
     * @return TonNft
     */
    public function getNft(): TonNft
    {
        return $this->nft;
    }
}

<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object describes a TON wallet card, which is shown on the profile page of a user to everyone.
 *
 * @see https://core.telegram.org/bots/api#tonwalletcard
 */
final class TonWalletCard
{
    /**
     * @param string $address Address of the wallet
     * @param string $amount Balance of the wallet, in the smallest units of the cryptocurrency, as a decimal number
     * @param TonWalletCardSticker[] $stickers Stickers placed on the card
     * @param string|null $backgroundNftAddress Optional. Address of the NFT of one of the stickers, whose colors must be used for the card background; omitted if the default background must be used
    */
    public function __construct
    (
         private string $address,
         private string $amount,
         private array $stickers,
         private ?string $backgroundNftAddress = null
    ) {}
    
    /**
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }

    /**
     * @return string
     */
    public function getAmount(): string
    {
        return $this->amount;
    }

    /**
     * @return TonWalletCardSticker[]
     */
    public function getStickers(): array
    {
        return $this->stickers;
    }

    /**
     * @return string|null
     */
    public function getBackgroundNftAddress(): ?string
    {
        return $this->backgroundNftAddress;
    }
}

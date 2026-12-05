<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object describes a TON wallet of the user, which is used in a query from a widget.
 *
 * @see https://core.telegram.org/bots/api#widgetquerywallet
 */
final class WidgetQueryWallet
{
    /**
     * @param string $address Address of the wallet
     * @param string $amount Balance of the wallet, in the smallest units of the cryptocurrency, as a decimal number
     * @param string|null $publicKey Optional. Hex-encoded public key of the wallet; omitted if unknown
     * @param string|null $stateInit Optional. Base64-encoded serialized StateInit of the wallet contract; omitted if and only if public_key is omitted
    */
    public function __construct
    (
         private string $address,
         private string $amount,
         private ?string $publicKey = null,
         private ?string $stateInit = null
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
     * @return string|null
     */
    public function getPublicKey(): ?string
    {
        return $this->publicKey;
    }

    /**
     * @return string|null
     */
    public function getStateInit(): ?string
    {
        return $this->stateInit;
    }
}

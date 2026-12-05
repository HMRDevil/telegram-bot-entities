<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * Describes a service message about a transfer with a TON wallet.
 *
 * @see https://core.telegram.org/bots/api#tonwallettransfer
 */
final class TonWalletTransfer
{
    /**
     * @param string $transactionId Unique identifier of the transaction; may be empty if the transfer hasn't been sent yet
     * @param string $peerAddress Address of the transfer peer in the TON blockchain
     * @param string $amount The amount of transferred cryptocurrency, in the smallest units of the cryptocurrency, as a decimal number; negative for outgoing transfers
     * @param string|null $comment Optional. Comment added to the transfer; omitted if the comment is encrypted
    */
    public function __construct
    (
         private string $transactionId,
         private string $peerAddress,
         private string $amount,
         private ?string $comment = null
    ) {}
    
    /**
     * @return string
     */
    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    /**
     * @return string
     */
    public function getPeerAddress(): string
    {
        return $this->peerAddress;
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
    public function getComment(): ?string
    {
        return $this->comment;
    }
}

<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object represents an NFT in the TON blockchain.
 *
 * @see https://core.telegram.org/bots/api#tonnft
 */
final class TonNft
{
    /**
     * @param string $address Address of the NFT
     * @param string $index Index of the NFT among all NFTs from the collection as a decimal number
     * @param string $name Name of the NFT
     * @param string $description Description of the NFT
     * @param string|null $collectionAddress Optional. Address of the collection to which the NFT belongs; omitted if unknown
     * @param TonNftAttribute[]|null $attributes Optional. Attributes of the NFT
     * @param UniqueGift|null $gift Optional. The unique gift corresponding to the NFT
    */
    public function __construct
    (
         private string $address,
         private string $index,
         private string $name,
         private string $description,
         private ?string $collectionAddress = null,
         private ?array $attributes = null,
         private ?UniqueGift $gift = null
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
    public function getIndex(): string
    {
        return $this->index;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * @return string|null
     */
    public function getCollectionAddress(): ?string
    {
        return $this->collectionAddress;
    }

    /**
     * @return TonNftAttribute[]|null
     */
    public function getAttributes(): ?array
    {
        return $this->attributes;
    }

    /**
     * @return UniqueGift|null
     */
    public function getGift(): ?UniqueGift
    {
        return $this->gift;
    }
}

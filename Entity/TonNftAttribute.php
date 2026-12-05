<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object represents an attribute of an NFT in the TON blockchain.
 *
 * @see https://core.telegram.org/bots/api#tonnftattribute
 */
final class TonNftAttribute
{
    /**
     * @param string $traitType Trait type of the attribute
     * @param string $value Value of the attribute
    */
    public function __construct
    (
         private string $traitType,
         private string $value
    ) {}
    
    /**
     * @return string
     */
    public function getTraitType(): string
    {
        return $this->traitType;
    }

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
}

<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * An address in the TON blockchain.
 *
 * @see https://core.telegram.org/bots/api#richtexttonaddress
 */
final class RichTextTonAddress
{
    /**
     * @var string $type Type of the rich text, always “ton_address”
     */
    private string $type = 'ton_address';

    /**
     * @param RichText $text Text of the address
     * @param string $address The address
    */
    public function __construct
    (
         private RichText $text,
         private string $address
    ) {}
    
    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return RichText
     */
    public function getText(): RichText
    {
        return $this->text;
    }

    /**
     * @return string
     */
    public function getAddress(): string
    {
        return $this->address;
    }
}

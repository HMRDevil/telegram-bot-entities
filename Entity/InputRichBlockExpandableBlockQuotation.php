<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * A block quotation, corresponding to the HTML tag <blockquote> with the custom attribute "expandable".
 *
 * @see https://core.telegram.org/bots/api#inputrichblockexpandableblockquotation
 */
final class InputRichBlockExpandableBlockQuotation
{
    /**
     * @var string $type Type of the block, always “expandable_blockquote”
     */
    private string $type = 'expandable_blockquote';

    /**
     * @param InputRichBlock[] $blocks Content of the block
     * @param RichText|null $credit Optional. Credit of the block
    */
    public function __construct
    (
         private array $blocks,
         private ?RichText $credit = null
    ) {}

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return InputRichBlock[]
     */
    public function getBlocks(): array
    {
        return $this->blocks;
    }

    /**
     * @return RichText|null
     */
    public function getCredit(): ?RichText
    {
        return $this->credit;
    }
}

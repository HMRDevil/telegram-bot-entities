<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

/**
 * This object contains information about the quoted part of a message that is replied to by the given message.
 *
 * @see https://core.telegram.org/bots/api#textquote
 */
final class TextQuote
{
    /**
     * @param string $text Text of the quoted part of a message that is replied to by the given message; may be empty if the quote was chosen from a rich message
     * @param int $position Approximate quote position in the original message in UTF-16 code units as specified by the sender. For quotes from rich messages, it is the position in the text formed by joining plain texts of all quotable texts of the message, separated by line feeds.
     * @param MessageEntity[]|null $entities Optional. Special entities that appear in the quote. Currently, only bold, italic, underline, strikethrough, spoiler, custom_emoji, and date_time entities are kept in quotes.
     * @param RichText[]|null $richTexts Optional. Rich text of the quote if it was chosen from a rich message. May contain only plain text, RichTextBold, RichTextItalic, RichTextUnderline, RichTextStrikethrough, RichTextSpoiler, RichTextSubscript, RichTextSuperscript, RichTextDateTime, RichTextCustomEmoji, RichTextMathematicalExpression, and arrays of them.
     * @param true|null $isManual Optional. True, if the quote was chosen manually by the message sender. Otherwise, the quote was added automatically by the server.
    */
    public function __construct
    (
         private string $text,
         private int $position,
         private ?array $entities = null,
         private ?array $richTexts = null,
         private ?true $isManual = null
    ) {}
    
    /**
     * @return string
     */
    public function getText(): string
    {
        return $this->text;
    }

    /**
     * @return int
     */
    public function getPosition(): int
    {
        return $this->position;
    }

    /**
     * @return MessageEntity[]|null
     */
    public function getEntities(): ?array
    {
        return $this->entities;
    }

    /**
     * @return RichText[]|null
     */
    public function getRichTexts(): ?array
    {
        return $this->richTexts;
    }

    /**
     * @return true|null
     */
    public function getIsManual(): ?true
    {
        return $this->isManual;
    }
}

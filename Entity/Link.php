<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Entity;

use Phppride\TelegramBot\Trait\ValidateTelegramUrl;
use InvalidArgumentException;

/**
 * Represents an HTTP link.
 *
 * @see https://core.telegram.org/bots/api#link
 */
final class Link
{
    use ValidateTelegramUrl;

    /**
     * @param string $url URL of the link
     *
     * @throws InvalidArgumentException If the URL is not a supported link.
    */
    public function __construct(
        private string $url,
    ) {
        $this->validateWebUrl($this->url);
    }

    /**
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
}

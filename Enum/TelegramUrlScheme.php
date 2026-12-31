<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Enum;

/**
 * Supported URI schemes for Telegram URLs.
 */
enum TelegramUrlScheme: string
{
    case HTTPS = 'https';
    case HTTP = 'http';
    case TG = 'tg';

    /**
     * All Telegram-supported schemes including tg:// deep links.
     *
     * @return non-empty-list<string>
     */
    public static function allSupported(): array
    {
        return [self::HTTPS->value, self::HTTP->value, self::TG->value];
    }

    /**
     * Standard web schemes without deep links.
     *
     * @return non-empty-list<string>
     */
    public static function webOnly(): array
    {
        return [self::HTTPS->value, self::HTTP->value];
    }

    /**
     * Strict HTTPS-only scheme.
     *
     * @return non-empty-list<string>
     */
    public static function httpsOnly(): array
    {
        return [self::HTTPS->value];
    }
}

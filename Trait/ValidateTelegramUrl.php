<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Trait;

use Phppride\TelegramBot\Enum\TelegramUrlScheme;
use InvalidArgumentException;

/**
 * Provides URL validation according to Telegram API constraints.
 *
 * Supports three scheme profiles defined in the Telegram API documentation:
 * 1. Strictly HTTPS (`validateHttpsOnly`)
 * 2. HTTP and HTTPS (`validateWebUrl`)
 * 3. HTTP, HTTPS, and tg:// deep links (`validateSupportedUrl`)
 * Plus optional port restrictions for Bot API Webhooks (`validateTelegramWebhookUrl`).
 */
trait ValidateTelegramUrl
{
    /**
     * Ports officially supported by Telegram Bot API for webhooks.
     *
     * @var non-empty-list<int>
     */
    private const TELEGRAM_WEBHOOK_PORTS = [80, 88, 443, 8443];

    /**
     * Validates a strict HTTPS-only URL
     *
     * @param string $url The URL string to validate.
     *
     * @return void
     *
     * @throws InvalidArgumentException If the URL is invalid or does not use the https scheme.
     */
    private function validateHttpsOnly(string $url): void
    {
        $this->validateTelegramUrl($url, TelegramUrlScheme::httpsOnly());
    }

    /**
     * Validates a standard web URL allowing http and https schemes only
     *
     * @param string $url The URL string to validate.
     *
     * @return void
     *
     * @throws InvalidArgumentException If the URL is invalid or does not use http/https.
     */
    private function validateWebUrl(string $url): void
    {
        $this->validateTelegramUrl($url, TelegramUrlScheme::webOnly());
    }

    /**
     * Validates a general Telegram link URL allowing http, https, and tg schemes
     *
     * @param string $url The URL string to validate.
     *
     * @return void
     *
     * @throws InvalidArgumentException If the URL is invalid or uses an unsupported scheme.
     */
    private function validateSupportedUrl(string $url): void
    {
        $this->validateTelegramUrl($url, TelegramUrlScheme::allSupported());
    }

    /**
     * Validates a Telegram Bot API Webhook URL.
     *
     * Enforces HTTPS scheme and restricts custom ports to 80, 88, 443, and 8443.
     *
     * @param string $url The webhook URL string to validate.
     *
     * @return void
     *
     * @throws InvalidArgumentException If the URL is invalid, not HTTPS, or uses a disallowed port.
     */
    private function validateTelegramWebhookUrl(string $url): void
    {
        $this->validateTelegramUrl($url, TelegramUrlScheme::httpsOnly(), self::TELEGRAM_WEBHOOK_PORTS);
    }

    /**
     * Validates a URL against Telegram API constraints, allowed schemes, and optional port restrictions.
     *
     * @param string $url The URL string to validate.
     * @param non-empty-list<string> $allowedSchemes Lowercase list of allowed URI schemes.
     * @param list<int>|null $allowedPorts Optional list of allowed ports (null allows any valid port).
     *
     * @return void
     *
     * @throws InvalidArgumentException If the URL length is not between 5 and 2048 characters.
     * @throws InvalidArgumentException If the URL contains whitespace or line breaks.
     * @throws InvalidArgumentException If the URL is malformed or uses a disallowed scheme.
     * @throws InvalidArgumentException If a custom port is specified and not in the allowed list.
     * @throws InvalidArgumentException If the host is localhost or a private/reserved IP address.
     */
    private function validateTelegramUrl(
        string $url,
        array $allowedSchemes,
        ?array $allowedPorts = null,
    ): void {
        $length = strlen($url);
        if ($length < 5 || $length > 2048) {
            throw new InvalidArgumentException('Telegram URL length must be between 5 and 2048 characters.');
        }

        if (preg_match('/\s/u', $url) === 1) {
            throw new InvalidArgumentException('Telegram URL must not contain whitespace or line breaks.');
        }

        $parts = parse_url($url);
        if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException('Invalid Telegram URL format.');
        }

        $scheme = strtolower($parts['scheme']);
        if (!in_array($scheme, $allowedSchemes, true)) {
            throw new InvalidArgumentException(sprintf(
                'Unsupported URL scheme "%s". Allowed schemes: %s.',
                $scheme,
                implode(', ', $allowedSchemes)
            ));
        }

        if ($allowedPorts !== null && isset($parts['port']) && !in_array($parts['port'], $allowedPorts, true)) {
            throw new InvalidArgumentException(sprintf(
                'Unsupported port %d. Allowed ports: %s.',
                $parts['port'],
                implode(', ', $allowedPorts)
            ));
        }

        if ($scheme === TelegramUrlScheme::HTTP->value || $scheme === TelegramUrlScheme::HTTPS->value) {
            if (filter_var($url, FILTER_VALIDATE_URL) === false) {
                throw new InvalidArgumentException('Invalid HTTP/HTTPS URL.');
            }

            $host = strtolower(trim($parts['host'], '[]'));

            if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
                $isPublicIp = filter_var(
                    $host,
                    FILTER_VALIDATE_IP,
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
                );

                if ($isPublicIp === false) {
                    throw new InvalidArgumentException('Private and reserved IP addresses are not allowed.');
                }

                return;
            }

            if ($host === 'localhost'
                || str_ends_with($host, '.localhost')
                || str_ends_with($host, '.local')
                || !str_contains($host, '.')) {
                throw new InvalidArgumentException('Local domains are not supported by Telegram.');
            }
        }
    }
}

<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Trait;

use InvalidArgumentException;

/**
 * Provides validation for Telegram date-time format strings.
 *
 * @see https://telegram.org
 */
trait ValidateTelegramDateTimeFormat
{
    /**
     * Regular expression matching valid Telegram date-time format strings.
     *
     * Allowed formats:
     *  - "r" for relative time (e.g., "in 5 minutes")
     *  - A non-empty combination of:
     *    - "w" (day of the week)
     *    - "d" or "D" (date)
     *    - "t" or "T" (time)
     */
    private const DATE_TIME_FORMAT_PATTERN = '/^(?:r|(?!$)(?:w)?(?:[dD])?(?:[tT])?)$/';

    /**
     * Validates a Telegram date-time format string.
     *
     * @param string|null $dateTimeFormat Date-time format string (e.g., "r", "wDt", "dt") or null to use the default display.
     *
     * @throws InvalidArgumentException If the provided format string does not match the allowed Telegram specification.
     */
    private function validateDateTimeFormat(?string $dateTimeFormat): void
    {
        if ($dateTimeFormat === null) {
            return;
        }

        if (preg_match(self::DATE_TIME_FORMAT_PATTERN, $dateTimeFormat) !== 1) {
            throw new InvalidArgumentException(
                sprintf(
                    'Invalid Telegram date-time format "%s". Expected "r" or a non-empty combination of "w", "d"/"D", "t"/"T".',
                    $dateTimeFormat
                )
            );
        }
    }
}

<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Interface;

/*
 * Contract for string-backed enums that validate whether a given raw string matches one of their defined cases.
 */
interface CheckableEnum
{
    /**
     * Checks if the provided string value corresponds to a valid case of the enum.
     *
     * @param string $value String to validate.
     *
     * @return bool True if the value matches a valid enum case, false otherwise.
     */
    public static function check(string $value): bool;
}

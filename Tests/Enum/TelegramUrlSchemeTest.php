<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests\Enum;

use Phppride\TelegramBot\Enum\TelegramUrlScheme;
use PHPUnit\Framework\TestCase;

class TelegramUrlSchemeTest extends TestCase
{
    public function testSchemePresets(): void
    {
        $this->assertSame(['https', 'http', 'tg'], TelegramUrlScheme::allSupported());
        $this->assertSame(['https', 'http'], TelegramUrlScheme::webOnly());
        $this->assertSame(['https'], TelegramUrlScheme::httpsOnly());
    }
}

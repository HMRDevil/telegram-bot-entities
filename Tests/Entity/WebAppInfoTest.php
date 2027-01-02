<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests\Entity;

use Phppride\TelegramBot\Entity\WebAppInfo;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use Phppride\TelegramBot\Tests\DataProvider\UrlDataProvider;

class WebAppInfoTest extends TestCase
{
    #[DataProviderExternal(UrlDataProvider::class, 'httpOnlyUrlProvider')]
    #[DataProviderExternal(UrlDataProvider::class, 'tgUrlProvider')]
    #[DataProviderExternal(UrlDataProvider::class, 'notSupportedUrlProvider')]
    public function testConstructThrowsAnException(string $url): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new WebAppInfo($url);
    }

    #[DataProviderExternal(UrlDataProvider::class, 'httpsOnlyUrlProvider')]
    public function testGetUrl(string $url): void
    {
        $webApp = new WebAppInfo($url);

        $this->assertEquals($url, $webApp->getUrl());
    }
}

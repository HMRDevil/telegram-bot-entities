<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests\Entity;

use Phppride\TelegramBot\Entity\Link;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProviderExternal;
use Phppride\TelegramBot\Tests\DataProvider\UrlDataProvider;

class LinkTest extends TestCase
{
    #[DataProviderExternal(UrlDataProvider::class, 'tgUrlProvider')]
    #[DataProviderExternal(UrlDataProvider::class, 'notSupportedUrlProvider')]
    public function testConstructThrowsAnException(string $url): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Link($url);
    }

    #[DataProviderExternal(UrlDataProvider::class, 'webUrlProvider')]
    public function testGetUrl(string $url): void
    {
        $link = new Link($url);

        $this->assertEquals($url, $link->getUrl());
    }
}

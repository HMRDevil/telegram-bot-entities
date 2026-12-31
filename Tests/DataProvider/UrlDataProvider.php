<?php

declare(strict_types=1);

namespace Phppride\TelegramBot\Tests\DataProvider;

class UrlDataProvider
{
    public static function allSupportUrlProvider(): iterable
    {
        return [
            'HTTP link' => ['http://example.com'],
            'HTTPs link' => ['https://example.com'],
            'TG link' => ['tg://example'],
        ];
    }

    public static function httpsOnlyUrlProvider(): iterable
    {
        return [
            'HTTPS link' => ['https://example.com'],
        ];
    }

    public static function httpOnlyUrlProvider(): iterable
    {
        return [
            'HTTP link' => ['http://example.com'],
        ];
    }

    public static function webUrlProvider(): iterable
    {
        return [
            'HTTP link' => ['http://example.com'],
            'HTTPS link' => ['https://example.com'],
        ];
    }

    public static function tgUrlProvider(): iterable
    {
        return [
            'TG link' => ['tg://example'],
        ];
    }

    public static function notSupportedUrlProvider(): iterable
    {
        return [
            'random text' => ['text'],
            'Cyrillic link' => ['http://привет.рф'],
            'mailto link' => ['mailto:name@example.com'],
            'sub-domain localhost' => ['sub.localhost'],
        ];
    }
}

<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$dirs = [
    __DIR__ . '/Entity',
    ...array_filter([
        __DIR__ . '/Enum',
        __DIR__ . '/Interface',
        __DIR__ . '/Tests',
        __DIR__ . '/Trait',
    ], 'is_dir'),
];

return (new Config())
    ->setRiskyAllowed(false)
    ->setRules([
        '@PER-CS' => true
    ])
    // 💡 by default, Fixer looks for `*.php` files excluding `./vendor/` - here, you can groom this config
    ->setFinder(
        (new Finder())
            ->in($dirs)
    )
;

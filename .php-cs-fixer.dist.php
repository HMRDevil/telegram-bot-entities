<?php

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$dirs = [__DIR__ . '/Entity'];
if (is_dir(__DIR__ . '/Tests')) {
    $dirs[] = __DIR__ . '/Tests';
}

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

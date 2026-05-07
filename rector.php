<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\LevelSetList;
use Rector\Set\ValueObject\SetList;

return RectorConfig::configure()
    ->withDowngradeSets(php74: true)
    ->withPaths([
        __DIR__ . '/src',
        __DIR__ . '/tests',
    ])
;

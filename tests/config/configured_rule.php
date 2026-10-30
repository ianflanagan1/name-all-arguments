<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\NameAllArguments\NameAllArgumentsRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([NameAllArgumentsRector::class]);

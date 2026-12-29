<?php

declare(strict_types=1);

use IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withRules([MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector::class]);

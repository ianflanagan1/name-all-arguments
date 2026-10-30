<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function yuzu($flag, $a, $b) {}

function run(array $args)
{
    yuzu(true, ...$args);
}

?>

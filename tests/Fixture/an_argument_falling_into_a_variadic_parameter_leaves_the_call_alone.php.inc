<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function ponzu($flag, ...$rest) {}

function run($a, $b)
{
    ponzu(true, $a, $b);
    ponzu(true, extra: $a);
}

?>

<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function gyoza($flag, ...$rest) {}

function run($a, $b)
{
    gyoza(true, $a, $b);
    gyoza(true, extra: $a);
}

?>

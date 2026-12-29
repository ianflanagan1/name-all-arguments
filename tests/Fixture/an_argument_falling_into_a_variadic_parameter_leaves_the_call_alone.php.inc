<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ponzu($flag, ...$rest) {}

function run($a, $b)
{
    ponzu(true, $a, $b);
    ponzu(true, extra: $a);
}

?>

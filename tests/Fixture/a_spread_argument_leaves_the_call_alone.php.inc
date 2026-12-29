<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function yuzu($flag, $a, $b) {}

function run(array $args)
{
    yuzu(true, ...$args);
}

?>

<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function sudachi($flag) {}

function run($extra)
{
    sudachi(true, $extra);
}

?>

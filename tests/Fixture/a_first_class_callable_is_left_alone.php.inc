<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function shiso($a) {}

function run()
{
    $shiso = shiso(...);
}

?>

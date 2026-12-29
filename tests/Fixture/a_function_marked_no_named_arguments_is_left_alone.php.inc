<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

/**
 * @no-named-arguments
 */
function gari($a, $flag) {}

function run($a)
{
    gari($a, true);
}

?>

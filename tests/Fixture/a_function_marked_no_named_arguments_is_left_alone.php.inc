<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

/**
 * @no-named-arguments
 */
function gari($a, $flag) {}

function run($a)
{
    gari($a, true);
}

?>

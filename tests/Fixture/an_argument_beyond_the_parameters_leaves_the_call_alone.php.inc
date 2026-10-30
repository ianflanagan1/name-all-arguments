<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function sudachi($flag) {}

function run($extra)
{
    sudachi(true, $extra);
}

?>

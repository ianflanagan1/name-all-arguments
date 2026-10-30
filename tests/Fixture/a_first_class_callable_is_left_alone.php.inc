<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function shiso($a) {}

function run()
{
    $shiso = shiso(...);
}

?>

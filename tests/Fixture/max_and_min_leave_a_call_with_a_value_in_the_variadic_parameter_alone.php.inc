<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function run($n)
{
    max(0, $n);
    max($n, 0);
    min($n, 5);
    min(5, $n);
    max(1, 2, $n);
}

?>

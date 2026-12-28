<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tsubu($a, $c) {}
function kazu($a, $b) {}

function run($b)
{
    kazu(tsubu(1, $b), $b);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tsubu($a, $c) {}
function kazu($a, $b) {}

function run($b)
{
    kazu(tsubu(a: 1, c: $b), $b);
}

?>

<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tsubu($a) {}
function kazu($a, $b) {}

function run($b)
{
    kazu(tsubu(1), $b);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tsubu($a) {}
function kazu($a, $b) {}

function run($b)
{
    kazu(tsubu(a: 1), $b);
}

?>

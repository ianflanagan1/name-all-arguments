<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function buri($a, $b, $c) {}

function run($a, $b, $c)
{
    buri($a, c: $c, b: $b);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function buri($a, $b, $c) {}

function run($a, $b, $c)
{
    buri(a: $a, b: $b, c: $c);
}

?>

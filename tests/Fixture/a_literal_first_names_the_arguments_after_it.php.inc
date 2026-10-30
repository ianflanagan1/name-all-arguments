<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tara($flag, $a, $b) {}

function run($a, $b)
{
    tara(true, $a, $b);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tara($flag, $a, $b) {}

function run($a, $b)
{
    tara(flag: true, a: $a, b: $b);
}

?>

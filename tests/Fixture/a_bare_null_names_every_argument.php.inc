<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function kani($a, $value) {}

function run($a)
{
    kani($a, null);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function kani($a, $value) {}

function run($a)
{
    kani(a: $a, value: null);
}

?>

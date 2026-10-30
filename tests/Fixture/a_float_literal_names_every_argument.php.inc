<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function aji($a, $value) {}

function run($a)
{
    aji($a, 1.5);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function aji($a, $value) {}

function run($a)
{
    aji(a: $a, value: 1.5);
}

?>

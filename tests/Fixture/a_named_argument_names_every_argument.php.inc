<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function sake($a, $b) {}

function run($a, $b)
{
    sake($a, b: $b);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function sake($a, $b) {}

function run($a, $b)
{
    sake(a: $a, b: $b);
}

?>

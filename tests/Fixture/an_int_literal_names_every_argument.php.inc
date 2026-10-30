<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function uni($a, $value) {}

function run($a)
{
    uni($a, 0);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function uni($a, $value) {}

function run($a)
{
    uni(a: $a, value: 0);
}

?>

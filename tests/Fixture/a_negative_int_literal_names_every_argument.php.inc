<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function saba($a, $value) {}

function run($a)
{
    saba($a, -1);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function saba($a, $value) {}

function run($a)
{
    saba(a: $a, value: -1);
}

?>

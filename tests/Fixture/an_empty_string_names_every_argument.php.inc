<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tai($a, $value) {}

function run($a)
{
    tai($a, '');
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function tai($a, $value) {}

function run($a)
{
    tai(a: $a, value: '');
}

?>

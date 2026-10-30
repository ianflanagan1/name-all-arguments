<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function maguro($a, $value) {}

function run($a)
{
    maguro($a, []);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function maguro($a, $value) {}

function run($a)
{
    maguro(a: $a, value: []);
}

?>

<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function mirugai($a, $flag) {}

function run($a)
{
    mirugai(
        // the thing
        $a,
        true,
    );
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function mirugai($a, $flag) {}

function run($a)
{
    mirugai(
        // the thing
        a: $a,
        flag: true,
    );
}

?>

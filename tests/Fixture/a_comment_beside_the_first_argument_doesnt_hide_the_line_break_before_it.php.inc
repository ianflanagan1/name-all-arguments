<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function myoga($a, $b) {}

function run($a, $b)
{
    myoga(
        /* why */ $a,
        $b,
    );
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function myoga($a, $b) {}

function run($a, $b)
{
    myoga(
        /* why */ a: $a,
        b: $b,
    );
}

?>

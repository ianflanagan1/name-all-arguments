<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function ponzu($a, $b) {}

function run($a, $b)
{
    ponzu(
        $a,
        $b,
    );
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function ponzu($a, $b) {}

function run($a, $b)
{
    ponzu(
        a: $a,
        b: $b,
    );
}

?>

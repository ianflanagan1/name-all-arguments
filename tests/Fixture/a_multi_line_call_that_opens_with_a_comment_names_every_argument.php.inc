<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function ponzu($a, $b) {}

function run($a, $b)
{
    ponzu( // why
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
    ponzu( // why
        a: $a,
        b: $b,
    );
}

?>

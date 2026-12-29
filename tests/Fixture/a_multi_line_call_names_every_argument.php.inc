<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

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

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ponzu($a, $b) {}

function run($a, $b)
{
    ponzu(
        a: $a,
        b: $b,
    );
}

?>

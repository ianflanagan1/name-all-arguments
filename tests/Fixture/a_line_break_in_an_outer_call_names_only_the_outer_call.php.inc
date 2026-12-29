<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ponzu($a, $b) {}

function run($a, $b)
{
    ponzu(
        ponzu($a, $b),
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
        a: ponzu($a, $b),
        b: $b,
    );
}

?>

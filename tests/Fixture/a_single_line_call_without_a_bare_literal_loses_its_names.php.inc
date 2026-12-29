<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ponzu($a, $b) {}

function run($a, $b)
{
    ponzu(a: $a, b: $b);
    ponzu($a, b: $b);
    ponzu(b: $b, a: $a);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ponzu($a, $b) {}

function run($a, $b)
{
    ponzu($a, $b);
    ponzu($a, $b);
    ponzu($a, $b);
}

?>

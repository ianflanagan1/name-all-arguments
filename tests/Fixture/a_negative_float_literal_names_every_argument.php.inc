<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function iwashi($a, $value) {}

function run($a)
{
    iwashi($a, -1.5);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function iwashi($a, $value) {}

function run($a)
{
    iwashi(a: $a, value: -1.5);
}

?>

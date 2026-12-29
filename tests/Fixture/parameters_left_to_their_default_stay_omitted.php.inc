<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function kaki($a, $b = 1, $c = 2, $d = 3) {}

function run($a)
{
    kaki($a, c: true);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function kaki($a, $b = 1, $c = 2, $d = 3) {}

function run($a)
{
    kaki(a: $a, c: true);
}

?>

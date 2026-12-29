<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function anago($a, $flag = false, ...$rest) {}

function run($a)
{
    anago($a, true);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function anago($a, $flag = false, ...$rest) {}

function run($a)
{
    anago(a: $a, flag: true);
}

?>

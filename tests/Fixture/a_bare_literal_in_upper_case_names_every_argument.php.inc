<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ebi($a, $value) {}

function run($a)
{
    ebi($a, TRUE);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ebi($a, $value) {}

function run($a)
{
    ebi(a: $a, value: TRUE);
}

?>

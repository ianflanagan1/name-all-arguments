<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ika($a, $value) {}

function run($a)
{
    ika($a, false);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function ika($a, $value) {}

function run($a)
{
    ika(a: $a, value: false);
}

?>

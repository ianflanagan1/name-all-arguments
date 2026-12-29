<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function tako($a, $value) {}

function run($a)
{
    tako($a, true);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function tako($a, $value) {}

function run($a)
{
    tako(a: $a, value: true);
}

?>

<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function uni($a, $value) {}

function run($a)
{
    uni($a, 0);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function uni($a, $value) {}

function run($a)
{
    uni(a: $a, value: 0);
}

?>

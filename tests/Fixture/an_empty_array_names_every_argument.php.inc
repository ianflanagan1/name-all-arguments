<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function maguro($a, $value) {}

function run($a)
{
    maguro($a, []);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function maguro($a, $value) {}

function run($a)
{
    maguro(a: $a, value: []);
}

?>

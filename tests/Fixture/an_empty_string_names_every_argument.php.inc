<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function tai($a, $value) {}

function run($a)
{
    tai($a, '');
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function tai($a, $value) {}

function run($a)
{
    tai(a: $a, value: '');
}

?>

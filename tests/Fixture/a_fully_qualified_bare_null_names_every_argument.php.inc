<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function hotate($a, $value) {}

function run($a)
{
    hotate($a, \null);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function hotate($a, $value) {}

function run($a)
{
    hotate(a: $a, value: \null);
}

?>

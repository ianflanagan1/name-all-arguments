<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function saba($a, $value) {}

function run($a)
{
    saba($a, -1);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function saba($a, $value) {}

function run($a)
{
    saba(a: $a, value: -1);
}

?>

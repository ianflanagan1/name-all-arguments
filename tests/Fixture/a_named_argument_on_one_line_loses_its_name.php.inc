<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function sake($a, $b) {}

function run($a, $b)
{
    sake($a, b: $b);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function sake($a, $b) {}

function run($a, $b)
{
    sake($a, $b);
}

?>

<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function hamachi($a, $value) {}

function run($a)
{
    hamachi($a, "");
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function hamachi($a, $value) {}

function run($a)
{
    hamachi(a: $a, value: "");
}

?>

<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function mirugai($a, $flag) {}

function run($a)
{
    mirugai(
        // the thing
        $a,
        true,
    );
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function mirugai($a, $flag) {}

function run($a)
{
    mirugai(
        // the thing
        a: $a,
        flag: true,
    );
}

?>

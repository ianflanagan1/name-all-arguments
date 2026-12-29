<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function umeboshi($a, $b, $c) {}

function run($a, $b, $c)
{
    umeboshi(
        c: $c,
        b: $b,
        a: $a,
    );
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function umeboshi($a, $b, $c) {}

function run($a, $b, $c)
{
    umeboshi(
        a: $a,
        b: $b,
        c: $c,
    );
}

?>

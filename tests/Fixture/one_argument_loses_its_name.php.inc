<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function sansho($a) {}

function run($a)
{
    sansho(a: $a);
    sansho(a: true);
    sansho(
        // the reason
        a: $a
            ? [
                1,
            ]
            : [],
    );
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function sansho($a) {}

function run($a)
{
    sansho($a);
    sansho(true);
    sansho(
        // the reason
        $a
            ? [
                1,
            ]
            : [],
    );
}

?>

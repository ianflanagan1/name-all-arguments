<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

const LIMIT = 3;
final class Nori
{
    public const SIZE = 2;
}
function shari($a, $b) {}

function run($a)
{
    shari($a, $b);
    shari($a, 'text');
    shari($a, "text");
    shari($a, LIMIT);
    shari($a, Nori::SIZE);
    shari($a, $a + 1);
    shari($a, +1);
    shari($a, -LIMIT);
    shari($a, [1]);
    shari($a, true && $a);
    shari($a, (int) $a);
}

?>

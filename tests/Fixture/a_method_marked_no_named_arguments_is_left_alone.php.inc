<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

final class Shoga
{
    /**
     * @no-named-arguments
     */
    public static function assertSame($expected, $actual) {}
}

function run($actual)
{
    Shoga::assertSame(1, $actual);
}

?>

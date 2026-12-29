<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run($unknown, $callable, $box, string $method, string $class, $item)
{
    $unknown->put($item, true);
    $callable($item, true);
    $box->$method($item, true);
    new $class($item, true);
    $unknown?->put($item, true);
}

?>

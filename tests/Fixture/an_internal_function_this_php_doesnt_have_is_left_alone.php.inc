<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run($id, $query)
{
    yaz_scan($id, $query, $query, []);
}

?>

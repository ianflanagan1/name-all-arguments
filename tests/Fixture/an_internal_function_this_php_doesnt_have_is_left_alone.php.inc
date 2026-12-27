<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function run($id, $query)
{
    yaz_scan($id, $query, $query, []);
}

?>

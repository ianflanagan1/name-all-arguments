<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function run(\SessionHandlerInterface $handler)
{
    session_set_save_handler($handler, true);
}

?>

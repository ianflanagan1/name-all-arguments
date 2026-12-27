<?php

namespace IanFlanagan\RectorRules\NameAllArguments\Tests\Fixture;

function run(\Yaf_Config_Ini $config, string $name)
{
    $config->set($name, 1);
}

?>

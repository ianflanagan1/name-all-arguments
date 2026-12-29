<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run(\Yaf_Config_Ini $config, string $name)
{
    $config->set($name, 1);
}

?>

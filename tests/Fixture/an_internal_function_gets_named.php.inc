<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run($value, array $values)
{
    in_array($value, $values, true);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run($value, array $values)
{
    in_array(needle: $value, haystack: $values, strict: true);
}

?>

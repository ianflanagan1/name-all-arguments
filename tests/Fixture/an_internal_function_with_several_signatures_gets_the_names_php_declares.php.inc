<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run(string $name, string $value, array $values)
{
    max([]);
    array_rand($values, 2);
    setcookie($name, $value, 0);
    strtr($value, []);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function run(string $name, string $value, array $values)
{
    max([]);
    array_rand(array: $values, num: 2);
    setcookie(name: $name, value: $value, expires_or_options: 0);
    strtr(string: $value, from: []);
}

?>

<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

final class Awabi
{
    public static function make($item, $count) {}
}

function run($item)
{
    Awabi::make($item, 1);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

final class Awabi
{
    public static function make($item, $count) {}
}

function run($item)
{
    Awabi::make(item: $item, count: 1);
}

?>

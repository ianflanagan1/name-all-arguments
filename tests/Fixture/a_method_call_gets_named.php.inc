<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

final class Ikura
{
    public function put($item, $count) {}
}

function run(Ikura $ikura, $item)
{
    $ikura->put($item, 1);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

final class Ikura
{
    public function put($item, $count) {}
}

function run(Ikura $ikura, $item)
{
    $ikura->put(item: $item, count: 1);
}

?>

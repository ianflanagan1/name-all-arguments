<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

final class Sazae
{
    public function __construct(private int $size, private ?string $label) {}
}

function run(int $size)
{
    new Sazae($size, null);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

final class Sazae
{
    public function __construct(private int $size, private ?string $label) {}
}

function run(int $size)
{
    new Sazae(size: $size, label: null);
}

?>

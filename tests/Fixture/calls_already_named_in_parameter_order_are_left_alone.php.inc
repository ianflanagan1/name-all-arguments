<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function negi($a, $value) {}
final class Daikon
{
    public function __construct(private int $size, private ?string $label) {}

    public function put($item, $count) {}

    public static function make($item, $count) {}
}

function run(Daikon $daikon, $a, $item, array $values)
{
    negi(a: $a, value: true);
    $daikon->put(item: $item, count: 1);
    Daikon::make(item: $item, count: 1);
    new Daikon(size: 1, label: null);
    in_array(needle: $a, haystack: $values, strict: true);
}

?>

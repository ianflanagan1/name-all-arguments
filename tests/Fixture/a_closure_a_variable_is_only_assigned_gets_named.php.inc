<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

$file = static function (int $price, int $quantity): int { return $price * $quantity; };
$file(5, 3);
$file(price: $price, quantity: $quantity);
$file(
    $price,
    $quantity,
);

function run(int $n)
{
    $total = fn (int $price, int $quantity): int => $price * $quantity;
    $total(5, $n);
    $arrow = fn (int $x) => fn () => $total($x, 3);
    $closure = function () use ($total) {
        $total(5, 3);
    };
}

function last()
{
    return 1;
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

$file = static function (int $price, int $quantity): int { return $price * $quantity; };
$file(price: 5, quantity: 3);
$file($price, $quantity);
$file(
    price: $price,
    quantity: $quantity,
);

function run(int $n)
{
    $total = fn (int $price, int $quantity): int => $price * $quantity;
    $total(price: 5, quantity: $n);
    $arrow = fn (int $x) => fn () => $total(price: $x, quantity: 3);
    $closure = function () use ($total) {
        $total(price: 5, quantity: 3);
    };
}

function last()
{
    return 1;
}

?>

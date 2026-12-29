<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

use Closure;

final class Totals
{
    /** @var Closure(int $price, int $quantity): int */
    private Closure $total;

    /** @var ?Closure(int $price, int $quantity): int */
    private static ?Closure $shared = null;

    /** @param Closure(int $price, int $quantity): int $total */
    public function print(Closure $total)
    {
        $total(5, 3);
        ($this->total)(5, 3);
        (self::$shared)(5, 3);
        $arrow = fn () => $total(5, 3);
    }
}

/** @param null|Closure(int $price, int ...$quantities): int $total */
function printTotal(?Closure $total)
{
    $total(5);
    $total(5, 3);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

use Closure;

final class Totals
{
    /** @var Closure(int $price, int $quantity): int */
    private Closure $total;

    /** @var ?Closure(int $price, int $quantity): int */
    private static ?Closure $shared = null;

    /** @param Closure(int $price, int $quantity): int $total */
    public function print(Closure $total)
    {
        $total(price: 5, quantity: 3);
        ($this->total)(price: 5, quantity: 3);
        (self::$shared)(price: 5, quantity: 3);
        $arrow = fn () => $total(price: 5, quantity: 3);
    }
}

/** @param null|Closure(int $price, int ...$quantities): int $total */
function printTotal(?Closure $total)
{
    $total(5);
    $total(5, 3);
}

?>

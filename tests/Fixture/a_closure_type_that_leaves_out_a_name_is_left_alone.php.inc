<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

use Closure;

final class Totals
{
    /** @var Closure(int $price, int): int */
    private Closure $partly;

    private Closure $plain;

    /** @var Closure(int, int): int */
    private static Closure $unnamed;

    /**
     * @param Closure(int, int): int $total
     * @param Closure(int $price, int): int $partly
     */
    public function print(Closure $total, Closure $partly, Closure $plain, string $name)
    {
        $total(5, 3);
        $partly(5, 3);
        $plain(5, 3);
        ($this->partly)(5, 3);
        ($this->plain)(5, 3);
        ($this->undeclared)(5, 3);
        ($this->$name)(5, 3);
        (self::$unnamed)(5, 3);
        (self::$undeclared)(5, 3);
        (self::$$name)(5, 3);
        ($this::$unnamed)(5, 3);
    }
}

/**
 * @template T of Closure(int $price, int $quantity): int
 * @param T $total
 */
function printTotal(Closure $total)
{
    $total(5, 3);
}

?>

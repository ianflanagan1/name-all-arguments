<?php

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests\Fixture;

function twice(bool $is)
{
    $f = fn (int $a, int $b) => $a;
    if ($is) {
        $f = fn (int $c, int $d) => $c;
    }
    $f(1, 2);
}

function chosen(bool $is)
{
    $f = $is ? fn (int $a, int $b) => $a : fn (int $c, int $d) => $c;
    $f(1, 2);
    $g ??= fn (int $a, int $b) => $a;
    $g(1, 2);
}

function byReference()
{
    $f = fn (int $a, int $b) => $a;
    $change = function () use (&$f) {
        $f(1, 2);
        $f = fn (int $c, int $d) => $c;
    };
    $f(1, 2);
    $g = fn (int $a, int $b) => $a;
    $h = &$g;
    $g(1, 2);
    $h(1, 2);
}

function set(array $closures)
{
    $a = fn (int $a, int $b) => $a;
    foreach ($closures as $k => $a) {
        $a(1, 2);
    }
    $b = fn (int $a, int $b) => $a;
    [$b, , [$c]] = $closures;
    $b(1, 2);
    $c(1, 2);
    $d = fn (int $a, int $b) => $a;
    list($d) = $closures;
    $d(1, 2);
    static $e;
    $e = fn (int $a, int $b) => $a;
    $e(1, 2);
    global $i;
    $i = fn (int $a, int $b) => $a;
    $i(1, 2);
    $j = fn (int $a, int $b) => $a;
    foreach ($closures as $j => $value) {
        $j(1, 2);
    }
    $l = fn (int $a, int $b) => $a;
    try {
    } catch (\Exception $l) {
    }
    $l(1, 2);
}

function reassigned($f, string $name)
{
    $f = fn (int $a, int $b) => $a;
    $f(1, 2);
    $$name(1, 2);
    $unset(1, 2);
}

function notCaptured()
{
    $f = fn (int $a, int $b) => $a;
    $closure = function () {
        $f(1, 2);
    };
    $parameter = fn ($f) => $f(1, 2);
}

function replaced(\Closure $other)
{
    $f = fn (int $a, int $b) => $a;
    $f ??= $other;
    $f(1, 2);
    $g = fn (int $a, int $b) => $a;
    $g = &$other;
    $g(1, 2);
}

/** @param \Closure(\Closure(int $price, int $quantity): int): int $run */
function parameterOfAClosure(\Closure $run)
{
    $run(function ($total) {
        return $total(5, 3);
    });
    $run(fn ($total) => $total(5, 3));
}

/** @param \Closure(int $c, int $d): int $other */
function typed(\Closure $other, bool $is)
{
    $f = fn (int $a, int $b) => $a;
    if ($is) {
        $f = &$other;
    }
    $f(1, 2);
    $g = fn (int $a, int $b) => $a;
    foreach ([fn (int $c, int $d) => $c, fn (int $e, int $f) => $e] as $g) {
        $g(1, 2);
    }
    $h = fn (int $a, int $b) => $a;
    [$h] = [$is ? $other : fn (int $e, int $f) => $e];
    $h(1, 2);
}

/** @param \Closure(\Closure(int $price, int $quantity): int): int $run */
function take(\Closure $run)
{
}

take(function ($total) {
    return $total(5, 3);
});
take(function (\Closure $total) {
    return $total(5, 3);
});
take(fn ($total) => $total(5, 3));

$undefined(1, 2);

/** @var \Closure(int $a, int $b): int $included */
$included(1, 2);

?>

<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameAllArguments\Tests;

use IanFlanagan\RectorRules\NameAllArguments\Argument;
use IanFlanagan\RectorRules\NameAllArguments\ArgumentNamer;
use IanFlanagan\RectorRules\NameAllArguments\NamedArgument;
use IanFlanagan\RectorRules\NameAllArguments\Parameter;
use PHPUnit\Framework\TestCase;

final class ArgumentNamerTest extends TestCase
{
    public function test_arguments_without_a_name_or_a_bare_literal_are_left_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->name(
            parameters: [self::parameter('a'), self::parameter('b')],
            arguments: [self::expression(), self::expression()],
        ));
    }

    public function test_a_bare_literal_names_every_argument(): void
    {
        $this->assertEquals(
            [new NamedArgument(position: 0, name: 'a'), new NamedArgument(position: 1, name: 'flag')],
            (new ArgumentNamer())->name(
                parameters: [self::parameter('a'), self::parameter('flag')],
                arguments: [self::expression(), self::literal()],
            ),
        );
    }

    public function test_a_named_argument_names_every_argument(): void
    {
        $this->assertEquals(
            [new NamedArgument(position: 0, name: 'a'), new NamedArgument(position: 1, name: 'b')],
            (new ArgumentNamer())->name(
                parameters: [self::parameter('a'), self::parameter('b')],
                arguments: [self::expression(), self::named('b')],
            ),
        );
    }

    public function test_arguments_that_are_already_named_in_parameter_order_keep_their_names_and_order(): void
    {
        $this->assertEquals(
            [new NamedArgument(position: 0, name: 'a'), new NamedArgument(position: 1, name: 'b')],
            (new ArgumentNamer())->name(
                parameters: [self::parameter('a'), self::parameter('b')],
                arguments: [self::named('a'), self::named('b')],
            ),
        );
    }

    public function test_named_arguments_are_put_in_parameter_order(): void
    {
        $this->assertEquals(
            [
                new NamedArgument(position: 0, name: 'a'),
                new NamedArgument(position: 2, name: 'b'),
                new NamedArgument(position: 1, name: 'c'),
            ],
            (new ArgumentNamer())->name(
                parameters: [self::parameter('a'), self::parameter('b'), self::parameter('c')],
                arguments: [self::expression(), self::named('c'), self::named('b')],
            ),
        );
    }

    public function test_parameters_without_an_argument_stay_omitted(): void
    {
        $this->assertEquals(
            [new NamedArgument(position: 0, name: 'a'), new NamedArgument(position: 1, name: 'c')],
            (new ArgumentNamer())->name(
                parameters: [self::parameter('a'), self::parameter('b'), self::parameter('c'), self::parameter('d')],
                arguments: [self::expression(), self::named('c')],
            ),
        );
    }

    public function test_a_variadic_parameter_no_argument_reaches_doesnt_stop_the_naming(): void
    {
        $this->assertEquals(
            [new NamedArgument(position: 0, name: 'flag')],
            (new ArgumentNamer())->name(
                parameters: [self::parameter('flag'), self::variadic('rest')],
                arguments: [self::literal()],
            ),
        );
    }

    public function test_a_spread_argument_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->name(
            parameters: [self::parameter('flag'), self::parameter('b')],
            arguments: [self::literal(), self::spread()],
        ));
    }

    public function test_a_positional_argument_falling_into_a_variadic_parameter_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->name(
            parameters: [self::parameter('flag'), self::variadic('rest')],
            arguments: [self::literal(), self::expression()],
        ));
    }

    public function test_a_named_argument_matching_no_parameter_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->name(
            parameters: [self::parameter('flag'), self::variadic('rest')],
            arguments: [self::literal(), self::named('extra')],
        ));
    }

    public function test_a_named_argument_naming_a_variadic_parameter_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->name(
            parameters: [self::parameter('flag'), self::variadic('rest')],
            arguments: [self::literal(), self::named('rest')],
        ));
    }

    public function test_an_argument_beyond_the_parameters_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->name(
            parameters: [self::parameter('flag')],
            arguments: [self::literal(), self::expression()],
        ));
    }

    public function test_an_argument_naming_a_parameter_already_given_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->name(
            parameters: [self::parameter('a'), self::parameter('b')],
            arguments: [self::expression(), self::named('a')],
        ));
    }

    private static function parameter(string $name): Parameter
    {
        return new Parameter(name: $name, isVariadic: false);
    }

    private static function variadic(string $name): Parameter
    {
        return new Parameter(name: $name, isVariadic: true);
    }

    private static function expression(): Argument
    {
        return new Argument(name: null, isBareLiteral: false, isSpread: false);
    }

    private static function literal(): Argument
    {
        return new Argument(name: null, isBareLiteral: true, isSpread: false);
    }

    private static function named(string $name): Argument
    {
        return new Argument(name: $name, isBareLiteral: false, isSpread: false);
    }

    private static function spread(): Argument
    {
        return new Argument(name: null, isBareLiteral: false, isSpread: true);
    }
}

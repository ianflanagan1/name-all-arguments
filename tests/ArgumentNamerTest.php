<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests;

use IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Argument;
use IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\ArgumentNamer;
use IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Parameter;
use IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\PlacedArgument;
use PHPUnit\Framework\TestCase;

final class ArgumentNamerTest extends TestCase
{
    public function test_a_single_line_call_without_a_bare_literal_names_none(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: null), new PlacedArgument(position: 1, name: null)],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b')],
                arguments: [self::expression(), self::expression()],
                isMultiLine: false,
            ),
        );
    }

    public function test_a_single_line_call_without_a_bare_literal_loses_its_names(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: null), new PlacedArgument(position: 1, name: null)],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b')],
                arguments: [self::expression(), self::named('b')],
                isMultiLine: false,
            ),
        );
    }

    public function test_a_bare_literal_names_every_argument(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: 'a'), new PlacedArgument(position: 1, name: 'flag')],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('flag')],
                arguments: [self::expression(), self::literal()],
                isMultiLine: false,
            ),
        );
    }

    public function test_a_multi_line_call_names_every_argument(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: 'a'), new PlacedArgument(position: 1, name: 'b')],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b')],
                arguments: [self::expression(), self::expression()],
                isMultiLine: true,
            ),
        );
    }

    public function test_one_argument_is_not_named_on_one_line(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: null)],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b')],
                arguments: [self::named('a')],
                isMultiLine: false,
            ),
        );
    }

    public function test_one_argument_is_not_named_on_a_line_of_its_own(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: null)],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a')],
                arguments: [self::named('a')],
                isMultiLine: true,
            ),
        );
    }

    public function test_one_bare_literal_is_not_named(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: null)],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('flag')],
                arguments: [self::literal()],
                isMultiLine: false,
            ),
        );
    }

    public function test_one_argument_is_named_when_the_call_leaves_out_a_parameter_before_it(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: 'b')],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b')],
                arguments: [self::named('b')],
                isMultiLine: false,
            ),
        );
    }

    public function test_every_argument_is_named_when_the_call_leaves_out_a_parameter_between_them(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: 'a'), new PlacedArgument(position: 1, name: 'c')],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b'), self::parameter('c'), self::parameter('d')],
                arguments: [self::expression(), self::named('c')],
                isMultiLine: false,
            ),
        );
    }

    public function test_leaving_out_the_last_parameters_names_none(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: null), new PlacedArgument(position: 1, name: null)],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b'), self::parameter('c')],
                arguments: [self::expression(), self::expression()],
                isMultiLine: false,
            ),
        );
    }

    public function test_arguments_are_put_in_parameter_order_when_they_are_named(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: 'a'), new PlacedArgument(position: 2, name: 'b'), new PlacedArgument(position: 1, name: 'c')],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b'), self::parameter('c')],
                arguments: [self::expression(), self::named('c'), self::named('b')],
                isMultiLine: true,
            ),
        );
    }

    public function test_arguments_are_put_in_parameter_order_when_their_names_are_removed(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: null), new PlacedArgument(position: 2, name: null), new PlacedArgument(position: 1, name: null)],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('b'), self::parameter('c')],
                arguments: [self::expression(), self::named('c'), self::named('b')],
                isMultiLine: false,
            ),
        );
    }

    public function test_a_variadic_parameter_no_argument_reaches_doesnt_stop_the_naming(): void
    {
        $this->assertEquals(
            [new PlacedArgument(position: 0, name: 'a'), new PlacedArgument(position: 1, name: 'flag')],
            (new ArgumentNamer())->place(
                parameters: [self::parameter('a'), self::parameter('flag'), self::variadic('rest')],
                arguments: [self::expression(), self::literal()],
                isMultiLine: false,
            ),
        );
    }

    public function test_a_spread_argument_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->place(
            parameters: [self::parameter('flag'), self::parameter('b')],
            arguments: [self::literal(), self::spread()],
            isMultiLine: false,
        ));
    }

    public function test_a_positional_argument_falling_into_a_variadic_parameter_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->place(
            parameters: [self::parameter('flag'), self::variadic('rest')],
            arguments: [self::literal(), self::expression()],
            isMultiLine: false,
        ));
    }

    public function test_a_named_argument_matching_no_parameter_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->place(
            parameters: [self::parameter('flag'), self::variadic('rest')],
            arguments: [self::literal(), self::named('extra')],
            isMultiLine: false,
        ));
    }

    public function test_a_named_argument_naming_a_variadic_parameter_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->place(
            parameters: [self::parameter('flag'), self::variadic('rest')],
            arguments: [self::literal(), self::named('rest')],
            isMultiLine: false,
        ));
    }

    public function test_an_argument_beyond_the_parameters_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->place(
            parameters: [self::parameter('flag')],
            arguments: [self::literal(), self::expression()],
            isMultiLine: false,
        ));
    }

    public function test_an_argument_naming_a_parameter_already_given_leaves_the_call_alone(): void
    {
        $this->assertNull((new ArgumentNamer())->place(
            parameters: [self::parameter('a'), self::parameter('b')],
            arguments: [self::expression(), self::named('a')],
            isMultiLine: false,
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

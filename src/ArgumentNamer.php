<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

/**
 * Decides whether a call names all its arguments or none, and puts them in parameter order.
 */
final class ArgumentNamer
{
    /**
     * The arguments in the order of the parameters they're passed to, all named or none. They're
     * named when PHP needs it, because the call leaves out a parameter before the last it gives,
     * and when there are two or more and one is a bare literal or the call is multi-line.
     *
     * Null when the call should be left alone, because an argument can't be named: it's spread,
     * falls into a variadic parameter, or matches no parameter or one that's already given.
     *
     * @param list<Parameter> $parameters
     * @param list<Argument> $arguments
     *
     * @return ?list<PlacedArgument>
     */
    public function place(array $parameters, array $arguments, bool $isMultiLine): ?array
    {
        $positionsByParameter = [];
        foreach ($arguments as $position => $argument) {
            $index = self::parameterIndex($parameters, $argument, $position);
            if ($index === null || isset($positionsByParameter[$index])) {
                return null;
            }

            $positionsByParameter[$index] = $position;
        }

        ksort($positionsByParameter);

        $areNamed = ! array_is_list($positionsByParameter)
            || (count($arguments) > 1 && ($isMultiLine || self::anyIsABareLiteral($arguments)));

        $placedArguments = [];
        foreach ($positionsByParameter as $index => $position) {
            $placedArguments[] = new PlacedArgument(
                position: $position,
                name: $areNamed ? $parameters[$index]->name : null,
            );
        }

        return $placedArguments;
    }

    /**
     * @param list<Argument> $arguments
     */
    private static function anyIsABareLiteral(array $arguments): bool
    {
        foreach ($arguments as $argument) {
            if ($argument->isBareLiteral) {
                return true;
            }
        }

        return false;
    }

    /**
     * The index of the non-variadic parameter the argument is passed to, or null when there isn't one.
     *
     * @param list<Parameter> $parameters
     */
    private static function parameterIndex(array $parameters, Argument $argument, int $position): ?int
    {
        if ($argument->isSpread) {
            return null;
        }

        $index = $argument->name === null
            ? $position
            : self::indexOfName($parameters, $argument->name);
        if ($index === null || ! isset($parameters[$index]) || $parameters[$index]->isVariadic) {
            return null;
        }

        return $index;
    }

    /**
     * @param list<Parameter> $parameters
     */
    private static function indexOfName(array $parameters, string $name): ?int
    {
        foreach ($parameters as $index => $parameter) {
            if ($parameter->name === $name) {
                return $index;
            }
        }

        return null;
    }
}

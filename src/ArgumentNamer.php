<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameAllArguments;

/**
 * Decides which name each argument of a call gets, and in what order, when every argument
 * should be named.
 */
final class ArgumentNamer
{
    /**
     * Every argument named, in the order of the parameters they're passed to, once any argument
     * is already named or is a bare literal. Parameters without an argument stay omitted.
     *
     * Null when the call should be left alone: no argument is named or a bare literal, or one
     * can't be named because it's spread, falls into a variadic parameter, or matches no
     * parameter or one that's already given.
     *
     * @param list<Parameter> $parameters
     * @param list<Argument> $arguments
     *
     * @return ?list<NamedArgument>
     */
    public function name(array $parameters, array $arguments): ?array
    {
        if (! self::anyIsNamedOrABareLiteral($arguments)) {
            return null;
        }

        $positionsByParameter = [];
        foreach ($arguments as $position => $argument) {
            $index = self::parameterIndex($parameters, $argument, $position);
            if ($index === null || isset($positionsByParameter[$index])) {
                return null;
            }

            $positionsByParameter[$index] = $position;
        }

        ksort($positionsByParameter);

        $namedArguments = [];
        foreach ($positionsByParameter as $index => $position) {
            $namedArguments[] = new NamedArgument(position: $position, name: $parameters[$index]->name);
        }

        return $namedArguments;
    }

    /**
     * @param list<Argument> $arguments
     */
    private static function anyIsNamedOrABareLiteral(array $arguments): bool
    {
        foreach ($arguments as $argument) {
            if ($argument->name !== null || $argument->isBareLiteral) {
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

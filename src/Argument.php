<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

/**
 * An argument of a call, as far as naming it is concerned.
 */
final readonly class Argument
{
    /**
     * @param ?string $name the name it's passed by, or null when it's positional
     * @param bool $isBareLiteral whether it's true, false, null, a number, '' or [], whose meaning
     *                            the call doesn't show without the parameter's name
     * @param bool $isSpread whether it's unpacked with ...
     */
    public function __construct(
        public ?string $name,
        public bool $isBareLiteral,
        public bool $isSpread,
    ) {
    }
}

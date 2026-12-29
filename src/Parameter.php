<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

/**
 * A parameter of the function or method a call targets.
 */
final readonly class Parameter
{
    public function __construct(
        public string $name,
        public bool $isVariadic,
    ) {
    }
}

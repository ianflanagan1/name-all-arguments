<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameAllArguments;

/**
 * An argument of the call, by its position in the call, and the name to pass it by.
 */
final readonly class NamedArgument
{
    public function __construct(
        public int $position,
        public string $name,
    ) {
    }
}

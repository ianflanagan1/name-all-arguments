<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

/**
 * An argument of the call, by its position in the call, and how to pass it.
 */
final readonly class PlacedArgument
{
    /**
     * @param ?string $name the name to pass it by, or null to pass it by its place
     */
    public function __construct(
        public int $position,
        public ?string $name,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

use PhpParser\Node\Expr;
use PhpParser\Node\Expr\ArrowFunction;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;

/**
 * What a function, or the file outside any, assigns to its variables.
 */
final class VariableScope
{
    /** @var array<string, list<?Expr>> The values assigned to each, null for one the code doesn't show */
    private array $values = [];

    public function __construct(
        private readonly ?FunctionLike $function,
        public readonly ?self $parent,
    ) {
    }

    public function assign(string $name, ?Expr $value): void
    {
        $this->values[$name][] = $value;
    }

    /**
     * Whether the variable always holds one closure here, or one whose type its parameter declares
     */
    public function hasOneClosure(string $name): bool
    {
        $values = $this->values[$name] ?? [];
        $isParameter = $this->isParameter($name);

        if ($values !== []) {
            return count($values) === 1 && ! $isParameter && ($values[0] instanceof Closure || $values[0] instanceof ArrowFunction);
        }

        if ($isParameter) {
            // A closure's own parameters are given their types by the code it is passed to
            return ! $this->function instanceof Closure && ! $this->function instanceof ArrowFunction;
        }

        // One the function doesn't capture has no type, so no names either. One the file doesn't
        // assign comes from a file that includes it, and only a @var tag says what it holds.
        return $this->parent?->hasOneClosure($name) ?? false;
    }

    private function isParameter(string $name): bool
    {
        foreach ($this->function?->getParams() ?? [] as $param) {
            if ($param->var instanceof Variable && $param->var->name === $name) {
                return true;
            }
        }

        return false;
    }
}

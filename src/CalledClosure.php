<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PhpParser\NodeTraverser;

/**
 * Tells whether PHPStan's type of a called variable has the parameter names of the closure it holds.
 */
final class CalledClosure
{
    /**
     * Whether the variable is only ever assigned one closure, or is the parameter of a function or
     * method, which declares its type, and is assigned nothing. Where it may hold one of two
     * closures that differ only in their parameters' names, PHPStan gives the names of one of them.
     *
     * @param array<Node> $statements those of the file the variable is in
     */
    public static function hasKnownNames(Variable $variable, array $statements): bool
    {
        $visitor = new VariableScopeVisitor($variable);
        (new NodeTraverser($visitor))->traverse($statements);

        return is_string($variable->name) && $visitor->scope()->hasOneClosure($variable->name);
    }
}

<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

use Override;
use PhpParser\Node;
use PhpParser\Node\ClosureUse;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\Assign;
use PhpParser\Node\Expr\AssignOp;
use PhpParser\Node\Expr\AssignRef;
use PhpParser\Node\Expr\Closure;
use PhpParser\Node\Expr\List_;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\StaticVar;
use PhpParser\Node\Stmt\Catch_;
use PhpParser\Node\Stmt\Foreach_;
use PhpParser\Node\Stmt\Global_;
use PhpParser\NodeVisitorAbstract;

/**
 * Finds the scope one variable is read in, and what each scope around it assigns.
 */
final class VariableScopeVisitor extends NodeVisitorAbstract
{
    private VariableScope $current;

    private VariableScope $found;

    public function __construct(private readonly Variable $variable)
    {
        $this->current = new VariableScope(null, null);
        $this->found = $this->current;
    }

    public function scope(): VariableScope
    {
        return $this->found;
    }

    #[Override]
    public function enterNode(Node $node): null
    {
        if ($node instanceof FunctionLike) {
            $shared = $node instanceof Closure ? array_filter($node->uses, static fn (ClosureUse $use): bool => $use->byRef) : [];
            $variables = array_map(static fn (ClosureUse $use): Variable => $use->var, $shared);

            // Code on either side may assign a variable shared by reference
            $this->assignEach($variables);
            $this->current = new VariableScope($node, $this->current);
            $this->assignEach($variables);
        }

        if ($node === $this->variable) {
            $this->found = $this->current;
        }

        match (true) {
            $node instanceof Assign => $this->assign($node->var, $node->expr),
            $node instanceof AssignOp, $node instanceof StaticVar, $node instanceof Catch_ => $this->assign($node->var, null),
            $node instanceof AssignRef => $this->assignEach([$node->var, $node->expr]),
            $node instanceof Foreach_ => $this->assign($node->valueVar, null),
            $node instanceof Global_ => $this->assignEach($node->vars),
            default => null,
        };

        return null;
    }

    #[Override]
    public function leaveNode(Node $node): null
    {
        if ($node instanceof FunctionLike) {
            $this->current = $this->current->parent ?? $this->current;
        }

        return null;
    }

    /**
     * @param array<?Expr> $targets
     */
    private function assignEach(array $targets): void
    {
        foreach ($targets as $target) {
            $this->assign($target, null);
        }
    }

    /**
     * @param ?Expr $value the value, or null when the code doesn't show it
     */
    private function assign(?Expr $target, ?Expr $value): void
    {
        if ($target instanceof Variable && is_string($target->name)) {
            $this->current->assign($target->name, $value);
        }

        if ($target instanceof List_ || $target instanceof Array_) {
            foreach ($target->items as $item) {
                $this->assign($item?->value, null);
            }
        }
    }
}

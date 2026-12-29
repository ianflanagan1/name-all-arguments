<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\StaticPropertyFetch;
use PhpParser\Node\Expr\UnaryMinus;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar\Float_;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Scalar\String_;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ExtendedMethodReflection;
use PHPStan\Reflection\FunctionReflection;
use PHPStan\Type\ClosureType;
use PHPStan\Type\Generic\TemplateType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use Rector\NodeTypeResolver\PHPStan\ParametersAcceptorSelectorVariantsWrapper;
use Rector\PHPStan\ScopeFetcher;
use Rector\Rector\AbstractRector;
use Rector\Reflection\ReflectionResolver;
use Rector\RuleDoc\CodeSample\CodeSample;
use Rector\RuleDoc\Contract\DocumentedRuleInterface;
use Rector\RuleDoc\RuleDefinition;
use ReflectionFunction;
use ReflectionMethod;

/**
 * Names every argument of a function, method, static or closure call or a `new`, or none, whatever the
 * author wrote, and puts them in parameter order. ArgumentNamer decides which, from whether one is a
 * bare literal (true, false, null, a number, '' or []) and whether the call is multi-line; this rule
 * only reads and writes the AST.
 *
 * A call of a variable or property is named after the closure it holds, or after the type it
 * declares. PHP looks the names up in the closure that runs, so the second needs
 * phpstan-no-renamed-parameters-on-closures, which holds each closure to the type's names.
 *
 * Leaves a call alone when its target can't be resolved, doesn't accept named arguments
 * (@no-named-arguments), is built in but missing from the PHP running Rector, or has an argument
 * that can't be named: a spread, or one falling into a variadic parameter.
 */
final class MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector extends AbstractRector implements DocumentedRuleInterface
{
    /**
     * Internal functions that reflection says accept named arguments, but that reject them at
     * runtime because of an alternative signature
     */
    private const array NO_NAMED_ARGUMENTS_FUNCTIONS = ['session_set_save_handler'];

    public function __construct(
        private readonly ReflectionResolver $reflectionResolver,
        private readonly ArgumentNamer $argumentNamer,
    ) {
    }

    #[Override]
    public function getRuleDefinition(): RuleDefinition
    {
        return new RuleDefinition('Name every argument of a call that has a bare literal, is multi-line or leaves out a parameter, and none of any other call, and put them in parameter order', [
            new CodeSample(
                <<<'CODE_SAMPLE'
                    function save(array $values, bool $overwrite) {}

                    save($values, true);
                    CODE_SAMPLE,
                <<<'CODE_SAMPLE'
                    function save(array $values, bool $overwrite) {}

                    save(values: $values, overwrite: true);
                    CODE_SAMPLE,
            ),
        ]);
    }

    /**
     * @return array<class-string<Node>>
     */
    #[Override]
    public function getNodeTypes(): array
    {
        return [FuncCall::class, MethodCall::class, StaticCall::class, New_::class];
    }

    /**
     * @param FuncCall|MethodCall|StaticCall|New_ $node
     */
    #[Override]
    public function refactor(Node $node): ?Node
    {
        if ($node->isFirstClassCallable() || $node->getArgs() === []) {
            return null;
        }

        $parameters = $node instanceof FuncCall && $node->name instanceof Expr
            ? $this->closureParameters($node->name, ScopeFetcher::fetch($node))
            : $this->declaredParameters($node);
        if ($parameters === null) {
            return null;
        }

        $args = [];
        $arguments = [];
        foreach ($node->getArgs() as $arg) {
            $args[] = $arg;
            $arguments[] = self::argument($arg);
        }

        $placedArguments = $this->argumentNamer->place(
            parameters: $parameters,
            arguments: $arguments,
            isMultiLine: $this->isMultiLine($args),
        );
        if ($placedArguments === null) {
            return null;
        }

        $changed = false;
        $placedArgs = [];
        foreach ($placedArguments as $index => $placedArgument) {
            $arg = $args[$placedArgument->position];
            if ($arg->name?->toString() !== $placedArgument->name || $placedArgument->position !== $index) {
                $changed = true;
                $arg->name = $placedArgument->name === null ? null : new Identifier($placedArgument->name);
            }

            $placedArgs[] = $arg;
        }

        if (! $changed) {
            return null;
        }

        $node->args = $placedArgs;

        return $node;
    }

    /**
     * The parameters of the function or method the call names, or null when it can't be resolved or
     * takes no named arguments
     *
     * @return ?list<Parameter>
     */
    private function declaredParameters(FuncCall|MethodCall|StaticCall|New_ $node): ?array
    {
        $reflection = $this->reflectionResolver->resolveFunctionLikeReflectionFromCall($node);
        if (! $reflection instanceof FunctionReflection && ! $reflection instanceof ExtendedMethodReflection) {
            return null;
        }

        if (! $reflection->acceptsNamedArguments()->yes()
            || in_array($reflection->getName(), self::NO_NAMED_ARGUMENTS_FUNCTIONS, true)) {
            return null;
        }

        return self::parameters($reflection, $node);
    }

    /**
     * The parameters of the closure a variable or property holds, or null when nothing fixes their
     * names: the closure itself does, where the variable is only ever assigned that one, and so
     * does the type a parameter or property declares, where it names them all.
     *
     * @return ?list<Parameter>
     */
    private function closureParameters(Expr $callee, Scope $scope): ?array
    {
        $declared = null;
        if ($callee instanceof Variable) {
            $declared = CalledClosure::hasKnownNames($callee, $this->getFile()->getNewStmts()) ? $scope->getType($callee) : null;
        } elseif ($callee instanceof PropertyFetch && $callee->name instanceof Identifier) {
            $declared = $scope->getInstancePropertyReflection($scope->getType($callee->var), $callee->name->toString())?->getReadableType();
        } elseif ($callee instanceof StaticPropertyFetch && $callee->class instanceof Name && $callee->name instanceof Identifier) {
            $declared = $scope->getStaticPropertyReflection($scope->resolveTypeByName($callee->class), $callee->name->toString())?->getReadableType();
        }

        return $declared === null ? null : self::parametersNamedBy(TypeCombinator::removeNull($declared));
    }

    /**
     * The parameters of a closure type, or null when it is another type or leaves out a name. A
     * template type is left alone: it stands for the closure's own type, whatever its names.
     *
     * @return ?list<Parameter>
     */
    private static function parametersNamedBy(Type $type): ?array
    {
        if (! $type instanceof ClosureType || $type instanceof TemplateType) {
            return null;
        }

        $parameters = [];
        foreach ($type->getParameters() as $parameter) {
            if ($parameter->getName() === '') {
                return null;
            }

            $parameters[] = new Parameter(name: $parameter->getName(), isVariadic: $parameter->isVariadic());
        }

        return $parameters;
    }

    /**
     * Whether a line break comes between the call's opening bracket and its first argument, as a
     * formatter that gives each argument a line of its own leaves it. False for a call that
     * another rule has just written, which has no layout yet.
     *
     * @param non-empty-list<Arg> $args
     */
    private function isMultiLine(array $args): bool
    {
        $tokens = $this->getFile()->getOldTokens();
        // The arguments may already have been reordered, so the first isn't always the first written
        $position = min(array_map(static fn (Arg $arg): int => $arg->getStartTokenPos(), $args)) - 1;
        while (isset($tokens[$position]) && $tokens[$position]->is([T_WHITESPACE, T_COMMENT, T_DOC_COMMENT])) {
            if (str_contains($tokens[$position]->text, "\n")) {
                return true;
            }

            $position--;
        }

        return false;
    }

    /**
     * The parameters under the names the target declares, or null when it's built in and the PHP
     * running Rector doesn't have it. A built-in's names come from PHP itself, since PHPStan
     * gives some of them names of its own, such as max($arg1, $arg2, ...$args).
     *
     * @return ?list<Parameter>
     */
    private static function parameters(
        FunctionReflection|ExtendedMethodReflection $reflection,
        FuncCall|MethodCall|StaticCall|New_ $node,
    ): ?array {
        $isBuiltIn = $reflection instanceof FunctionReflection
            ? $reflection->isBuiltin()
            : $reflection->getDeclaringClass()->isBuiltin();
        $declaration = $isBuiltIn
            ? self::builtInDeclaration($reflection)
            : ParametersAcceptorSelectorVariantsWrapper::select($reflection, $node, ScopeFetcher::fetch($node));
        if ($declaration === null) {
            return null;
        }

        $parameters = [];
        foreach ($declaration->getParameters() as $parameter) {
            $parameters[] = new Parameter(name: $parameter->getName(), isVariadic: $parameter->isVariadic());
        }

        return $parameters;
    }

    /**
     * PHP's own reflection of a built-in function or method, or null when the PHP running Rector
     * doesn't have it, or has only a polyfill, whose parameter names can differ from PHP's.
     */
    private static function builtInDeclaration(
        FunctionReflection|ExtendedMethodReflection $reflection,
    ): ReflectionFunction|ReflectionMethod|null {
        $name = $reflection->getName();
        if ($reflection instanceof FunctionReflection) {
            $declaration = function_exists($name) ? new ReflectionFunction($name) : null;
        } else {
            $class = $reflection->getDeclaringClass()->getName();
            $declaration = method_exists($class, $name) ? new ReflectionMethod($class, $name) : null;
        }

        return $declaration?->isInternal() === true ? $declaration : null;
    }

    private static function argument(Arg $arg): Argument
    {
        return new Argument(
            name: $arg->name?->toString(),
            isBareLiteral: self::isBareLiteral($arg->value),
            isSpread: $arg->unpack,
        );
    }

    private static function isBareLiteral(Expr $expr): bool
    {
        return match (true) {
            $expr instanceof ConstFetch => in_array($expr->name->toLowerString(), ['true', 'false', 'null'], true),
            $expr instanceof Int_, $expr instanceof Float_ => true,
            $expr instanceof UnaryMinus => $expr->expr instanceof Int_ || $expr->expr instanceof Float_,
            $expr instanceof String_ => $expr->value === '',
            $expr instanceof Array_ => $expr->items === [],
            default => false,
        };
    }
}

<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\NameAllArguments;

use Override;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\Array_;
use PhpParser\Node\Expr\ConstFetch;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\New_;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Expr\UnaryMinus;
use PhpParser\Node\Identifier;
use PhpParser\Node\Scalar\Float_;
use PhpParser\Node\Scalar\Int_;
use PhpParser\Node\Scalar\String_;
use PHPStan\Reflection\ExtendedMethodReflection;
use PHPStan\Reflection\FunctionReflection;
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
 * Names every argument of a function call, method call, static call or `new` once any argument
 * is already named or is a bare literal (true, false, null, a number, '' or []), and puts them
 * in parameter order. ArgumentNamer makes that decision; this rule only reads and writes the AST.
 *
 * Leaves a call alone when its target can't be resolved, doesn't accept named arguments
 * (@no-named-arguments), is built in but missing from the PHP running Rector, or has an argument
 * that can't be named: a spread, or one falling into a variadic parameter.
 */
final class NameAllArgumentsRector extends AbstractRector implements DocumentedRuleInterface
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
        return new RuleDefinition('Name every argument of a call when any argument is named or is a bare literal', [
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
        if ($node->isFirstClassCallable()) {
            return null;
        }

        $reflection = $this->reflectionResolver->resolveFunctionLikeReflectionFromCall($node);
        if (! $reflection instanceof FunctionReflection && ! $reflection instanceof ExtendedMethodReflection) {
            return null;
        }

        if (! $reflection->acceptsNamedArguments()->yes()
            || in_array($reflection->getName(), self::NO_NAMED_ARGUMENTS_FUNCTIONS, true)) {
            return null;
        }

        $parameters = self::parameters($reflection, $node);
        if ($parameters === null) {
            return null;
        }

        $args = [];
        $arguments = [];
        foreach ($node->getArgs() as $arg) {
            $args[] = $arg;
            $arguments[] = self::argument($arg);
        }

        $namedArguments = $this->argumentNamer->name(
            parameters: $parameters,
            arguments: $arguments,
        );
        if ($namedArguments === null) {
            return null;
        }

        $changed = false;
        $namedArgs = [];
        foreach ($namedArguments as $index => $namedArgument) {
            $arg = $args[$namedArgument->position];
            if ($arg->name?->toString() !== $namedArgument->name || $namedArgument->position !== $index) {
                $changed = true;
            }

            $arg->name = new Identifier($namedArgument->name);
            $namedArgs[] = $arg;
        }

        if (! $changed) {
            return null;
        }

        $node->args = $namedArgs;

        return $node;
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

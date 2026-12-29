# rector-make-arguments-all-named-or-all-positional-in-parameter-order

A Rector rule that names every argument of a call that has a bare literal, is multi-line or leaves out a parameter, and none of any other call, and puts them in parameter order.

## Installation

```sh
composer require --dev ianflanagan1/rector-make-arguments-all-named-or-all-positional-in-parameter-order
```

Then add the rule to your `rector.php`:

```php
use IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector;

return RectorConfig::configure()
    ->withRules([MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector::class]);
```

Requires PHP 8.3+ and Rector 2.8+.

## What it changes

It names all the arguments of a function call, method call, static call or `new`, or none, whatever names the author wrote, and puts them in parameter order. It names them when any of these holds:

1. PHP needs the names, because the call leaves out a parameter before the last one it gives.
2. It has two or more arguments and one is a bare literal: `true`, `false`, `null`, an int or float (negative ones included), `''` or `[]`.
3. It has two or more arguments and is multi-line: a line break comes between its opening bracket and its first argument.

Otherwise it removes the names. One argument alone is never named, however the call is laid out, unless PHP needs the name.

```php
function save(array $values, bool $overwrite, ?string $note = null) {}

-save($values, true);
+save(values: $values, overwrite: true);
-save(values: $values, overwrite: $overwrite);
+save($values, $overwrite);
 save(
-    $values,
-    $overwrite,
+    values: $values,
+    overwrite: $overwrite,
 );
-trim(string: $name);
+trim($name);
```

Parameters left to their default stay omitted: `kaki($a, c: true)` becomes `kaki(a: $a, c: true)`.

It leaves a call as it is when:

- its target can't be resolved: a dynamic method name, a callable, a receiver of unknown type or a nullsafe call.
- its target is marked `@no-named-arguments`, as PHPUnit's assertions are, or rejects named arguments at runtime (`session_set_save_handler`).
- its target is a built-in function or method that the PHP running Rector doesn't have, such as one from an extension that isn't loaded, or has only as a polyfill. The names of a built-in's parameters come from PHP itself, since PHPStan's differ for some, so run Rector with the extensions your code uses.
- an argument can't be named: a spread (`...$args`), one falling into a variadic parameter, or one beyond the parameters.

Layout is left to your formatter, and a formatter that decides it must run before this rule, whose answer depends on it. [php-cs-fixer-put-call-arguments-all-on-one-line-or-each-on-its-own](https://github.com/ianflanagan1/php-cs-fixer-put-call-arguments-all-on-one-line-or-each-on-its-own) measures a line without the names this rule may add or remove, so running that, this rule and then that again settles both.

Naming a call ties it to the parameter's name: a call through an interface fails if the class that implements it names the parameter differently. Reordering named arguments into parameter order changes the order they're evaluated in, as Rector's `SortCallLikeNamedArgsRector` does.

It replaces `AddNameToBooleanArgumentRector` and `AddNameToNullArgumentRector` from Rector's `namedArgs` set: skip those, since running after this rule they'd leave calls half-named until the next run. Skip `RemoveNullNamedArgOnNullDefaultParamRector` too, which removes the nulls this rule names.


To leave a file alone, skip the rule for it in `rector.php`: `->withSkip([MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector::class => ['path/to/File.php']])`.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan, PHPUnit and Infection, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit; Infection runs only in `task check`. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on Rector's `AbstractRectorTestCase` and runs every fixture in `tests/Fixture/`. Each is a `.php.inc` file holding code before the rule, then a `-----` line and the code the rule should produce; a fixture without a `-----` line holds code the rule must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT

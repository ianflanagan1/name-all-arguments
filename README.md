# rector-name-all-arguments

A Rector rule that names every argument of a call when any argument is named or is a bare literal.

## Installation

```sh
composer require --dev ianflanagan1/rector-name-all-arguments
```

Then add the rule to your `rector.php`:

```php
use IanFlanagan\RectorRules\NameAllArguments\NameAllArgumentsRector;

return RectorConfig::configure()
    ->withRules([NameAllArgumentsRector::class]);
```

Requires PHP 8.3+ and Rector 2.8+.

## What it changes

Once any argument of a function call, method call, static call or `new` is named or is a bare literal, it names every argument after its parameter and puts them in parameter order. A bare literal is `true`, `false`, `null`, an int or float (negative ones included), `''` or `[]`.

```php
function save(array $values, bool $overwrite) {}

-save($values, true);
+save(values: $values, overwrite: true);
```

Parameters left to their default stay omitted: `kaki($a, c: true)` becomes `kaki(a: $a, c: true)`.

It leaves a call alone when:

- no argument is named or a bare literal. A non-empty string, a constant, a class constant, a variable or any other expression doesn't count.
- its target can't be resolved: a dynamic method name, a callable, a receiver of unknown type or a nullsafe call.
- its target is marked `@no-named-arguments`, as PHPUnit's assertions are, or rejects named arguments at runtime (`session_set_save_handler`).
- an argument can't be named: a spread (`...$args`), one falling into a variadic parameter, or one beyond the parameters.

Layout is left to your formatter. Reordering named arguments into parameter order changes the order they're evaluated in, as Rector's `SortCallLikeNamedArgsRector` does.

It replaces `AddNameToBooleanArgumentRector` and `AddNameToNullArgumentRector` from Rector's `namedArgs` set: skip those, since running after this rule they'd leave calls half-named until the next run. Skip `RemoveNullNamedArgOnNullDefaultParamRector` too, which removes the nulls this rule names.


To leave a file alone, skip the rule for it in `rector.php`: `->withSkip([NameAllArgumentsRector::class => ['path/to/File.php']])`.

## Development

```sh
composer install
vendor/bin/phpunit
vendor/bin/phpstan analyse
vendor/bin/pint --test
vendor/bin/infection --with-uncovered --show-mutations=0
```

The test in `tests/` is built on Rector's `AbstractRectorTestCase` and runs every fixture in `tests/Fixture/`. Each is a `.php.inc` file holding code before the rule, then a `-----` line and the code the rule should produce; a fixture without a `-----` line holds code the rule must leave unchanged. Infection needs a coverage driver such as pcov, and fails unless the tests kill every mutant.

## License

MIT

<?php

declare(strict_types=1);

namespace IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\Tests;

use IanFlanagan\RectorRules\MakeArgumentsAllNamedOrAllPositionalInParameterOrder\MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector;
use Iterator;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

/**
 * Runs every fixture in Fixture/, each named for the behaviour it shows. A fixture holds code
 * before the rule, then a ----- line and the code the rule should produce; one without a -----
 * line holds code the rule must leave unchanged.
 */
final class MakeArgumentsAllNamedOrAllPositionalInParameterOrderRectorTest extends AbstractRectorTestCase
{
    /**
     * @return Iterator<array-key, array{string}>
     */
    public static function fixtures(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__ . '/Fixture');
    }

    #[DataProvider('fixtures')]
    public function test_the_rule_turns_each_fixture_into_its_expected_code(string $fixture): void
    {
        $this->doTestCode(basename($fixture), (string) file_get_contents($fixture));
    }

    public function test_a_call_to_a_built_in_function_that_only_a_polyfill_provides_is_left_alone(): void
    {
        require_once __DIR__ . '/Polyfill/yaz_ccl_conf.php';

        $fixture = __DIR__ . '/Polyfill/a_polyfilled_function_is_left_alone.php.inc';
        $this->doTestCode(basename($fixture), (string) file_get_contents($fixture));
    }

    public function test_the_rules_code_samples_show_what_it_does(): void
    {
        $codeSamples = $this->make(MakeArgumentsAllNamedOrAllPositionalInParameterOrderRector::class)->getRuleDefinition()->getCodeSamples();
        $this->assertNotEmpty($codeSamples);

        foreach ($codeSamples as $codeSample) {
            $this->doTestCode('code-sample.php.inc', "<?php\n\n{$codeSample->getBadCode()}\n\n?>\n-----\n<?php\n\n{$codeSample->getGoodCode()}\n\n?>\n");
        }
    }

    #[Override]
    public function provideConfigFilePath(): string
    {
        return __DIR__ . '/config/configured_rule.php';
    }

    /**
     * Tests the fixture's code in a directory of its own. Rector writes the code it changes beside
     * the fixture, and locks the directory against other runs, but Infection's stream wrapper makes
     * every lock a shared one: in one directory, the mutants it runs at once would delete each
     * other's files, and count as killed by the error.
     */
    private function doTestCode(string $name, string $code): void
    {
        $directory = sys_get_temp_dir() . '/' . uniqid('rector-fixture-', true);
        mkdir($directory);
        file_put_contents("{$directory}/{$name}", $code);

        try {
            $this->doTestFile("{$directory}/{$name}");
        } finally {
            array_map(unlink(...), glob("{$directory}/*") ?: []);
            rmdir($directory);
        }
    }
}

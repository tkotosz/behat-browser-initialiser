<?php

declare(strict_types=1);

use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Hook\AfterScenario;
use Behat\Hook\BeforeScenario;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

/**
 * Runs Behat with this extension on a small test project and checks its output.
 *
 * Each scenario gets a fresh project in a temporary folder: the steps write its feature, context and
 * configuration (behat.php), then run this repository's Behat on it.
 */
class FeatureContext implements Context
{
    /**
     * Where the test projects configure the test-only recording driver to write its log, relative to the project
     */
    private const BROWSER_LOG_FILE = 'browser.log';

    private readonly Filesystem $filesystem;

    private string $workingDirectory;

    private ?Process $behatProcess = null;

    public function __construct()
    {
        $this->filesystem = new Filesystem();
    }

    #[BeforeScenario]
    public function createWorkingDirectory(): void
    {
        $this->workingDirectory = sys_get_temp_dir() . '/behat-browser-initialiser-test-' . bin2hex(random_bytes(6));
        $this->filesystem->mkdir($this->workingDirectory . '/features/bootstrap');
        $this->behatProcess = null;
    }

    #[AfterScenario]
    public function removeWorkingDirectory(): void
    {
        $this->filesystem->remove($this->workingDirectory);
    }

    #[Given('I have the configuration:')]
    public function iHaveTheConfiguration(PyStringNode $config): void
    {
        $this->filesystem->dumpFile($this->workingDirectory . '/behat.php', $config->getRaw());
    }

    #[Given('I have the feature:')]
    public function iHaveTheFeature(PyStringNode $content): void
    {
        $this->filesystem->dumpFile($this->workingDirectory . '/features/feature.feature', $content->getRaw());
    }

    #[Given('I have the context:')]
    public function iHaveTheContext(PyStringNode $definition): void
    {
        $this->filesystem->dumpFile(
            $this->workingDirectory . '/features/bootstrap/FeatureContext.php',
            $definition->getRaw()
        );
    }

    #[When('I run Behat')]
    public function iRunBehat(): void
    {
        $behat = dirname(__DIR__, 2) . '/bin/behat';

        $this->behatProcess = new Process([PHP_BINARY, $behat, '--no-interaction'], $this->workingDirectory);
        $this->behatProcess->run();
    }

    #[Then('it should pass with :message')]
    public function itShouldPassWith(string $message): void
    {
        if ($this->getBehatProcess()->getExitCode() !== 0) {
            throw new RuntimeException(sprintf(
                "Behat was expected to pass, but it failed with exit code %d.\nOutput:\n%s",
                $this->getBehatProcess()->getExitCode(),
                $this->getOutput()
            ));
        }

        $this->iShouldSeeTheMessage($message);
    }

    #[Then('it should fail with :message')]
    public function itShouldFailWith(string $message): void
    {
        if ($this->getBehatProcess()->getExitCode() === 0) {
            throw new RuntimeException(sprintf(
                "Behat was expected to fail, but it passed.\nOutput:\n%s",
                $this->getOutput()
            ));
        }

        $this->iShouldSeeTheMessage($message);
    }

    #[Then('I should see the message :message')]
    public function iShouldSeeTheMessage(string $message): void
    {
        $output = $this->getOutput();

        if (mb_strpos($output, $message) === false) {
            throw new RuntimeException(sprintf(
                "Behat output did not contain the message \"%s\".\nOutput:\n%s",
                $message,
                $output
            ));
        }
    }

    #[Then('I should not see the message :message')]
    public function iShouldNotSeeTheMessage(string $message): void
    {
        $output = $this->getOutput();

        if (mb_strpos($output, $message) !== false) {
            throw new RuntimeException(sprintf(
                "Behat output contained the message \"%s\".\nOutput:\n%s",
                $message,
                $output
            ));
        }
    }

    /**
     * Checks the browser actions that the test-only recording driver has written to its log file, one per line
     */
    #[Then('the browser actions should be:')]
    public function theBrowserActionsShouldBe(PyStringNode $expectedActions): void
    {
        $logFile = $this->workingDirectory . '/' . self::BROWSER_LOG_FILE;
        $actions = file_exists($logFile) ? trim((string) file_get_contents($logFile)) : '';

        if ($actions !== trim($expectedActions->getRaw())) {
            throw new RuntimeException(sprintf(
                "The browser actions were different.\nExpected:\n%s\n\nActual:\n%s\n\nBehat output:\n%s",
                $expectedActions->getRaw(),
                $actions,
                $this->getOutput()
            ));
        }
    }

    private function getOutput(): string
    {
        return $this->getBehatProcess()->getOutput() . $this->getBehatProcess()->getErrorOutput();
    }

    private function getBehatProcess(): Process
    {
        if ($this->behatProcess === null) {
            throw new LogicException('Behat has not run yet: run it with a "When I run Behat" step first.');
        }

        return $this->behatProcess;
    }
}

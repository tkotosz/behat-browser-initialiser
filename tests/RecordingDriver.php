<?php

declare(strict_types=1);

namespace Bex\Behat\BrowserInitialiserExtension\Tests;

use Behat\Mink\Driver\CoreDriver;
use Behat\Mink\Exception\DriverException;

/**
 * Test-only Mink driver: instead of controlling a browser, it writes each browser action to a log file, one per line
 *
 * With an error message configured, resizing and maximizing fail with that message, like a browser that has crashed
 */
class RecordingDriver extends CoreDriver
{
    private bool $started = false;

    public function __construct(private readonly string $logFile, private readonly ?string $windowError = null)
    {
    }

    public function start(): void
    {
        $this->started = true;
        $this->record('start');
    }

    public function isStarted(): bool
    {
        return $this->started;
    }

    public function stop(): void
    {
        $this->started = false;
        $this->record('stop');
    }

    public function reset(): void
    {
        // Mink resets the sessions before each scenario; there is nothing to reset here
    }

    public function resizeWindow(int $width, int $height, ?string $name = null): void
    {
        $this->failWhenConfigured();
        $this->record(sprintf('resize %dx%d', $width, $height));
    }

    public function maximizeWindow(?string $name = null): void
    {
        $this->failWhenConfigured();
        $this->record('maximize');
    }

    private function failWhenConfigured(): void
    {
        if ($this->windowError !== null) {
            throw new DriverException($this->windowError);
        }
    }

    private function record(string $action): void
    {
        file_put_contents($this->logFile, $action . PHP_EOL, FILE_APPEND);
    }
}

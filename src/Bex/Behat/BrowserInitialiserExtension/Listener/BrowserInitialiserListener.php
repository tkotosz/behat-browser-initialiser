<?php

declare(strict_types=1);

namespace Bex\Behat\BrowserInitialiserExtension\Listener;

use Behat\Behat\EventDispatcher\Event\ExampleTested;
use Behat\Behat\EventDispatcher\Event\ScenarioTested;
use Bex\Behat\BrowserInitialiserExtension\Service\BrowserWindowHandler;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Sets up the browser window before each scenario and scenario outline example, and closes it after them
 *
 * It runs after Mink has chosen the default session for the scenario (Mink does that on a higher priority), so the
 * window of the right session is sized, for example the JavaScript session of a @javascript scenario
 */
final class BrowserInitialiserListener implements EventSubscriberInterface
{
    public function __construct(private readonly BrowserWindowHandler $browserWindowHandler)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ScenarioTested::BEFORE => 'initBrowserWindow',
            ExampleTested::BEFORE => 'initBrowserWindow',
            ScenarioTested::AFTER => 'closeBrowserWindow',
            ExampleTested::AFTER => 'closeBrowserWindow',
        ];
    }

    public function initBrowserWindow(): void
    {
        $this->browserWindowHandler->initBrowserWindow();
    }

    public function closeBrowserWindow(): void
    {
        $this->browserWindowHandler->closeBrowserWindow();
    }
}

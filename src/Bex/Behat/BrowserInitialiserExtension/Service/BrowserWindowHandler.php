<?php

declare(strict_types=1);

namespace Bex\Behat\BrowserInitialiserExtension\Service;

use Behat\Mink\Exception\UnsupportedDriverActionException;
use Behat\Mink\Mink;
use Behat\Mink\Session;
use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\Config;
use Closure;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Sizes and closes the browser window of Mink's default session
 */
class BrowserWindowHandler
{
    public function __construct(
        private readonly Mink $mink,
        private readonly OutputInterface $output,
        private readonly Config $config,
    ) {
    }

    public function initBrowserWindow(): void
    {
        if ($this->config->shouldMaximizeWindow()) {
            $this->onDefaultSession(function (Session $session): void {
                $this->startSession($session);
                $session->maximizeWindow();
            });
        } else {
            $width = $this->config->getWindowWidth();
            $height = $this->config->getWindowHeight();
            $this->onDefaultSession(function (Session $session) use ($width, $height): void {
                $this->startSession($session);
                $session->resizeWindow($width, $height);
            });
        }
    }

    public function closeBrowserWindow(): void
    {
        if ($this->config->shouldCloseBrowser()) {
            $this->onDefaultSession(function (Session $session): void {
                if ($session->isStarted()) {
                    $session->stop();
                }
            });
        }
    }

    /**
     * Mink only starts a session when a page is visited, but the window can only be sized in a started browser
     */
    private function startSession(Session $session): void
    {
        if (!$session->isStarted()) {
            $session->start();
        }
    }

    /**
     * Runs the action on Mink's default session
     *
     * Drivers that don't support the action are skipped silently, and other errors are printed without failing
     * the scenario
     *
     * @param Closure(Session): void $action
     */
    private function onDefaultSession(Closure $action): void
    {
        try {
            $action($this->mink->getSession());
        } catch (UnsupportedDriverActionException) {
            return;
        } catch (\Exception $e) {
            $this->output->writeln($e->getMessage());
        }
    }
}

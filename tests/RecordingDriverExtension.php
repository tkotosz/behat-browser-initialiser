<?php

declare(strict_types=1);

namespace Bex\Behat\BrowserInitialiserExtension\Tests;

use Behat\MinkExtension\ServiceContainer\MinkExtension;
use Behat\Testwork\ServiceContainer\Extension;
use Behat\Testwork\ServiceContainer\ExtensionManager;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Test-only Behat extension that registers the "recording" driver in Mink
 */
class RecordingDriverExtension implements Extension
{
    public function getConfigKey(): string
    {
        return 'recordingdriver';
    }

    public function initialize(ExtensionManager $extensionManager): void
    {
        $minkExtension = $extensionManager->getExtension('mink');

        if (!$minkExtension instanceof MinkExtension) {
            throw new \LogicException('The recording driver needs the Mink extension: enable it in behat.php');
        }

        $minkExtension->registerDriverFactory(new RecordingDriverFactory());
    }

    public function configure(ArrayNodeDefinition $builder): void
    {
        // no configuration
    }

    public function load(ContainerBuilder $container, array $config): void
    {
        // nothing to load
    }

    public function process(ContainerBuilder $container): void
    {
        // nothing to do here
    }
}

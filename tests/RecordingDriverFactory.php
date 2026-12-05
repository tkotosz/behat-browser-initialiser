<?php

declare(strict_types=1);

namespace Bex\Behat\BrowserInitialiserExtension\Tests;

use Behat\MinkExtension\ServiceContainer\Driver\DriverFactory;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\DependencyInjection\Definition;

/**
 * Makes the test-only "recording" driver available in Mink's session configuration
 */
class RecordingDriverFactory implements DriverFactory
{
    public function getDriverName(): string
    {
        return 'recording';
    }

    public function supportsJavascript(): bool
    {
        return true;
    }

    public function configure(ArrayNodeDefinition $builder): void
    {
        $builder
            ->children()
                ->scalarNode('log_file')->isRequired()->end()
                ->scalarNode('window_error')->defaultNull()->end()
            ->end();
    }

    /**
     * @param array<mixed> $config
     */
    public function buildDriver(array $config): Definition
    {
        return new Definition(RecordingDriver::class, [$config['log_file'], $config['window_error']]);
    }
}

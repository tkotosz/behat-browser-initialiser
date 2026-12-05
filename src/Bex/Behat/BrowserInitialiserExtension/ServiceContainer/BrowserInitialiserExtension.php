<?php

declare(strict_types=1);

namespace Bex\Behat\BrowserInitialiserExtension\ServiceContainer;

use Behat\MinkExtension\ServiceContainer\MinkExtension;
use Behat\Testwork\Cli\ServiceContainer\CliExtension;
use Behat\Testwork\EventDispatcher\ServiceContainer\EventDispatcherExtension;
use Behat\Testwork\ServiceContainer\Extension;
use Behat\Testwork\ServiceContainer\ExtensionManager;
use Bex\Behat\BrowserInitialiserExtension\Listener\BrowserInitialiserListener;
use Bex\Behat\BrowserInitialiserExtension\Service\BrowserWindowHandler;
use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Reference;

/**
 * This class is the entry point of the extension
 *
 * @license http://opensource.org/licenses/MIT The MIT License
 */
class BrowserInitialiserExtension implements Extension
{
    public const CONFIG_KEY = 'browserinitialiser';

    public const CONFIG_ID = 'bex.browser_initialiser_extension.config';
    public const WINDOW_HANDLER_ID = 'bex.browser_initialiser_extension.browser_window_handler';
    public const LISTENER_ID = 'bex.browser_initialiser_extension.browser_initialiser_listener';

    public function getConfigKey(): string
    {
        return self::CONFIG_KEY;
    }

    public function process(ContainerBuilder $container): void
    {
        // nothing to do here
    }

    public function initialize(ExtensionManager $extensionManager): void
    {
        // nothing to do here
    }

    public function configure(ArrayNodeDefinition $builder): void
    {
        $builder
            ->children()
                ->booleanNode(Config::CONFIG_KEY_CLOSE_BROWSER)
                    ->defaultFalse()
                ->end()
                ->scalarNode(Config::CONFIG_KEY_WINDOW_SIZE)
                    ->defaultValue(Config::WINDOW_SIZE_MAX)
                    ->validate()
                        ->ifTrue(fn (mixed $size): bool => !Config::isValidWindowSize($size))
                        ->then(function (mixed $size): never {
                            throw new \InvalidArgumentException(sprintf(
                                "Invalid browser size: %s. Valid values: 'max' or 'WIDTHxHEIGHT'",
                                is_scalar($size) ? (string) $size : get_debug_type($size)
                            ));
                        })
                    ->end()
                ->end()
            ->end();
    }

    public function load(ContainerBuilder $container, array $config): void
    {
        // Behat has already validated the configuration against the tree in configure(), which gives it this shape
        /** @var array{close_browser_after_scenario: bool, browser_window_size: string} $config */
        $container->set(self::CONFIG_ID, new Config($config));

        $container->setDefinition(self::WINDOW_HANDLER_ID, new Definition(BrowserWindowHandler::class, [
            new Reference(MinkExtension::MINK_ID),
            new Reference(CliExtension::OUTPUT_ID),
            new Reference(self::CONFIG_ID),
        ]));

        $listener = new Definition(BrowserInitialiserListener::class, [new Reference(self::WINDOW_HANDLER_ID)]);
        $listener->addTag(EventDispatcherExtension::SUBSCRIBER_TAG);
        $container->setDefinition(self::LISTENER_ID, $listener);
    }
}

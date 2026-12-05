<?php

declare(strict_types=1);

namespace Bex\Behat\BrowserInitialiserExtension\ServiceContainer;

class Config
{
    public const CONFIG_KEY_CLOSE_BROWSER = 'close_browser_after_scenario';
    public const CONFIG_KEY_WINDOW_SIZE = 'browser_window_size';

    public const WINDOW_SIZE_MAX = 'max';

    /**
     * A width and a height in pixels, both positive whole numbers, for example 1024x768
     */
    private const WINDOW_SIZE_PATTERN = '/^([1-9][0-9]*)x([1-9][0-9]*)$/';

    private readonly bool $closeBrowser;

    private readonly bool $maximizeWindow;

    private readonly int $windowWidth;

    private readonly int $windowHeight;

    /**
     * @param array{close_browser_after_scenario: bool, browser_window_size: string} $config
     */
    public function __construct(array $config)
    {
        $windowSize = $config[self::CONFIG_KEY_WINDOW_SIZE];

        if (!self::isValidWindowSize($windowSize)) {
            throw new \InvalidArgumentException(sprintf('Invalid browser size: %s', $windowSize));
        }

        $this->closeBrowser = $config[self::CONFIG_KEY_CLOSE_BROWSER];
        $this->maximizeWindow = $windowSize === self::WINDOW_SIZE_MAX;

        preg_match(self::WINDOW_SIZE_PATTERN, $windowSize, $matches);
        $this->windowWidth = isset($matches[1]) ? (int) $matches[1] : 0;
        $this->windowHeight = isset($matches[2]) ? (int) $matches[2] : 0;
    }

    /**
     * Tells whether the given browser size setting is "max" or a width and a height, like 1024x768
     */
    public static function isValidWindowSize(mixed $size): bool
    {
        return $size === self::WINDOW_SIZE_MAX || (is_string($size) && preg_match(self::WINDOW_SIZE_PATTERN, $size) === 1);
    }

    public function shouldCloseBrowser(): bool
    {
        return $this->closeBrowser;
    }

    public function shouldMaximizeWindow(): bool
    {
        return $this->maximizeWindow;
    }

    /**
     * The window width in pixels, when the window is not maximized
     */
    public function getWindowWidth(): int
    {
        return $this->windowWidth;
    }

    /**
     * The window height in pixels, when the window is not maximized
     */
    public function getWindowHeight(): int
    {
        return $this->windowHeight;
    }
}

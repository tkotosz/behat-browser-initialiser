Behat-BrowserInitialiserExtension
=========================
[![License](https://poser.pugx.org/bex/behat-browser-initialiser/license)](https://packagist.org/packages/bex/behat-browser-initialiser)
[![Latest Stable Version](https://poser.pugx.org/bex/behat-browser-initialiser/version)](https://packagist.org/packages/bex/behat-browser-initialiser)
[![CI](https://github.com/tkotosz/behat-browser-initialiser/actions/workflows/ci.yml/badge.svg)](https://github.com/tkotosz/behat-browser-initialiser/actions/workflows/ci.yml)

Behat-BrowserInitialiserExtension sets up the browser for each scenario: it sizes or maximizes the browser window,
and can close the browser after each scenario.

Requirements
------------

- PHP 8.3 or newer
- Behat 4
- [FriendsOfBehat/MinkExtension](https://github.com/FriendsOfBehat/MinkExtension) 3

For Behat 3, use version 1 of this extension.

Installation
------------

Install it with composer:

```bash
composer require --dev bex/behat-browser-initialiser
```

Configuration
-------------

Enable the extension in `behat.php`, next to the Mink extension:

```php
<?php

use Behat\Config\Config;
use Behat\Config\Extension;
use Behat\Config\Profile;
use Behat\MinkExtension\ServiceContainer\MinkExtension;
use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension;

return (new Config())
    ->withProfile(
        (new Profile('default'))
            ->withExtension(new Extension(MinkExtension::class, [
                // your Mink configuration
            ]))
            ->withExtension(new Extension(BrowserInitialiserExtension::class))
    );
```

The extension has these settings. All of them are optional:

```php
new Extension(BrowserInitialiserExtension::class, [
    // The browser window size: 'max' to maximize the window, or the width and height in pixels. Default: 'max'
    'browser_window_size' => '1024x768',

    // Close the browser after each scenario, so every scenario starts with a fresh browser. Default: false
    'close_browser_after_scenario' => true,
])
```

Usage
-----

Before each scenario, and before each example of a scenario outline, the extension starts the browser of Mink's
default session for that scenario, then sizes or maximizes its window. For a `@javascript` scenario that is Mink's
JavaScript session.

With `close_browser_after_scenario`, the extension also closes that browser after each scenario and example.

Drivers that can't size a window, such as the BrowserKit driver, are skipped without a message. Other browser errors
are printed in the output, and don't fail the scenario.

Upgrading from version 1
------------------------

- Version 2 needs PHP 8.3, Behat 4 and FriendsOfBehat/MinkExtension 3 instead of the archived `behat/mink-extension`.
- Behat 4 doesn't accept the short extension name `Bex\Behat\BrowserInitialiserExtension` anymore. Use the full class
  name `Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension` in `behat.php` (see the
  configuration above).
- The window is now sized for each example of a scenario outline as well, and the browser is closed after each
  example when `close_browser_after_scenario` is on. Version 1 skipped them.
- The extension starts the browser before sizing its window. Since Mink 1.8, Mink starts the browser only when a page
  is visited, so version 1 printed "Base driver has not been created" with WebDriver-based drivers instead of sizing
  the window.
- `browser_window_size` must be `max` or two positive whole numbers, like `1024x768`. Version 1 also accepted values
  such as `1024x768x5` or `-1024x768`.

Development
-----------

The tests run Behat with this extension on small test projects. Most of them use a test-only Mink driver that records
the browser actions to a file instead of controlling a browser. Run them with Docker:

```bash
docker compose run --rm php composer update
docker compose run --rm php bin/behat
```

The tests in real Chrome need a Selenium server, which Docker Compose starts:

```bash
docker compose --profile chrome up -d selenium
docker compose run --rm php bin/behat --profile=chrome
```

Choose another PHP version with `PHP_VERSION`, for example the oldest supported one with the oldest dependencies:

```bash
PHP_VERSION=8.3 docker compose run --rm php composer update --prefer-lowest
PHP_VERSION=8.3 docker compose run --rm php bin/behat
```

Check the code with PHPStan on its strictest level:

```bash
docker compose run --rm php bin/phpstan
```

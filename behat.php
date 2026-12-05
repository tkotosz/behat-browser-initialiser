<?php

use Behat\Config\Config;
use Behat\Config\Filter\TagFilter;
use Behat\Config\GherkinOptions;
use Behat\Config\Profile;
use Behat\Config\Suite;

// The default profile runs the tests that need no browser. The "chrome" profile runs the tests in real Chrome,
// which need a Selenium server at the WEBDRIVER_HOST address (see docker-compose.yml)
return (new Config())
    ->withProfile(
        (new Profile('default'))
            ->withSuite((new Suite('default'))->withContexts(FeatureContext::class))
            ->withGherkinOptions((new GherkinOptions())->withFilter(new TagFilter('~@chrome')))
    )
    ->withProfile(
        (new Profile('chrome'))
            ->withGherkinOptions((new GherkinOptions())->withFilter(new TagFilter('@chrome')))
    );

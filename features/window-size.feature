Feature: Browser window size
  In order to test a website at a known screen size
  As a developer
  I want the browser window to be sized before each scenario

  Background:
    Given I have the feature:
      """
      Feature: Website

      Scenario: First page
        Given I am on a page

      Scenario: Second page
        Given I am on a page
      """
    And I have the context:
      """
      <?php
      use Behat\Behat\Context\Context;
      use Behat\Step\Given;
      class FeatureContext implements Context
      {
          #[Given('I am on a page')]
          public function iAmOnAPage(): void
          {
          }
      }
      """

  Scenario: Maximize the window by default
    Given I have the configuration:
      """
      <?php
      use Behat\Config\Config;
      use Behat\Config\Extension;
      use Behat\Config\Profile;
      use Behat\MinkExtension\ServiceContainer\MinkExtension;
      use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension;
      use Bex\Behat\BrowserInitialiserExtension\Tests\RecordingDriverExtension;
      return (new Config())->withProfile(
          (new Profile('default'))
              ->withExtension(new Extension(MinkExtension::class, [
                  'sessions' => ['default' => ['recording' => ['log_file' => 'browser.log']]],
              ]))
              ->withExtension(new Extension(RecordingDriverExtension::class))
              ->withExtension(new Extension(BrowserInitialiserExtension::class))
      );
      """
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And the browser actions should be:
      """
      start
      maximize
      maximize
      stop
      """

  Scenario: Set the window to the configured size
    Given I have the configuration:
      """
      <?php
      use Behat\Config\Config;
      use Behat\Config\Extension;
      use Behat\Config\Profile;
      use Behat\MinkExtension\ServiceContainer\MinkExtension;
      use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension;
      use Bex\Behat\BrowserInitialiserExtension\Tests\RecordingDriverExtension;
      return (new Config())->withProfile(
          (new Profile('default'))
              ->withExtension(new Extension(MinkExtension::class, [
                  'sessions' => ['default' => ['recording' => ['log_file' => 'browser.log']]],
              ]))
              ->withExtension(new Extension(RecordingDriverExtension::class))
              ->withExtension(new Extension(BrowserInitialiserExtension::class, [
                  'browser_window_size' => '1024x768',
              ]))
      );
      """
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And the browser actions should be:
      """
      start
      resize 1024x768
      resize 1024x768
      stop
      """

  Scenario: Size the window for each example of a scenario outline
    Given I have the feature:
      """
      Feature: Website

      Scenario Outline: Pages
        Given I am on the <page> page

        Examples:
          | page   |
          | first  |
          | second |
      """
    And I have the context:
      """
      <?php
      use Behat\Behat\Context\Context;
      use Behat\Step\Given;
      class FeatureContext implements Context
      {
          #[Given('I am on the :page page')]
          public function iAmOnThePage(string $page): void
          {
          }
      }
      """
    And I have the configuration:
      """
      <?php
      use Behat\Config\Config;
      use Behat\Config\Extension;
      use Behat\Config\Profile;
      use Behat\MinkExtension\ServiceContainer\MinkExtension;
      use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension;
      use Bex\Behat\BrowserInitialiserExtension\Tests\RecordingDriverExtension;
      return (new Config())->withProfile(
          (new Profile('default'))
              ->withExtension(new Extension(MinkExtension::class, [
                  'sessions' => ['default' => ['recording' => ['log_file' => 'browser.log']]],
              ]))
              ->withExtension(new Extension(RecordingDriverExtension::class))
              ->withExtension(new Extension(BrowserInitialiserExtension::class, [
                  'browser_window_size' => '800x600',
              ]))
      );
      """
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And the browser actions should be:
      """
      start
      resize 800x600
      resize 800x600
      stop
      """

  Scenario: Size the window of the session that Mink chose for the scenario
    Given I have the feature:
      """
      Feature: Website

      Scenario: Page without JavaScript
        Given I am on a page

      @javascript
      Scenario: Page with JavaScript
        Given I am on a page
      """
    And I have the configuration:
      """
      <?php
      use Behat\Config\Config;
      use Behat\Config\Extension;
      use Behat\Config\Profile;
      use Behat\MinkExtension\ServiceContainer\MinkExtension;
      use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension;
      use Bex\Behat\BrowserInitialiserExtension\Tests\RecordingDriverExtension;
      return (new Config())->withProfile(
          (new Profile('default'))
              ->withExtension(new Extension(MinkExtension::class, [
                  'default_session' => 'http',
                  'javascript_session' => 'browser',
                  'sessions' => [
                      'http' => ['browserkit_http' => null],
                      'browser' => ['recording' => ['log_file' => 'browser.log']],
                  ],
              ]))
              ->withExtension(new Extension(RecordingDriverExtension::class))
              ->withExtension(new Extension(BrowserInitialiserExtension::class, [
                  'browser_window_size' => '1024x768',
              ]))
      );
      """
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And the browser actions should be:
      """
      start
      resize 1024x768
      stop
      """

  Scenario: Skip drivers that can't size the window without a message
    Given I have the configuration:
      """
      <?php
      use Behat\Config\Config;
      use Behat\Config\Extension;
      use Behat\Config\Profile;
      use Behat\MinkExtension\ServiceContainer\MinkExtension;
      use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension;
      return (new Config())->withProfile(
          (new Profile('default'))
              ->withExtension(new Extension(MinkExtension::class, [
                  'sessions' => ['default' => ['browserkit_http' => null]],
              ]))
              ->withExtension(new Extension(BrowserInitialiserExtension::class, [
                  'browser_window_size' => '1024x768',
                  'close_browser_after_scenario' => true,
              ]))
      );
      """
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And I should not see the message "not supported"

  Scenario: Print browser errors without failing the scenario
    Given I have the configuration:
      """
      <?php
      use Behat\Config\Config;
      use Behat\Config\Extension;
      use Behat\Config\Profile;
      use Behat\MinkExtension\ServiceContainer\MinkExtension;
      use Bex\Behat\BrowserInitialiserExtension\ServiceContainer\BrowserInitialiserExtension;
      use Bex\Behat\BrowserInitialiserExtension\Tests\RecordingDriverExtension;
      return (new Config())->withProfile(
          (new Profile('default'))
              ->withExtension(new Extension(MinkExtension::class, [
                  'sessions' => ['default' => ['recording' => [
                      'log_file' => 'browser.log',
                      'window_error' => 'The browser window has crashed',
                  ]]],
              ]))
              ->withExtension(new Extension(RecordingDriverExtension::class))
              ->withExtension(new Extension(BrowserInitialiserExtension::class))
      );
      """
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And I should see the message "The browser window has crashed"

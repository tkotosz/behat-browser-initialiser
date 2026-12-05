@chrome
Feature: Window size in real Chrome
  In order to trust the window size in my browser tests
  As a developer
  I want the window of a real browser to get the configured size

  These scenarios need a Selenium server with Chrome at the WEBDRIVER_HOST address, and run with the "chrome"
  profile (see docker-compose.yml).

  Background:
    Given I have the context:
      """
      <?php
      use Behat\MinkExtension\Context\RawMinkContext;
      use Behat\Step\Then;
      class FeatureContext extends RawMinkContext
      {
          #[Then('the window should be :width by :height pixels')]
          public function theWindowShouldBe(int $width, int $height): void
          {
              $size = $this->getSession()->evaluateScript('return window.outerWidth + "x" + window.outerHeight');
              if ($size !== $width . 'x' . $height) {
                  throw new \RuntimeException("The window is $size");
              }
          }

          #[Then('the window should fill the screen')]
          public function theWindowShouldFillTheScreen(): void
          {
              $sizes = $this->getSession()->evaluateScript(
                  'return window.outerWidth + "x" + window.outerHeight + " on " + screen.availWidth + "x" + screen.availHeight'
              );
              [$window, $screen] = explode(' on ', $sizes);
              if ($window !== $screen) {
                  throw new \RuntimeException("The window is $sizes screen");
              }
          }
      }
      """

  Scenario: Set the window to the configured size
    Given I have the feature:
      """
      Feature: Website

      Scenario: Page
        Then the window should be 1024 by 768 pixels
      """
    And I have the configuration:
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
                  'sessions' => ['default' => ['webdriver_classic' => [
                      'browser' => 'chrome',
                      'wd_host' => getenv('WEBDRIVER_HOST') ?: 'http://localhost:4444',
                  ]]],
              ]))
              ->withExtension(new Extension(BrowserInitialiserExtension::class, [
                  'browser_window_size' => '1024x768',
              ]))
      );
      """
    When I run Behat
    Then it should pass with "1 scenario (1 passed)"

  Scenario: Maximize the window
    Given I have the feature:
      """
      Feature: Website

      Scenario: Page
        Then the window should fill the screen
      """
    And I have the configuration:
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
                  'sessions' => ['default' => ['webdriver_classic' => [
                      'browser' => 'chrome',
                      'wd_host' => getenv('WEBDRIVER_HOST') ?: 'http://localhost:4444',
                  ]]],
              ]))
              ->withExtension(new Extension(BrowserInitialiserExtension::class))
      );
      """
    When I run Behat
    Then it should pass with "1 scenario (1 passed)"

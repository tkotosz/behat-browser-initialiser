Feature: Configuration
  In order to notice mistakes in the configuration
  As a developer
  I want Behat to stop with an error when the browser size is invalid

  Background:
    Given I have the feature:
      """
      Feature: Website

      Scenario: Page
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

  Scenario Outline: Reject an invalid browser size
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
                  'browser_window_size' => '<size>',
              ]))
      );
      """
    When I run Behat
    Then it should fail with "Invalid browser size: <size>. Valid values: 'max' or 'WIDTHxHEIGHT'"
    And the browser actions should be:
      """
      """

    Examples:
      | size       |
      | asdf       |
      | MAX        |
      | 1024       |
      | 1024x      |
      | 1024x768x5 |
      | -1024x768  |
      | 1024.5x768 |
      | 0x768      |
      | 1024 x 768 |

  Scenario: Accept a number as the browser size setting only in the WIDTHxHEIGHT form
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
                  'browser_window_size' => 1024,
              ]))
      );
      """
    When I run Behat
    Then it should fail with "Invalid browser size: 1024. Valid values: 'max' or 'WIDTHxHEIGHT'"

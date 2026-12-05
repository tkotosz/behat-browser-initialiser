Feature: Closing the browser
  In order to start each scenario with a fresh browser
  As a developer
  I want the browser to be closed after each scenario

  Background:
    Given I have the context:
      """
      <?php
      use Behat\Behat\Context\Context;
      use Behat\Step\Given;
      class FeatureContext implements Context
      {
          #[Given('I am on the :page page')]
          public function iAmOnThePage(string $page): void
          {
              if ($page === 'missing') {
                  throw new \RuntimeException('Page not found');
              }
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
                  'close_browser_after_scenario' => true,
              ]))
      );
      """

  Scenario: Close the browser after each scenario
    Given I have the feature:
      """
      Feature: Website

      Scenario: First page
        Given I am on the first page

      Scenario: Second page
        Given I am on the second page
      """
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And the browser actions should be:
      """
      start
      maximize
      stop
      start
      maximize
      stop
      """

  Scenario: Close the browser after each example of a scenario outline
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
    When I run Behat
    Then it should pass with "2 scenarios (2 passed)"
    And the browser actions should be:
      """
      start
      maximize
      stop
      start
      maximize
      stop
      """

  Scenario: Close the browser after a failed scenario too
    Given I have the feature:
      """
      Feature: Website

      Scenario: Missing page
        Given I am on the missing page

      Scenario: Second page
        Given I am on the second page
      """
    When I run Behat
    Then it should fail with "2 scenarios (1 passed, 1 failed)"
    And the browser actions should be:
      """
      start
      maximize
      stop
      start
      maximize
      stop
      """

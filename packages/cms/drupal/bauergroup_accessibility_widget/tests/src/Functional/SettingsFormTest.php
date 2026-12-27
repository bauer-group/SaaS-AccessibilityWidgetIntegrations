<?php

declare(strict_types=1);

namespace Drupal\Tests\bauergroup_accessibility_widget\Functional;

use Drupal\Tests\BrowserTestBase;
use Drupal\language\Entity\ConfigurableLanguage;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

// cspell:ignore barrierefreiheit barrierefreiheits barrierefreiheitserklärung
// cspell:ignore eine eingeben farbe gültige markenfarbe
/**
 * Tests the settings form and the public page.
 */
#[Group('bauergroup_accessibility_widget')]
#[RunTestsInSeparateProcesses]
final class SettingsFormTest extends BrowserTestBase {

  private const PATH = 'admin/config/user-interface/bauergroup-accessibility-widget';

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['bauergroup_accessibility_widget', 'help'];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * Tests that the form needs the permission.
   */
  public function testAccess(): void {
    $this->drupalGet(self::PATH);
    $this->assertSession()->statusCodeEquals(403);

    $this->drupalLogin($this->drupalCreateUser(['access administration pages']));
    $this->drupalGet(self::PATH);
    $this->assertSession()->statusCodeEquals(403);
  }

  /**
   * Tests that the form saves valid values and rejects wrong ones.
   */
  public function testForm(): void {
    $this->drupalGet('<front>');
    $this->assertSession()->responseContains('"position":"bottom-right"');
    $this->assertSession()->elementsCount('css', 'script[data-aw-loader]', 1);

    $this->drupalLogin($this->drupalCreateUser(['administer site configuration']));
    $this->drupalGet(self::PATH);
    $this->assertSession()->elementNotExists('css', 'script[data-aw-loader]');

    $this->submitForm(['primaryColor' => '#12345'], 'Save configuration');
    $this->assertSession()->pageTextContains('Enter a valid hex color');
    $this->submitForm(['primaryColor' => '#123456', 'statementUrl' => 'javascript:alert(1)'], 'Save configuration');
    $this->assertSession()->pageTextContains('Enter an http(s) or mailto URL');

    $this->submitForm([
      'primaryColor' => ' #123456 ',
      'position' => 'top-left',
      'statementUrl' => '/accessibility',
      'feature_tts' => 'disabled',
      'hidePoweredBy' => TRUE,
    ], 'Save configuration');
    $this->assertSession()->pageTextContains('The configuration options have been saved.');
    $config = $this->config('bauergroup_accessibility_widget.settings');
    $this->assertSame('#123456', $config->get('primaryColor'));
    $this->assertTrue($config->get('hidePoweredBy'));

    // The page is in the page cache by now and must show the new settings.
    $this->drupalLogout();
    $this->drupalGet('<front>');
    $this->assertSession()->responseContains('"position":"top-left"');
    $this->assertSession()->responseContains('"statementUrl":"/accessibility"');
    $this->assertSession()->responseContains('"disabledFeatures":["tts"]');
  }

  /**
   * Tests the help page.
   */
  public function testHelp(): void {
    $this->drupalLogin($this->drupalCreateUser(['access help pages', 'administer site configuration']));
    $this->drupalGet('admin/help/bauergroup_accessibility_widget');
    $this->assertSession()->pageTextContains('Configuring the button and the panel');
    $this->clickLink('settings page');
    $this->assertSession()->addressEquals(self::PATH);
  }

  /**
   * Tests German texts in the admin pages and a link per language.
   */
  public function testMultilingual(): void {
    $this->container->get('module_installer')->install(['config_translation']);
    ConfigurableLanguage::createFromLangcode('de')->save();
    $this->rebuildContainer();
    $this->config('bauergroup_accessibility_widget.settings')->set('statementUrl', '/accessibility')->save();

    $this->drupalLogin($this->drupalCreateUser(['administer site configuration', 'translate configuration']));
    $this->drupalGet('de/' . self::PATH);
    $this->assertSession()->pageTextContains('Markenfarbe');
    $this->submitForm(['primaryColor' => 'red'], 'op');
    $this->assertSession()->pageTextContains('Bitte eine gültige Hex-Farbe eingeben');

    $this->drupalGet('de/' . self::PATH . '/translate/de/add');
    $this->assertSession()->pageTextContains('URL der Barrierefreiheitserklärung (Barrierefreiheits-Panel)');
    $this->submitForm([
      'translation[config_names][bauergroup_accessibility_widget.settings][statementUrl]' => '/barrierefreiheit',
    ], 'op');

    $this->drupalLogout();
    $this->drupalGet('de');
    $this->assertSession()->responseContains('"statementUrl":"/barrierefreiheit"');
    $this->drupalGet('<front>');
    $this->assertSession()->responseContains('"statementUrl":"/accessibility"');
  }

}

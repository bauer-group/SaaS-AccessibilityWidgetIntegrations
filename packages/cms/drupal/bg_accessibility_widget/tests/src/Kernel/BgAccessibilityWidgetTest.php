<?php

declare(strict_types=1);

namespace Drupal\Tests\bg_accessibility_widget\Kernel;

use Drupal\Core\Url;
use Drupal\KernelTests\KernelTestBase;
use Drupal\bg_accessibility_widget\WidgetSettings;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\Routing\Route;

// cspell:ignore funktionen inhalt
/**
 * Tests the settings, the page attachments and the German texts.
 */
#[Group('bg_accessibility_widget')]
#[RunTestsInSeparateProcesses]
final class BgAccessibilityWidgetTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['system', 'user', 'bg_accessibility_widget'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['bg_accessibility_widget']);
  }

  /**
   * Tests that the default settings are valid and wrong values are not.
   */
  public function testConfigSchema(): void {
    $data = $this->config('bg_accessibility_widget.settings')->getRawData();
    $this->assertSame([], $this->getViolations($data));

    $wrong = [
      'position' => 'nonsense',
      'primaryColor' => 'red;',
      'zIndex' => -5,
      'feature_tts' => 'maybe',
      'buttonLabel' => "two\nlines",
    ];
    $this->assertSame(array_keys($wrong), $this->getViolations($wrong + $data));

    foreach (['' => TRUE, '#fff' => TRUE, '#0058a3' => TRUE, '#0058a' => FALSE] as $color => $is_valid) {
      $this->assertSame($is_valid, $this->getViolations(['primaryColor' => $color] + $data) === [], "Color '$color'");
    }
  }

  /**
   * Tests that the settings have the same keys in the form and in the config.
   */
  public function testSettingsMatchConfig(): void {
    $data = $this->config('bg_accessibility_widget.settings')->getRawData();
    unset($data['langcode'], $data['_core']);
    $this->assertSame(array_column(WidgetSettings::schema()['fields'], 'key'), array_keys($data));
  }

  /**
   * Tests that the widget is on public pages only, and once.
   */
  public function testPageAttachments(): void {
    $this->config('bg_accessibility_widget.settings')->set('disclaimer', '</script>')->save();

    $attachments = $this->getAttachments('<front>', new Route('/'));
    $html_head = $attachments['#attached']['html_head'];
    $this->assertSame(['bg_accessibility_widget_config', 'bg_accessibility_widget_loader'], array_column($html_head, 1));
    $script = (string) $html_head[0][0]['#value'];
    $this->assertStringContainsString('"position":"bottom-right"', $script);
    $this->assertStringNotContainsString('</script>', $script);
    $this->assertStringEndsWith('/accessibility-widget-loader.min.js', $html_head[1][0]['#attributes']['src']);

    $admin = $this->getAttachments('bg_accessibility_widget.settings', new Route('/admin', [], [], ['_admin_route' => TRUE]));
    $this->assertArrayNotHasKey('#attached', $admin);

    foreach ([$attachments, $admin] as $build) {
      $this->assertContains('config:bg_accessibility_widget.settings', $build['#cache']['tags']);
      $this->assertContains('route', $build['#cache']['contexts']);
    }
  }

  /**
   * Tests that the update adds the language and changes nothing else.
   */
  public function testPostUpdate(): void {
    $config = $this->config('bg_accessibility_widget.settings');
    $config->clear('langcode')->set('position', 'top-left')->save();
    $before = $config->getRawData();

    require_once dirname(__DIR__, 3) . '/bg_accessibility_widget.post_update.php';
    bg_accessibility_widget_post_update_add_langcode();

    $this->assertEquals($before + ['langcode' => 'en'], $this->config('bg_accessibility_widget.settings')->getRawData());
  }

  /**
   * Tests that German works without Locale and touches only our texts.
   */
  public function testGermanTexts(): void {
    $context = ['context' => 'bg_accessibility_widget'];
    $translation = $this->container->get('string_translation');
    foreach (['de', 'de-at'] as $langcode) {
      $options = ['langcode' => $langcode];
      // phpcs:disable Drupal.Semantics.FunctionT.NotLiteralString
      $this->assertSame('Inhalt', (string) $translation->translate('Content', [], $options + $context));
      $this->assertSame('Content', (string) $translation->translate('Content', [], $options));
      // phpcs:enable
    }
    $this->assertSame('Content', (string) $translation->translate('Content', [], ['langcode' => 'fr'] + $context));
    $this->assertSame('Content', (string) $translation->translate('Content', [], $context));

    foreach (WidgetSettings::schema()['fields'] as $field) {
      $help = $field['help'] ?? NULL;
      if ($help) {
        $source = $help->getUntranslatedString();
        // phpcs:ignore Drupal.Semantics.FunctionT.NotLiteralString
        $this->assertNotSame($source, (string) $translation->translate($source, [], ['langcode' => 'de'] + $context));
      }
    }
  }

  /**
   * Tests that a translation of the site wins over the bundled one.
   */
  public function testSiteTranslationWins(): void {
    $this->enableModules(['language', 'locale', 'file', 'field']);
    $this->installSchema('locale', ['locales_source', 'locales_target', 'locales_location', 'locale_file']);
    $storage = $this->container->get('locale.storage');
    $source = $storage->createString([
      'source' => 'Content',
      'context' => 'bg_accessibility_widget',
    ])->save();
    $storage->createTranslation([
      'lid' => $source->getId(),
      'language' => 'de',
      'translation' => 'Inhalt der Website',
    ])->save();

    $options = ['langcode' => 'de', 'context' => 'bg_accessibility_widget'];
    $translation = $this->container->get('string_translation');
    $this->assertSame('Inhalt der Website', (string) $translation->translate('Content', [], $options));
    $this->assertSame('Funktionen', (string) $translation->translate('Features', [], $options));
  }

  /**
   * Tests the help page.
   */
  public function testHelp(): void {
    $help = $this->container->get('module_handler')->invoke('bg_accessibility_widget', 'help', [
      'help.page.bg_accessibility_widget',
      $this->container->get('current_route_match'),
    ]);
    $this->assertStringStartsWith('<h2>About</h2>', $help);
    $this->assertStringContainsString(Url::fromRoute('bg_accessibility_widget.settings')->toString(), $help);
  }

  /**
   * Returns the keys that violate the config schema.
   */
  private function getViolations(array $data): array {
    $violations = $this->container->get('config.typed')
      ->createFromNameAndData('bg_accessibility_widget.settings', $data)
      ->validate();
    $keys = [];
    foreach ($violations as $violation) {
      $keys[] = $violation->getPropertyPath();
    }
    return $keys;
  }

  /**
   * Returns what the module attaches to the page of a route.
   */
  private function getAttachments(string $route_name, Route $route): array {
    $request = Request::create($route->getPath());
    $request->setSession(new Session(new MockArraySessionStorage()));
    $request->attributes->set('_route', $route_name);
    $request->attributes->set('_route_object', $route);
    $this->container->get('request_stack')->push($request);

    $attachments = [];
    $this->container->get('module_handler')->invokeAllWith('page_attachments', function (callable $hook, string $module) use (&$attachments): void {
      if ($module === 'bg_accessibility_widget') {
        $hook($attachments);
      }
    });
    return $attachments;
  }

}

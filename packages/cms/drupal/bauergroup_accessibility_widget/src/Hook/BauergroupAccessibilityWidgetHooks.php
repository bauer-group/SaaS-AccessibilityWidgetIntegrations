<?php

declare(strict_types=1);

namespace Drupal\bauergroup_accessibility_widget\Hook;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\Markup;
use Drupal\Core\Routing\AdminContext;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;
use Drupal\bauergroup_accessibility_widget\ConfigBuilder;
use Drupal\bauergroup_accessibility_widget\WidgetSettings;

/**
 * Hook implementations of the BAUER GROUP Accessibility Widget module.
 */
final class BauergroupAccessibilityWidgetHooks {

  use StringTranslationTrait;

  public function __construct(
    private readonly ConfigFactoryInterface $configFactory,
    private readonly AdminContext $adminContext,
  ) {}

  /**
   * Implements hook_page_attachments().
   */
  #[Hook('page_attachments')]
  public function pageAttachments(array &$attachments): void {
    $config = $this->configFactory->get('bauergroup_accessibility_widget.settings');

    // Cached pages must change with the settings and must not be shared between
    // admin and public routes.
    CacheableMetadata::createFromRenderArray($attachments)
      ->addCacheableDependency($config)
      ->addCacheContexts(['route'])
      ->applyTo($attachments);

    // Up to 3.4 the module had other names, see hook_install(). While an old
    // one is active, it loads the widget.
    $has_old_module = function_exists('bg_accessibility_widget_fields') || function_exists('accessibility_widget_fields');
    if ($has_old_module || $this->adminContext->isAdminRoute()) {
      return;
    }

    ['config' => $values, 'loader' => $loader] = ConfigBuilder::build(
      WidgetSettings::schema(),
      static fn (array $field) => $config->get($field['key'])
    );

    // The function toJson() escapes every <, >, &, ' and ", so the value cannot
    // break out of the <script> element; Markup::create() emits it verbatim.
    $attachments['#attached']['html_head'][] = [
      [
        '#type' => 'html_tag',
        '#tag' => 'script',
        '#value' => Markup::create('window.AccessibilityWidgetConfig = ' . ConfigBuilder::toJson($values) . ';'),
      ],
      'bauergroup_accessibility_widget_config',
    ];

    $attachments['#attached']['html_head'][] = [
      [
        '#type' => 'html_tag',
        '#tag' => 'script',
        '#attributes' => [
          'src' => $loader,
          'defer' => 'defer',
          'data-aw-loader' => '1',
        ],
      ],
      'bauergroup_accessibility_widget_loader',
    ];
  }

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name): ?string {
    if ($route_name !== 'help.page.bauergroup_accessibility_widget') {
      return NULL;
    }
    $settings = Url::fromRoute('bauergroup_accessibility_widget.settings')->toString();

    return '<h2>' . $this->t('About', [], ['context' => 'bauergroup_accessibility_widget']) . '</h2>'
      . '<p>' . $this->t('The BAUER GROUP Accessibility Widget module adds a button to every public page. The button opens a panel where visitors adjust the page: text size, contrast, spacing, reading aids and more. For more information, see the <a href=":documentation">online documentation for the BAUER GROUP Accessibility Widget module</a>.', [':documentation' => 'https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md'], ['context' => 'bauergroup_accessibility_widget']) . '</p>'
      . '<h2>' . $this->t('Uses', [], ['context' => 'bauergroup_accessibility_widget']) . '</h2>'
      . '<dl>'
      . '<dt>' . $this->t('Configuring the button and the panel', [], ['context' => 'bauergroup_accessibility_widget']) . '</dt>'
      . '<dd>' . $this->t('On the <a href=":settings">settings page</a> you choose the color, position and language, switch single functions on or off, and link your accessibility statement and your contact page.', [':settings' => $settings], ['context' => 'bauergroup_accessibility_widget']) . '</dd>'
      . '<dt>' . $this->t('Translating texts and links', [], ['context' => 'bauergroup_accessibility_widget']) . '</dt>'
      . '<dd>' . $this->t('With the Configuration Translation module, a multilingual site can have its own button label, disclaimer and links per language.', [], ['context' => 'bauergroup_accessibility_widget']) . '</dd>'
      . '<dt>' . $this->t('Loading the widget from your own server', [], ['context' => 'bauergroup_accessibility_widget']) . '</dt>'
      . '<dd>' . $this->t('Browsers load the widget from widgets.professional-hosting.com, which sees the IP address of your visitors. To avoid that, host the files yourself and enter their address under "Advanced / self-hosting".', [], ['context' => 'bauergroup_accessibility_widget']) . '</dd>'
      . '<dt>' . $this->t('Hiding the provider credit', [], ['context' => 'bauergroup_accessibility_widget']) . '</dt>'
      . '<dd>' . $this->t('The panel contains a link to its provider. You can switch it off under "Behavior".', [], ['context' => 'bauergroup_accessibility_widget']) . '</dd>'
      . '</dl>';
  }

}

<?php

declare(strict_types=1);

namespace Drupal\bauergroup_accessibility_widget;

use Drupal\Core\StringTranslation\Translator\StaticTranslation;

/**
 * Translates the module into German without localize.drupal.org.
 *
 * The strings of the module have a context of their own, so this does not touch
 * the strings of other modules.
 */
final class GermanTranslation extends StaticTranslation {

  /**
   * {@inheritdoc}
   */
  protected function getLanguage($langcode): array {
    // German, also with a region, such as 'de-at'.
    return explode('-', (string) $langcode)[0] === 'de' ? require dirname(__DIR__) . '/translations/de.php' : [];
  }

}

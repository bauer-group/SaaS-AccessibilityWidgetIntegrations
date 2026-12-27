<?php

/**
 * @file
 * Post update functions for the BAUER GROUP Accessibility Widget module.
 */

declare(strict_types=1);

/**
 * Store the language of the settings, so that their texts can be translated.
 */
function bg_accessibility_widget_post_update_add_langcode(): void {
  $config = \Drupal::configFactory()->getEditable('bg_accessibility_widget.settings');
  if (!$config->isNew() && $config->get('langcode') === NULL) {
    $config->set('langcode', \Drupal::languageManager()->getDefaultLanguage()->getId())->save();
  }
}

<?php

declare(strict_types=1);

namespace Drupal\bauergroup_accessibility_widget\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\bauergroup_accessibility_widget\ConfigBuilder;
use Drupal\bauergroup_accessibility_widget\WidgetSettings;

/**
 * Configure Accessibility Widget settings.
 *
 * The form follows the generated schema in WidgetSettings: one collapsible
 * group per section, one element per option.
 */
final class SettingsForm extends ConfigFormBase {

  private const SETTINGS = 'bauergroup_accessibility_widget.settings';

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'bauergroup_accessibility_widget_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return [self::SETTINGS];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config(self::SETTINGS);
    $schema = WidgetSettings::schema();

    foreach ($schema['groups'] as $group) {
      $form[$group['id']] = [
        '#type' => 'details',
        '#title' => $group['label'],
        '#description' => $group['help'] ?? NULL,
        '#open' => $group['id'] === 'appearance',
      ];
    }

    foreach ($schema['fields'] as $field) {
      $form[$field['group']][$field['key']] = $this->element($field, $config->get($field['key']));
    }

    return parent::buildForm($form, $form_state);
  }

  /**
   * Builds the render element for a single field.
   */
  private function element(array $field, mixed $stored): array {
    $default = $stored ?? ($field['default'] ?? '');
    $element = ['#title' => $field['label']];

    if (!empty($field['help'])) {
      $element['#description'] = $field['help'];
    }

    switch ($field['type']) {
      case 'enum':
      case 'feature_state':
        $element['#type'] = 'select';
        $element['#options'] = $field['options'];
        $element['#default_value'] = (string) $default;
        break;

      case 'bool':
        $element['#type'] = 'checkbox';
        $element['#default_value'] = (bool) $default;
        break;

      case 'int':
        $element['#type'] = 'number';
        $element['#default_value'] = (int) $default;
        if (isset($field['min'])) {
          $element['#min'] = $field['min'];
        }
        break;

      case 'url':
        // Not '#type' => 'url': it rejects a path such as /accessibility.
        $element['#type'] = 'textfield';
        $element['#maxlength'] = 2048;
        $element['#default_value'] = (string) $default;
        break;

      default:
        $element['#type'] = 'textfield';
        $element['#default_value'] = (string) $default;
        if ($field['type'] === 'color') {
          $element['#size'] = 12;
        }
    }

    return $element;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    foreach (WidgetSettings::schema()['fields'] as $field) {
      $value = trim((string) $form_state->getValue($field['key']));
      if ($value === '') {
        continue;
      }
      if ($field['type'] === 'color' && !preg_match('/^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i', $value)) {
        $form_state->setErrorByName(
          $field['key'],
          $this->t('Enter a valid hex color, for example #0058a3.', [], ['context' => 'bauergroup_accessibility_widget'])
        );
      }
      if (($field['validate'] ?? '') === 'url-safe' && !ConfigBuilder::isSafeUrl($value)) {
        $form_state->setErrorByName(
          $field['key'],
          $this->t('Enter an http(s) or mailto URL, or a path such as /accessibility.', [], ['context' => 'bauergroup_accessibility_widget'])
        );
      }
    }
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $config = $this->config(self::SETTINGS);
    foreach (WidgetSettings::schema()['fields'] as $field) {
      $value = $form_state->getValue($field['key']);
      $config->set($field['key'], match ($field['type']) {
        'bool' => (bool) $value,
        'int' => (int) $value,
        default => trim((string) $value),
      });
    }
    $config->save();

    parent::submitForm($form, $form_state);
  }

}

<?php
/**
 * Plugin Name:       Accessibility Widget
 * Description:       BAUER GROUP Accessibility Widget — BFSG / EN 301 549 / WCAG 2.2 AA. Loaded from the CDN, always current.
 * Version:           2.2.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            BAUER GROUP
 * Author URI:        https://www.bauer-group.com
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       accessibility-widget
 * Domain Path:       /languages
 * Update URI:        https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations
 */

// Keep the Update URI header: the slug accessibility-widget belongs to another
// vendor on WordPress.org. Without the header WordPress would offer that plugin
// as an update of this one and replace it.

use BauerGroup\AccessibilityWidget\ConfigBuilder;

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/inc/ConfigBuilder.php';

define('ACCESSIBILITY_WIDGET_VERSION', '2.2.0');
define('ACCESSIBILITY_WIDGET_SLUG', 'accessibility-widget');

/** Settings option key. */
const ACCESSIBILITY_WIDGET_OPTION = 'accessibility_widget_options';

/** Raise this when accessibility_widget_upgrade() has something new to migrate. */
const ACCESSIBILITY_WIDGET_SETTINGS_VERSION = 1;

/** The generated config schema (groups + fields + defaults + asset metadata). */
function accessibility_widget_schema(): array
{
    static $schema = null;
    if ($schema === null) {
        $schema = require __DIR__ . '/inc/config-schema.php';
    }
    return $schema;
}

/** Translate a generated (variable) string against this plugin's text domain. */
function accessibility_widget_t(string $text): string
{
    // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- strings are generated; catalogs ship with the plugin.
    return $text === '' ? '' : translate($text, 'accessibility-widget');
}

/** Load the German (and any other) translations. */
add_action('init', static function (): void {
    load_plugin_textdomain('accessibility-widget', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

/** Defaults map (key => stored string), derived from the schema. */
function accessibility_widget_defaults(): array
{
    $defaults = [];
    foreach (accessibility_widget_schema()['fields'] as $field) {
        $value = $field['default'] ?? '';
        if (is_bool($value)) {
            $value = $value ? '1' : '';
        }
        $defaults[$field['key']] = is_scalar($value) ? (string) $value : '';
    }
    return $defaults;
}

/** Bring settings that an older plugin version stored up to date, once. */
function accessibility_widget_upgrade(): void
{
    if ((int) get_option('accessibility_widget_settings_version', 0) >= ACCESSIBILITY_WIDGET_SETTINGS_VERSION) {
        return;
    }

    $stored = get_option(ACCESSIBILITY_WIDGET_OPTION);
    if (is_array($stored)) {
        // Options that widget 2.0 no longer has.
        unset($stored['respectReducedMotion'], $stored['cssPath'], $stored['cssIntegrity']);
        // The old default is a VoiceOver command. Custom and empty (= off) shortcuts stay.
        if (($stored['keyboardShortcut'] ?? null) === 'ctrl+alt+a') {
            $stored['keyboardShortcut'] = 'alt+shift+k';
        }
        update_option(ACCESSIBILITY_WIDGET_OPTION, $stored);
    }
    update_option('accessibility_widget_settings_version', ACCESSIBILITY_WIDGET_SETTINGS_VERSION);
}
add_action('plugins_loaded', 'accessibility_widget_upgrade');

/** Enqueue the inline config + the deferred loader on every front-end page. */
function accessibility_widget_enqueue(): void
{
    $schema = accessibility_widget_schema();
    $opts = wp_parse_args(get_option(ACCESSIBILITY_WIDGET_OPTION, []), accessibility_widget_defaults());
    ['config' => $config, 'loader' => $loader] = ConfigBuilder::build($schema, static fn (array $field) => $opts[$field['key']] ?? null);

    wp_register_script('accessibility-widget-inline-config', '', [], ACCESSIBILITY_WIDGET_VERSION, true);
    wp_enqueue_script('accessibility-widget-inline-config');
    wp_add_inline_script('accessibility-widget-inline-config', 'window.AccessibilityWidgetConfig = ' . ConfigBuilder::toJson($config) . ';', 'before');

    wp_enqueue_script(
        'accessibility-widget-loader',
        esc_url($loader),
        [],
        null, // The CDN URL carries the major version; no query string.
        ['strategy' => 'defer', 'in_footer' => true]
    );
}
add_action('wp_enqueue_scripts', 'accessibility_widget_enqueue');

/** Register the single array option with a schema-driven sanitizer. */
function accessibility_widget_register_settings(): void
{
    register_setting(ACCESSIBILITY_WIDGET_SLUG, ACCESSIBILITY_WIDGET_OPTION, [
        'type' => 'array',
        'sanitize_callback' => 'accessibility_widget_sanitize',
        'default' => [],
    ]);
}
add_action('admin_init', 'accessibility_widget_register_settings');

/** Sanitize every submitted field against the schema (whitelists + escaping). */
function accessibility_widget_sanitize($input): array
{
    $input = is_array($input) ? $input : [];
    $out = [];
    foreach (accessibility_widget_schema()['fields'] as $field) {
        $key = $field['key'];
        $raw = $input[$key] ?? null;
        switch ($field['type']) {
            case 'bool':
                $out[$key] = empty($raw) ? '' : '1';
                break;
            case 'int':
                $number = (int) $raw;
                if (isset($field['min']) && $number < $field['min']) {
                    $number = (int) $field['min'];
                }
                $out[$key] = (string) $number;
                break;
            case 'enum':
            case 'feature_state':
                $values = array_column($field['options'], 'value');
                $out[$key] = in_array($raw, $values, true) ? (string) $raw : (string) ($field['default'] ?? reset($values));
                break;
            case 'color':
                $out[$key] = sanitize_hex_color((string) $raw) ?: (string) ($field['default'] ?? '#0058a3');
                break;
            case 'url':
                $value = trim((string) $raw);
                if ($value !== '' && (($field['validate'] ?? '') !== 'url-safe' || ConfigBuilder::isSafeUrl($value))) {
                    $value = esc_url_raw($value);
                } else {
                    $value = '';
                }
                $out[$key] = $value;
                break;
            default:
                $out[$key] = sanitize_text_field((string) $raw);
        }
    }
    return $out;
}

/** Settings page (Settings → Accessibility Widget). */
function accessibility_widget_settings_page(): void
{
    add_options_page(
        'Accessibility Widget',
        'Accessibility Widget',
        'manage_options',
        ACCESSIBILITY_WIDGET_SLUG,
        'accessibility_widget_render_settings'
    );
}
add_action('admin_menu', 'accessibility_widget_settings_page');

/** Render one table row for a field, switching on its type. */
function accessibility_widget_render_field(array $field, array $opts): void
{
    $key = $field['key'];
    $id = 'aw_' . $key;
    $name = ACCESSIBILITY_WIDGET_OPTION . '[' . $key . ']';
    $value = (string) ($opts[$key] ?? ($field['default'] ?? ''));
    $label = accessibility_widget_t($field['label']);

    echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label></th><td>';
    switch ($field['type']) {
        case 'enum':
        case 'feature_state':
            echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';
            foreach ($field['options'] as $opt) {
                $opt_label = !empty($field['optionsTranslatable']) ? accessibility_widget_t($opt['label']) : $opt['label'];
                echo '<option value="' . esc_attr($opt['value']) . '" ' . selected($value, $opt['value'], false) . '>' . esc_html($opt_label) . '</option>';
            }
            echo '</select>';
            break;
        case 'bool':
            echo '<input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="1" ' . checked($value, '1', false) . ' />';
            break;
        case 'int':
            $min = isset($field['min']) ? ' min="' . esc_attr((string) $field['min']) . '"' : '';
            echo '<input type="number" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '"' . $min . ' class="small-text" />';
            break;
        case 'url':
            // Not type="url": browsers reject a path such as /accessibility there.
            echo '<input type="text" inputmode="url" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" class="large-text" />';
            break;
        default: // color, string
            echo '<input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" class="regular-text" />';
    }
    if (!empty($field['help'])) {
        echo '<p class="description">' . esc_html(accessibility_widget_t($field['help'])) . '</p>';
    }
    echo '</td></tr>';
}

/** Render the grouped settings form. */
function accessibility_widget_render_settings(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $schema = accessibility_widget_schema();
    $opts = wp_parse_args(get_option(ACCESSIBILITY_WIDGET_OPTION, []), accessibility_widget_defaults());
    $intro = accessibility_widget_t('Configure the lazy-loading widget. It loads from the CDN and stays current automatically.');
    $docs = accessibility_widget_t('Documentation');
    ?>
    <div class="wrap">
      <h1>Accessibility Widget</h1>
      <p>
        <?php echo esc_html($intro); ?>
        <a href="https://github.com/bauer-group/SaaS-AccessibilityWidget" target="_blank" rel="noopener"><?php echo esc_html($docs); ?></a>
      </p>
      <form method="post" action="options.php">
        <?php settings_fields(ACCESSIBILITY_WIDGET_SLUG); ?>
        <?php foreach ($schema['groups'] as $group): ?>
          <h2><?php echo esc_html(accessibility_widget_t($group['label'])); ?></h2>
          <table class="form-table" role="presentation">
            <?php
            foreach ($schema['fields'] as $field) {
                if ($field['group'] === $group['id']) {
                    accessibility_widget_render_field($field, $opts);
                }
            }
            ?>
          </table>
        <?php endforeach; ?>
        <?php submit_button(); ?>
      </form>
    </div>
    <?php
}

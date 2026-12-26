<?php
/**
 * Plugin Name:       BAUER GROUP Accessibility Widget
 * Description:       Accessibility panel for your visitors — BFSG / EN 301 549 / WCAG 2.2 AA. Loaded from the CDN, always current.
 * Version:           3.2.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            BAUER GROUP
 * Author URI:        https://www.bauer-group.com
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       bauer-group-accessibility-widget
 * Domain Path:       /languages
 * Update URI:        https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations
 */

// Keep the Update URI header until WordPress.org has approved the plugin. Without
// it, anyone who gets this slug there first could offer their code as our update.

use BauerGroup\AccessibilityWidget\WordPress\ConfigBuilder;

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/inc/ConfigBuilder.php';

define('BGAW_VERSION', '3.2.0');
define('BGAW_SLUG', 'bauer-group-accessibility-widget');

/** Settings option key. */
const BGAW_OPTION = 'bgaw_options';

/** Raise this when bgaw_upgrade() has something new to migrate. */
const BGAW_SETTINGS_VERSION = 1;

/** The generated config schema (groups + fields + defaults + asset metadata). */
function bgaw_schema(): array
{
    static $schema = null;
    if ($schema === null) {
        $schema = require __DIR__ . '/inc/config-schema.php';
    }
    return $schema;
}

/** Translate a generated (variable) string against this plugin's text domain. */
function bgaw_t(string $text): string
{
    // phpcs:ignore WordPress.WP.I18n.NonSingularStringLiteralText -- strings are generated; catalogs ship with the plugin.
    return $text === '' ? '' : translate($text, 'bauer-group-accessibility-widget');
}

/** Load the German (and any other) translations. */
add_action('init', static function (): void {
    load_plugin_textdomain('bauer-group-accessibility-widget', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

/** Defaults map (key => stored string), derived from the schema. */
function bgaw_defaults(): array
{
    $defaults = [];
    foreach (bgaw_schema()['fields'] as $field) {
        $value = $field['default'] ?? '';
        if (is_bool($value)) {
            $value = $value ? '1' : '';
        }
        $defaults[$field['key']] = is_scalar($value) ? (string) $value : '';
    }
    return $defaults;
}

/** Take over the settings of the plugin's versions up to 3.1, once. */
function bgaw_upgrade(): void
{
    if ((int) get_option('bgaw_settings_version', 0) >= BGAW_SETTINGS_VERSION) {
        return;
    }

    // Up to 3.1 the plugin was called accessibility-widget and used these names.
    $stored = get_option('accessibility_widget_options');
    if (is_array($stored) && get_option(BGAW_OPTION) === false) {
        // Below 1, the settings are from before 3.0 and widget 2.0.
        if ((int) get_option('accessibility_widget_settings_version', 0) < 1) {
            unset($stored['respectReducedMotion'], $stored['cssPath'], $stored['cssIntegrity']);
            // The old default is a VoiceOver command. Custom and empty (= off) shortcuts stay.
            if (($stored['keyboardShortcut'] ?? null) === 'ctrl+alt+a') {
                $stored['keyboardShortcut'] = 'alt+shift+k';
            }
        }
        update_option(BGAW_OPTION, $stored);
    }
    update_option('bgaw_settings_version', BGAW_SETTINGS_VERSION);
}
add_action('plugins_loaded', 'bgaw_upgrade');

/** Silence the plugin's version up to 3.1, which can be active next to this one. */
function bgaw_replace_old_plugin(): void
{
    if (!function_exists('accessibility_widget_enqueue') || !function_exists('accessibility_widget_sanitize')) {
        return;
    }
    remove_action('wp_enqueue_scripts', 'accessibility_widget_enqueue');
    remove_action('admin_menu', 'accessibility_widget_settings_page');
    add_action('admin_notices', static function (): void {
        if (current_user_can('activate_plugins')) {
            $text = bgaw_t('BAUER GROUP Accessibility Widget has replaced the old plugin “Accessibility Widget” and taken over its settings. You can delete the old plugin.');
            echo '<div class="notice notice-warning"><p>' . esc_html($text) . '</p></div>';
        }
    });
}
add_action('plugins_loaded', 'bgaw_replace_old_plugin');

/** Enqueue the inline config + the deferred loader on every front-end page. */
function bgaw_enqueue(): void
{
    $schema = bgaw_schema();
    $opts = wp_parse_args(get_option(BGAW_OPTION, []), bgaw_defaults());
    ['config' => $config, 'loader' => $loader] = ConfigBuilder::build($schema, static fn (array $field) => $opts[$field['key']] ?? null);

    wp_register_script('bgaw-config', '', [], BGAW_VERSION, true);
    wp_enqueue_script('bgaw-config');
    wp_add_inline_script('bgaw-config', 'window.AccessibilityWidgetConfig = ' . ConfigBuilder::toJson($config) . ';', 'before');

    wp_enqueue_script(
        'bgaw-loader',
        esc_url($loader),
        [],
        null, // The CDN URL carries the major version; no query string.
        ['strategy' => 'defer', 'in_footer' => true]
    );
}
add_action('wp_enqueue_scripts', 'bgaw_enqueue');

/** Register the single array option with a schema-driven sanitizer. */
function bgaw_register_settings(): void
{
    register_setting(BGAW_SLUG, BGAW_OPTION, [
        'type' => 'array',
        'sanitize_callback' => 'bgaw_sanitize',
        'default' => [],
    ]);
}
add_action('admin_init', 'bgaw_register_settings');

/** Sanitize every submitted field against the schema (whitelists + escaping). */
function bgaw_sanitize($input): array
{
    $input = is_array($input) ? $input : [];
    $out = [];
    foreach (bgaw_schema()['fields'] as $field) {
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
function bgaw_settings_page(): void
{
    add_options_page(
        'Accessibility Widget',
        'Accessibility Widget',
        'manage_options',
        BGAW_SLUG,
        'bgaw_render_settings'
    );
}
add_action('admin_menu', 'bgaw_settings_page');

/** Render one table row for a field, switching on its type. */
function bgaw_render_field(array $field, array $opts): void
{
    $key = $field['key'];
    $id = 'aw_' . $key;
    $name = BGAW_OPTION . '[' . $key . ']';
    $value = (string) ($opts[$key] ?? ($field['default'] ?? ''));
    $label = bgaw_t($field['label']);

    echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($label) . '</label></th><td>';
    switch ($field['type']) {
        case 'enum':
        case 'feature_state':
            echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';
            foreach ($field['options'] as $opt) {
                $opt_label = !empty($field['optionsTranslatable']) ? bgaw_t($opt['label']) : $opt['label'];
                echo '<option value="' . esc_attr($opt['value']) . '" ' . selected($value, $opt['value'], false) . '>' . esc_html($opt_label) . '</option>';
            }
            echo '</select>';
            break;
        case 'bool':
            echo '<input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="1" ' . checked($value, '1', false) . ' />';
            break;
        case 'int':
            // An empty min sets no limit.
            echo '<input type="number" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" min="' . esc_attr((string) ($field['min'] ?? '')) . '" class="small-text" />';
            break;
        case 'url':
            // Not type="url": browsers reject a path such as /accessibility there.
            echo '<input type="text" inputmode="url" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" class="large-text" />';
            break;
        default: // color, string
            echo '<input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" class="regular-text" />';
    }
    if (!empty($field['help'])) {
        echo '<p class="description">' . esc_html(bgaw_t($field['help'])) . '</p>';
    }
    echo '</td></tr>';
}

/** Render the grouped settings form. */
function bgaw_render_settings(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $schema = bgaw_schema();
    $opts = wp_parse_args(get_option(BGAW_OPTION, []), bgaw_defaults());
    $intro = bgaw_t('Configure the lazy-loading widget. It loads from the CDN and stays current automatically.');
    $docs = bgaw_t('Documentation');
    ?>
    <div class="wrap">
      <h1>Accessibility Widget</h1>
      <p>
        <?php echo esc_html($intro); ?>
        <a href="https://github.com/bauer-group/SaaS-AccessibilityWidget" target="_blank" rel="noopener"><?php echo esc_html($docs); ?></a>
      </p>
      <form method="post" action="options.php">
        <?php settings_fields(BGAW_SLUG); ?>
        <?php foreach ($schema['groups'] as $group): ?>
          <h2><?php echo esc_html(bgaw_t($group['label'])); ?></h2>
          <table class="form-table" role="presentation">
            <?php
            foreach ($schema['fields'] as $field) {
                if ($field['group'] === $group['id']) {
                    bgaw_render_field($field, $opts);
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

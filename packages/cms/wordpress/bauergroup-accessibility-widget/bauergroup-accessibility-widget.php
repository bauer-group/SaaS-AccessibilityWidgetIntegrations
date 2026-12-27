<?php
/**
 * Plugin Name:       BAUER GROUP Accessibility Widget
 * Description:       Adds an accessibility panel for your visitors: text size, contrast, read aloud and more. Loaded from the BAUER GROUP CDN.
 * Version:           4.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            BAUER GROUP
 * Author URI:        https://www.bauer-group.com
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       bauergroup-accessibility-widget
 * Domain Path:       /languages
 * Update URI:        https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations
 */

// Keep the Update URI header until WordPress.org has approved the plugin. Without
// it, anyone who gets this slug there first could offer their code as our update.

use BAUERGROUP\AccessibilityWidget\ConfigBuilder;

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/inc/ConfigBuilder.php';

define('BAUERGROUP_ACCESSIBILITY_WIDGET_VERSION', '4.0.0');
define('BAUERGROUP_ACCESSIBILITY_WIDGET_SLUG', 'bauergroup-accessibility-widget');

/** Settings option key. */
const BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION = 'bauergroup_accessibility_widget_options';

/** Raise this when bauergroup_accessibility_widget_upgrade() has something new to migrate. */
const BAUERGROUP_ACCESSIBILITY_WIDGET_SETTINGS_VERSION = 1;

/** The generated config schema with translated labels; call it on init or later. */
function bauergroup_accessibility_widget_schema(): array
{
    static $schema = null;
    if ($schema === null) {
        $schema = require __DIR__ . '/inc/config-schema.php';
    }
    return $schema;
}

/** Load the German (and any other) translations. */
add_action('init', static function (): void {
    // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- WordPress below 6.8 does not find the bundled German itself.
    load_plugin_textdomain('bauergroup-accessibility-widget', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

/** Defaults map (key => stored string), derived from the schema. */
function bauergroup_accessibility_widget_defaults(): array
{
    $defaults = [];
    foreach (bauergroup_accessibility_widget_schema()['fields'] as $field) {
        $value = $field['default'] ?? '';
        if (is_bool($value)) {
            $value = $value ? '1' : '';
        }
        $defaults[$field['key']] = is_scalar($value) ? (string) $value : '';
    }
    return $defaults;
}

/** Take over the settings of the plugin's versions up to 3.4, once. */
function bauergroup_accessibility_widget_upgrade(): void
{
    if ((int) get_option('bauergroup_accessibility_widget_settings_version', 0) >= BAUERGROUP_ACCESSIBILITY_WIDGET_SETTINGS_VERSION) {
        return;
    }

    // From 3.2 to 3.4 the plugin was called bauer-group-accessibility-widget, up to 3.1
    // accessibility-widget. The newer settings count.
    $stored = get_option('bgaw_options');
    if (is_array($stored) && get_option(BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION) === false) {
        update_option(BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION, $stored);
    }
    $stored = get_option('accessibility_widget_options');
    if (is_array($stored) && get_option(BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION) === false) {
        // Below 1, the settings are from before 3.0 and widget 2.0.
        if ((int) get_option('accessibility_widget_settings_version', 0) < 1) {
            unset($stored['respectReducedMotion'], $stored['cssPath'], $stored['cssIntegrity']);
            // The old default is a VoiceOver command. Custom and empty (= off) shortcuts stay.
            if (($stored['keyboardShortcut'] ?? null) === 'ctrl+alt+a') {
                $stored['keyboardShortcut'] = 'alt+shift+k';
            }
        }
        update_option(BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION, $stored);
    }
    update_option('bauergroup_accessibility_widget_settings_version', BAUERGROUP_ACCESSIBILITY_WIDGET_SETTINGS_VERSION);
}
add_action('plugins_loaded', 'bauergroup_accessibility_widget_upgrade');

/** Silence the plugin's versions up to 3.4, which can be active next to this one. */
function bauergroup_accessibility_widget_replace_old_plugin(): void
{
    // The second name tells them from plugins of others.
    $old = array_filter(
        ['bgaw', 'accessibility_widget'],
        static fn (string $prefix): bool => function_exists("{$prefix}_enqueue") && function_exists("{$prefix}_sanitize")
    );
    if (!$old) {
        return;
    }
    foreach ($old as $prefix) {
        remove_action('wp_enqueue_scripts', "{$prefix}_enqueue");
        remove_action('admin_menu', "{$prefix}_settings_page");
    }
    add_action('admin_notices', static function (): void {
        if (current_user_can('activate_plugins')) {
            $text = __('BAUER GROUP Accessibility Widget has taken over the settings of its version 3.4 or older, which is still active under the old name. You can delete the older version.', 'bauergroup-accessibility-widget');
            echo '<div class="notice notice-warning"><p>' . esc_html($text) . '</p></div>';
        }
    });
}
add_action('plugins_loaded', 'bauergroup_accessibility_widget_replace_old_plugin');

/** Enqueue the inline config + the deferred loader on every front-end page. */
function bauergroup_accessibility_widget_enqueue(): void
{
    $schema = bauergroup_accessibility_widget_schema();
    $opts = wp_parse_args(get_option(BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION, []), bauergroup_accessibility_widget_defaults());
    ['config' => $config, 'loader' => $loader] = ConfigBuilder::build($schema, static fn (array $field) => $opts[$field['key']] ?? null);

    wp_register_script('bauergroup-accessibility-widget-config', '', [], BAUERGROUP_ACCESSIBILITY_WIDGET_VERSION, true);
    wp_enqueue_script('bauergroup-accessibility-widget-config');
    wp_add_inline_script('bauergroup-accessibility-widget-config', 'window.AccessibilityWidgetConfig = ' . ConfigBuilder::toJson($config) . ';', 'before');

    wp_enqueue_script(
        'bauergroup-accessibility-widget-loader',
        esc_url($loader),
        [],
        null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- the CDN URL carries the major version.
        ['strategy' => 'defer', 'in_footer' => true]
    );
}
add_action('wp_enqueue_scripts', 'bauergroup_accessibility_widget_enqueue');

/** Register the single array option with a schema-driven sanitizer. */
function bauergroup_accessibility_widget_register_settings(): void
{
    register_setting(BAUERGROUP_ACCESSIBILITY_WIDGET_SLUG, BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION, [
        'type' => 'array',
        'sanitize_callback' => 'bauergroup_accessibility_widget_sanitize',
        'default' => [],
    ]);
}
add_action('admin_init', 'bauergroup_accessibility_widget_register_settings');

/** Sanitize every submitted field against the schema (whitelists + escaping). */
function bauergroup_accessibility_widget_sanitize($input): array
{
    $input = is_array($input) ? $input : [];
    $out = [];
    foreach (bauergroup_accessibility_widget_schema()['fields'] as $field) {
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
function bauergroup_accessibility_widget_settings_page(): void
{
    add_options_page(
        'Accessibility Widget',
        'Accessibility Widget',
        'manage_options',
        BAUERGROUP_ACCESSIBILITY_WIDGET_SLUG,
        'bauergroup_accessibility_widget_render_settings'
    );
}
add_action('admin_menu', 'bauergroup_accessibility_widget_settings_page');

/** Render one table row for a field, switching on its type. */
function bauergroup_accessibility_widget_render_field(array $field, array $opts): void
{
    $key = $field['key'];
    $id = 'aw_' . $key;
    $name = BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION . '[' . $key . ']';
    $value = (string) ($opts[$key] ?? ($field['default'] ?? ''));

    echo '<tr><th scope="row"><label for="' . esc_attr($id) . '">' . esc_html($field['label']) . '</label></th><td>';
    switch ($field['type']) {
        case 'enum':
        case 'feature_state':
            echo '<select id="' . esc_attr($id) . '" name="' . esc_attr($name) . '">';
            foreach ($field['options'] as $opt) {
                echo '<option value="' . esc_attr($opt['value']) . '" ' . selected($value, $opt['value'], false) . '>' . esc_html($opt['label']) . '</option>';
            }
            echo '</select>';
            break;
        case 'bool':
            echo '<input type="checkbox" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="1" ' . checked($value, '1', false) . ' />';
            break;
        case 'int':
            // An empty min sets no limit.
            echo '<input type="number" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" min="' . esc_attr((string) ($field['min'] ?? '')) . '" />';
            break;
        case 'url':
            // Not type="url": browsers reject a path such as /accessibility there.
            echo '<input type="text" inputmode="url" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" class="large-text" />';
            break;
        default: // color, string
            echo '<input type="text" id="' . esc_attr($id) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" class="regular-text" />';
    }
    if (!empty($field['help'])) {
        echo '<p class="description">' . esc_html($field['help']) . '</p>';
    }
    echo '</td></tr>';
}

/** Render the grouped settings form. */
function bauergroup_accessibility_widget_render_settings(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $schema = bauergroup_accessibility_widget_schema();
    $opts = wp_parse_args(get_option(BAUERGROUP_ACCESSIBILITY_WIDGET_OPTION, []), bauergroup_accessibility_widget_defaults());
    ?>
    <div class="wrap">
      <h1>Accessibility Widget</h1>
      <p>
        <?php esc_html_e('Configure the lazy-loading widget. It loads from the CDN and stays current automatically.', 'bauergroup-accessibility-widget'); ?>
        <a href="https://github.com/bauer-group/SaaS-AccessibilityWidget" target="_blank" rel="noopener"><?php esc_html_e('Documentation', 'bauergroup-accessibility-widget'); ?></a>
      </p>
      <form method="post" action="options.php">
        <?php settings_fields(BAUERGROUP_ACCESSIBILITY_WIDGET_SLUG); ?>
        <?php foreach ($schema['groups'] as $group): ?>
          <h2><?php echo esc_html($group['label']); ?></h2>
          <table class="form-table" role="presentation">
            <?php
            foreach ($schema['fields'] as $field) {
                if ($field['group'] === $group['id']) {
                    bauergroup_accessibility_widget_render_field($field, $opts);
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

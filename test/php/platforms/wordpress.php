<?php

/** Runs the WordPress plugin's enqueue callback against stubs of the WordPress API. */

declare(strict_types=1);

const ABSPATH = '/';
$GLOBALS['wp'] = ['html' => ''];

function add_action(string $hook, callable|string $callback): void
{
    $GLOBALS['actions'][$hook][] = $callback;
}
function remove_action(string $hook, string $callback): void
{
    $GLOBALS['actions'][$hook] = array_diff($GLOBALS['actions'][$hook], [$callback]);
}
function get_option(string $name, mixed $default = false): mixed
{
    return $GLOBALS['wp'][$name] ?? $default;
}
function update_option(string $name, mixed $value): void
{
    $GLOBALS['wp'][$name] = $value;
}
function __(string $text, string $domain): string
{
    return $text;
}
function delete_option(string $name): void
{
    unset($GLOBALS['wp'][$name]);
}
function is_multisite(): bool
{
    return isset($GLOBALS['sites']);
}
function get_sites(array $args): array
{
    // Without a number WordPress returns only 100 sites.
    return ($args['number'] ?? 100) === 0 && $args['fields'] === 'ids' ? array_keys($GLOBALS['sites']) : [];
}
function switch_to_blog(int $id): void
{
    $GLOBALS['wp'] = &$GLOBALS['sites'][$id];
}
function restore_current_blog(): void
{
    unset($GLOBALS['wp']);
    $GLOBALS['wp'] = [];
}
function wp_parse_args(array $args, array $defaults): array
{
    return array_merge($defaults, $args);
}
function esc_url(string $url): string
{
    return htmlspecialchars($url, ENT_QUOTES);
}
function wp_parse_url(string $url, int $component): mixed
{
    return parse_url($url, $component);
}
function esc_url_raw(string $url): string
{
    return $url;
}
function sanitize_text_field(string $value): string
{
    return trim(strip_tags($value));
}
function sanitize_hex_color(string $value): ?string
{
    return preg_match('/^#([0-9a-f]{3}){1,2}$/i', $value) ? $value : null;
}
function wp_json_encode(mixed $value, int $flags): string
{
    return json_encode($value, $flags);
}
function wp_register_script(string $handle): void {}
function wp_enqueue_script(string $handle, string $src = ''): void
{
    $GLOBALS['wp']['html'] .= $src === '' ? '' : '<script src="' . $src . '" defer></script>';
}
function wp_add_inline_script(string $handle, string $code): void
{
    $GLOBALS['wp']['html'] .= '<script>' . $code . '</script>';
}

require $root . '/packages/cms/wordpress/bauergroup-accessibility-widget/bauergroup-accessibility-widget.php';

$render = static function (array $stored): string {
    // The settings page stores every value as a string.
    $GLOBALS['wp'] = [
        'bauergroup_accessibility_widget_options' => array_map(static fn ($v) => is_bool($v) ? ($v ? '1' : '') : (string) $v, $stored),
        'html' => '',
    ];
    bauergroup_accessibility_widget_enqueue();

    return $GLOBALS['wp']['html'];
};

$migrate = static function (string $shortcut): string {
    $old = ['keyboardShortcut' => $shortcut, 'cssPath' => '/a.css', 'position' => 'top-left'];

    // From 2.x: renames the option, removes options that are gone, replaces the old default shortcut.
    $GLOBALS['wp'] = ['accessibility_widget_options' => $old, 'html' => ''];
    bauergroup_accessibility_widget_upgrade();
    $migrated = $GLOBALS['wp']['bauergroup_accessibility_widget_options'];
    if (isset($migrated['cssPath']) || $migrated['position'] !== 'top-left') {
        throw new LogicException('Wrong settings after an update from 2.x: ' . json_encode($migrated));
    }

    // Only once: an admin may choose the old shortcut again.
    $GLOBALS['wp']['bauergroup_accessibility_widget_options']['keyboardShortcut'] = 'ctrl+alt+a';
    bauergroup_accessibility_widget_upgrade();
    if ($GLOBALS['wp']['bauergroup_accessibility_widget_options']['keyboardShortcut'] !== 'ctrl+alt+a') {
        throw new LogicException('The update must not run twice.');
    }

    // From 3.x, whose own update has run: every shortcut is the admin's choice.
    $GLOBALS['wp'] = ['accessibility_widget_options' => ['keyboardShortcut' => $shortcut], 'accessibility_widget_settings_version' => 1, 'html' => ''];
    bauergroup_accessibility_widget_upgrade();
    if ($GLOBALS['wp']['bauergroup_accessibility_widget_options'] !== ['keyboardShortcut' => $shortcut]) {
        throw new LogicException('Wrong settings after an update from 3.x.');
    }

    // From 3.2 to 3.4: the newer of the two old options counts, unchanged.
    $GLOBALS['wp'] = ['accessibility_widget_options' => $old, 'bgaw_options' => ['keyboardShortcut' => $shortcut, 'position' => 'bottom-left'], 'bgaw_settings_version' => 1, 'html' => ''];
    bauergroup_accessibility_widget_upgrade();
    if ($GLOBALS['wp']['bauergroup_accessibility_widget_options'] !== ['keyboardShortcut' => $shortcut, 'position' => 'bottom-left']) {
        throw new LogicException('Wrong settings after an update from 3.2 to 3.4.');
    }

    // Settings of the new plugin win over those of the old one.
    $GLOBALS['wp'] = ['accessibility_widget_options' => $old, 'bgaw_options' => $old, 'bauergroup_accessibility_widget_options' => ['position' => 'top-right'], 'html' => ''];
    bauergroup_accessibility_widget_upgrade();
    if ($GLOBALS['wp']['bauergroup_accessibility_widget_options'] !== ['position' => 'top-right']) {
        throw new LogicException('The update must not overwrite settings of the new plugin.');
    }

    return $migrated['keyboardShortcut'];
};

return ['render' => $render, 'migrate' => $migrate];

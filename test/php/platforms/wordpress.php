<?php

/** Runs the WordPress plugin's enqueue callback against stubs of the WordPress API. */

declare(strict_types=1);

const ABSPATH = '/';
$GLOBALS['wp'] = ['option' => [], 'html' => ''];

function add_action(string $hook, callable|string $callback): void {}
function get_option(string $name, mixed $default = false): mixed
{
    return $name === 'accessibility_widget_options' ? $GLOBALS['wp']['option'] : $GLOBALS['wp'][$name] ?? $default;
}
function update_option(string $name, mixed $value): void
{
    $GLOBALS['wp'][$name === 'accessibility_widget_options' ? 'option' : $name] = $value;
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

require $root . '/packages/cms/wordpress/accessibility-widget/accessibility-widget.php';

$render = static function (array $stored): string {
    // The settings page stores every value as a string.
    $GLOBALS['wp'] = [
        'option' => array_map(static fn ($v) => is_bool($v) ? ($v ? '1' : '') : (string) $v, $stored),
        'html' => '',
    ];
    accessibility_widget_enqueue();

    return $GLOBALS['wp']['html'];
};

$migrate = static function (string $shortcut): string {
    $GLOBALS['wp'] = ['option' => ['keyboardShortcut' => $shortcut, 'cssPath' => '/a.css'], 'html' => ''];
    accessibility_widget_upgrade();
    $migrated = $GLOBALS['wp']['option'];
    if (isset($migrated['cssPath'])) {
        throw new LogicException('The update must remove options that are gone.');
    }

    // Only once: an admin may choose the old shortcut again.
    $GLOBALS['wp']['option']['keyboardShortcut'] = 'ctrl+alt+a';
    accessibility_widget_upgrade();
    if ($GLOBALS['wp']['option']['keyboardShortcut'] !== 'ctrl+alt+a') {
        throw new LogicException('The update must not run twice.');
    }

    return $migrated['keyboardShortcut'];
};

return ['render' => $render, 'migrate' => $migrate];

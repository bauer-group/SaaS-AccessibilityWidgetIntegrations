<?php

/**
 * Smoke test of the PHP plugins: runs each plugin's real injector against stubs
 * of its platform and checks the HTML that a visitor would get.
 *
 *   php test/php/run.php              # all platforms, one process each
 *   php test/php/run.php wordpress    # a single platform
 *
 * One process per platform, because the plugins declare the same class names.
 */

declare(strict_types=1);

const PLATFORMS = ['wordpress', 'drupal', 'typo3', 'shopware', 'shopware-app', 'magento'];

$platform = $argv[1] ?? null;
if ($platform === null) {
    $failed = false;
    foreach (PLATFORMS as $name) {
        passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' ' . $name, $code);
        $failed = $failed || $code !== 0;
    }
    exit($failed ? 1 : 0);
}
if (!in_array($platform, PLATFORMS, true)) {
    fwrite(STDERR, "Unknown platform: $platform\n");
    exit(2);
}

// A notice or deprecation in a plugin is a defect, too.
set_error_handler(static function (int $level, string $message, string $file, int $line): never {
    throw new ErrorException($message, 0, $level, $file, $line);
});

$root = dirname(__DIR__, 2);
/**
 * @var callable(array<string, mixed>): string $render Renders a page with these stored settings.
 * @var (callable(string): string)|null $migrate Updates a store that has this shortcut and returns the new one.
 */
['render' => $render, 'migrate' => $migrate] = $tools = require __DIR__ . "/platforms/$platform.php";

$checks = 0;
$failures = [];
$same = static function (string $what, mixed $expected, mixed $actual) use (&$checks, &$failures): void {
    $checks++;
    if ($expected !== $actual) {
        $failures[] = $what . ': expected ' . json_encode($expected) . ', got ' . json_encode($actual);
    }
};

/** Renders the page part and returns the runtime config, the loader URL and the HTML. */
$run = static function (array $stored) use ($render): array {
    $html = $render($stored);
    if (!preg_match('~window\.AccessibilityWidgetConfig = (.*?);\s*</script>~s', $html, $config)) {
        throw new RuntimeException("No config in: $html");
    }
    if (!preg_match('~<script src="([^"]*)" defer~', $html, $loader)) {
        throw new RuntimeException("No loader in: $html");
    }

    return [json_decode($config[1], true, 512, JSON_THROW_ON_ERROR), html_entity_decode($loader[1]), $html];
};

$cdn = 'https://widgets.professional-hosting.com/accessibility-widget/v2';

[$config, $loader] = $run([]);
$same('default loader', "$cdn/accessibility-widget-loader.min.js", $loader);
$same('CDN: the loader finds the core itself', false, isset($config['corePath']));
$same('default fallback language', 'en', $config['fallbackLocale']);
$same('default shortcut', 'alt+shift+k', $config['keyboardShortcut']);
$same('default position', 'bottom-right', $config['position']);
$same('default offset', ['x' => 20, 'y' => 20], $config['offset']);
$same('no optional text', false, isset($config['buttonLabel']) || isset($config['disclaimer']));
$same('no feature lists', false, isset($config['initialFeatures']) || isset($config['disabledFeatures']));

[$config] = $run([
    'position' => 'top-left',
    'offsetX' => 0,
    'offsetY' => -5,
    'draggableFab' => true,
    'hideOnPrint' => false,
    'keyboardShortcut' => '',
    'buttonLabel' => 'Größe & Kontrast',
]);
$same('position', 'top-left', $config['position']);
$same('offset keeps 0 and lifts negative values', ['x' => 0, 'y' => 0], $config['offset']);
$same('bool on', true, $config['draggableFab']);
$same('bool off', false, $config['hideOnPrint']);
$same('empty shortcut turns it off', false, $config['keyboardShortcut']);
$same('text', 'Größe & Kontrast', $config['buttonLabel']);

// TYPO3 stores two comma-separated lists, which cannot express "start off".
[$config] = $run($platform === 'typo3'
    ? ['initiallyEnabled' => 'contrast, tts', 'disabledFeatures' => 'bigCursor']
    : ['feature_contrast' => 'on', 'feature_tts' => 'off', 'feature_bigCursor' => 'disabled']);
$same('initial features', ['contrast' => true, 'tts' => $platform === 'typo3'], $config['initialFeatures']);
$same('disabled features', ['bigCursor'], $config['disabledFeatures']);

[, , $html] = $run(['disclaimer' => '</script><script>alert(1)</script>']);
$same('stored text cannot end the script element', false, str_contains($html, '<script>alert(1)'));

[$config, $loader] = $run(['assetBase' => 'https://cdn.example/aw/']);
$same('own origin: loader', 'https://cdn.example/aw/accessibility-widget-loader.min.js', $loader);
$same('own origin: core', 'https://cdn.example/aw/accessibility-widget-core.min.js', $config['corePath']);

[$config] = $run(['corePath' => '/aw/core.js', 'coreIntegrity' => 'sha384-abc']);
$same('own core', '/aw/core.js', $config['corePath']);
$same('core integrity', 'sha384-abc', $config['coreIntegrity']);

// Settings stored for widget 1.x must not reach widget 2.x, least of all the old hash:
// it would override the loader's own one and block the core.
[$config] = $run([
    'assetBase' => "$cdn/",
    'coreIntegrity' => 'sha384-old',
    'cssPath' => '/aw/widget.css',
    'cssIntegrity' => 'sha384-old',
    'respectReducedMotion' => true,
]);
foreach (['corePath', 'coreIntegrity', 'cssPath', 'cssIntegrity', 'respectReducedMotion'] as $key) {
    $same("CDN: no $key", false, isset($config[$key]));
}

// The widget drops every other link target, so the plugins must not pass one on.
foreach (['statementUrl', 'feedbackUrl', 'easyLanguageUrl', 'signLanguageUrl'] as $key) {
    foreach (['/accessibility', 'statement.html', '?page=1', '#top', 'https://example.com/a', 'mailto:a@example.com'] as $url) {
        [$config] = $run([$key => $url]);
        $same("$key target $url is kept", $url, $config[$key] ?? null);
    }
    // Twig has no such check; the widget drops them.
    if ($platform === 'shopware-app') {
        continue;
    }
    foreach (['tel:+49123', '//example.com', '\\\\example.com', '/\\example.com', 'javascript:alert(1)', "java\tscript:alert(1)", 'data:text/html,x', 'https://'] as $url) {
        [$config] = $run([$key => $url]);
        $same("$key target $url is dropped", false, isset($config[$key]));
    }
}

if ($platform === 'wordpress') {
    // Until the slug on WordPress.org is ours; see the note in the plugin header.
    $plugin = file_get_contents("$root/packages/cms/wordpress/bauergroup-accessibility-widget/bauergroup-accessibility-widget.php");
    preg_match('~^ \* Update URI:\s+https://([^/\s]+)~m', $plugin, $match);
    $same('updates never come from WordPress.org', 'github.com', $match[1] ?? null);

    // Texts in the main file are written by hand, their catalogs are not.
    $dir = "$root/packages/cms/wordpress/bauergroup-accessibility-widget";
    preg_match('~^ \* Description:\s+(.+)$~m', $plugin, $description);
    preg_match_all("~\b(?:__|esc_html_e)\('((?:[^'\\\\]|\\\\.)*)', 'bauergroup-accessibility-widget'\)~", $plugin . file_get_contents("$dir/inc/config-schema.php"), $used);
    preg_match_all('~^msgid "(.+)"$~m', file_get_contents("$dir/languages/bauergroup-accessibility-widget.pot"), $known);
    $used = array_unique([$description[1], ...array_map('stripslashes', $used[1])]);
    $known = array_map('stripslashes', $known[1]);
    $same('every text is in the catalogs', [], array_values(array_diff($used, $known)));
    $same('the catalogs have no other text', [], array_values(array_diff($known, $used)));

    // Deleting the plugin removes its settings on every site, but nothing of the old plugin.
    define('WP_UNINSTALL_PLUGIN', 'bauergroup-accessibility-widget/bauergroup-accessibility-widget.php');
    $options = ['bauergroup_accessibility_widget_options' => ['position' => 'top-left'], 'bauergroup_accessibility_widget_settings_version' => 1, 'accessibility_widget_options' => [], 'bgaw_options' => []];
    $GLOBALS['wp'] = $options;
    require "$dir/uninstall.php";
    $same('uninstall: single site', ['accessibility_widget_options' => [], 'bgaw_options' => []], $GLOBALS['wp']);
    $GLOBALS['sites'] = [1 => $options, 2 => $options];
    require "$dir/uninstall.php";
    $same('uninstall: every site of a network', array_fill(1, 2, ['accessibility_widget_options' => [], 'bgaw_options' => []]), $GLOBALS['sites']);

    // Plugin versions up to 3.4 can be active next to this one and must not load the widget, too.
    foreach (['accessibility_widget', 'bgaw'] as $prefix) {
        foreach (['enqueue', 'sanitize', 'settings_page'] as $name) {
            eval("function {$prefix}_$name() {}");
        }
        add_action('wp_enqueue_scripts', "{$prefix}_enqueue");
        add_action('admin_menu', "{$prefix}_settings_page");
    }
    bauergroup_accessibility_widget_replace_old_plugin();
    $same('only the new plugin loads the widget', ['bauergroup_accessibility_widget_enqueue'], $GLOBALS['actions']['wp_enqueue_scripts']);
    $same('only the new plugin has a settings page', ['bauergroup_accessibility_widget_settings_page'], $GLOBALS['actions']['admin_menu']);
}
if ($platform === 'typo3') {
    $nonce = static fn () => new \TYPO3\CMS\Core\Security\ContentSecurityPolicy\ConsumableNonce();
    $html = $render([], $nonce());
    $same('CSP: both scripts carry the nonce', 2, substr_count($html, ' nonce="test-nonce"'));

    // TYPO3 14.2+ hands over a collection for the hashes, TYPO3 13 a policy bag without one.
    $hashes = new \TYPO3\CMS\Core\Security\ContentSecurityPolicy\DirectiveHashCollection();
    $html = $render(['buttonLabel' => 'Größe </script>'], $nonce(), (object) ['directiveHashCollection' => $hashes]);
    preg_match('~<script[^>]*>(.+?)</script>~s', $html, $match);
    $same('CSP: hash of exactly the inline script', [$match[1] ?? null], $hashes->inline);
    $html = $render([], $nonce(), new \stdClass());
    $same('CSP without hashes: both scripts carry the nonce', 2, substr_count($html, ' nonce="test-nonce"'));
    $same('no CSP: no nonce', false, str_contains($render([]), 'nonce'));
}
if ($platform === 'magento') {
    $html = $render(['assetBase' => '/media/aw']);
    $same('CSP: both scripts carry the nonce', 2, substr_count($html, ' nonce="test-nonce"'));

    // The module was called BauerGroup_AccessibilityWidget up to 3.4.
    $resource = 'BAUERGROUP_AccessibilityWidget::config';
    $same('permission of the admin roles is moved', [
        'authorization_rule',
        ['resource_id' => $resource],
        ['resource_id = ?' => 'BauerGroup_AccessibilityWidget::config'],
    ], $tools['moveAcl']());
    foreach (['acl.xml', 'adminhtml/system.xml'] as $file) {
        $xml = file_get_contents("$root/packages/shop/magento/BAUERGROUP_AccessibilityWidget/etc/$file");
        $same("$file uses that permission", true, str_contains($xml, $resource));
    }
    $oldPatch = 'BauerGroup\\AccessibilityWidget\\Setup\\Patch\\Data\\MigrateDefaultShortcut';
    $same('finished migration does not run again under its new name', 'ctrl+alt+a', $migrate('ctrl+alt+a', [$oldPatch]));
    // With a setup_version, setup:upgrade stops: the database treats both names as the same.
    $module = simplexml_load_file("$root/packages/shop/magento/BAUERGROUP_AccessibilityWidget/etc/module.xml")->module;
    $same('module has no setup_version', ['BAUERGROUP_AccessibilityWidget', false], [(string) $module['name'], isset($module['setup_version'])]);

    // The Marketplace rejects a module with any of these, even with a constant path.
    $forbidden = [T_FINAL, T_INCLUDE, T_INCLUDE_ONCE, T_REQUIRE, T_REQUIRE_ONCE];
    $module = "$root/packages/shop/magento/BAUERGROUP_AccessibilityWidget";
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($module, FilesystemIterator::SKIP_DOTS)) as $file) {
        if (in_array($file->getExtension(), ['php', 'phtml'], true)) {
            $tokens = array_column(array_filter(token_get_all(file_get_contents((string) $file)), 'is_array'), 0);
            $same($file->getFilename() . ' has no final, include or require', [], array_values(array_intersect($tokens, $forbidden)));
        }
    }
}
if ($platform === 'shopware') {
    $data = $tools['pageData'](true)['bauergroupAccessibilityWidget'];
    $same('template: place of the button', ['bottom-right', ['x' => 20, 'y' => 20]], [$data['position'], $data['offset']]);
    $same('switched off, and our app can tell', ['bauergroupAccessibilityWidget' => null], $tools['pageData'](false));
    $same('switch not stored yet: on', true, isset($tools['pageData'](null)['bauergroupAccessibilityWidget']));

    $marker = 'BAUERGROUPAccessibilityWidget.oldSettingsTakenOver';
    $same('uninstall, keep data', [$marker], $tools['uninstall'](true));
    $same('uninstall, delete data', [], $tools['uninstall'](false));

    $color = 'BAUERGROUPAccessibilityWidget.config.primaryColor';
    $same('cache: one sales channel', ['system.config-abc'], $tools['changeSetting']($color, 'abc'));
    $same('cache: all sales channels', ['system.config-'], $tools['changeSetting']($color, null));
    $same('cache: setting of another plugin', [], $tools['changeSetting']('Other.config.primaryColor', null));
}
if ($platform === 'shopware-app') {
    $silent = static fn (array $stored, array $variables = []): bool => !str_contains($render($stored, $variables), '<script');
    $same('keeps the content of the shop', true, str_contains($render(['active' => false]), '<!-- shop -->'));
    $same('switched off', true, $silent(['active' => false]));
    $same('switched on', false, $silent(['active' => true]));
    $same('silent next to the plugin', true, $silent([], ['bauergroupAccessibilityWidget' => []]));
    $same('silent next to the switched-off plugin', true, $silent([], ['bauergroupAccessibilityWidget' => null]));
}
if ($platform === 'drupal') {
    foreach ([false, true] as $isAdminRoute) {
        \Drupal::$isAdminRoute = $isAdminRoute;
        $attachments = ['#cache' => ['tags' => ['other']]];
        bauergroup_accessibility_widget_page_attachments($attachments);
        $page = $isAdminRoute ? 'admin page' : 'public page';
        $same("$page: loads the widget", !$isAdminRoute, isset($attachments['#attached']));
        $same("$page: cache tags", ['other', 'config:bauergroup_accessibility_widget.settings'], $attachments['#cache']['tags']);
        $same("$page: cache contexts", ['route'], $attachments['#cache']['contexts']);
    }

    // Drupal looks the German texts up by the English literal, so none may be missing or left over.
    $dir = "$root/packages/cms/drupal/bauergroup_accessibility_widget";
    $literals = [];
    foreach (['src/WidgetSettings.php', 'src/Form/SettingsForm.php', 'src/Hook/BauergroupAccessibilityWidgetHooks.php'] as $file) {
        preg_match_all('~(?:TranslatableMarkup|->t)\((?|\'([^\']+)\'|"([^"]+)"), \[.*?\], \[\'context\' => \'bauergroup_accessibility_widget\'\]~', file_get_contents("$dir/$file"), $matches);
        $literals = [...$literals, ...$matches[1]];
    }
    preg_match_all("~^  description: '(.+)'$~m", file_get_contents("$dir/bauergroup_accessibility_widget.links.menu.yml"), $matches);
    $german = require "$dir/translations/de.php";
    $texts = array_unique([...$literals, ...$matches[1]]);
    $same('texts without German', [], array_values(array_diff($texts, array_keys($german['bauergroup_accessibility_widget']))));
    $same('German without a text', [], array_values(array_diff(array_keys($german['bauergroup_accessibility_widget']), $texts)));

    // The same for the texts that Drupal looks up without a context.
    preg_match("~^description: '(.+)'$~m", file_get_contents("$dir/bauergroup_accessibility_widget.info.yml"), $match);
    preg_match_all("~type: (?:label|text)\n +label: '(.+)'~", file_get_contents("$dir/config/schema/bauergroup_accessibility_widget.schema.yml"), $matches);
    $same('German texts without context', [$match[1], ...$matches[1]], array_keys($german['']));
}

// The update changes the old default shortcut, but no choice of the admin.
foreach ($migrate ? ['ctrl+alt+a' => 'alt+shift+k', 'alt+w' => 'alt+w', '' => ''] : [] as $before => $after) {
    $same("update: shortcut '$before'", $after, $migrate($before));
}

if ($platform === 'drupal') {
    // In 3.3 and 3.4 the module was called bg_accessibility_widget. Its settings win over even older ones.
    eval('function bg_accessibility_widget_fields() {}');
    \Drupal::$stored = [];
    \Drupal::$oldBg = ['keyboardShortcut' => 'ctrl+alt+a', 'position' => 'top-left'];
    bauergroup_accessibility_widget_install(true);
    $same('update from 3.4: nothing during a config import', [], \Drupal::$stored);
    bauergroup_accessibility_widget_install(false);
    ksort(\Drupal::$stored);
    $same('update from 3.4: settings', ['keyboardShortcut' => 'ctrl+alt+a', 'langcode' => 'de', 'position' => 'top-left'], \Drupal::$stored);
}

foreach ($failures as $failure) {
    fwrite(STDERR, "  ✕ $platform: $failure\n");
}
printf("%s %s: %d checks, %d failed\n", $failures ? '✕' : '✓', $platform, $checks, count($failures));
exit($failures ? 1 : 0);

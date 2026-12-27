<?php

/** Renders the template of the Shopware app with Twig; Shopware adds only `sw_extends` and `config`. */

declare(strict_types=1);

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (!is_file($autoload)) {
    fwrite(STDERR, "Twig is missing, run: composer install --working-dir=test/php\n");
    exit(2);
}
require $autoload;

$base = '@Storefront/storefront/layout/meta.html.twig';
$template = file_get_contents(
    dirname(__DIR__, 3) . '/packages/shop/shopware-app/BAUERGROUPAccessibilityWidgetApp/Resources/views/storefront/layout/meta.html.twig'
);
$render = static function (array $stored, array $variables = []) use ($base, $template): string {
    // Shopware allows no underscore in a setting name.
    $settings = [];
    foreach ($stored as $key => $value) {
        $settings[preg_replace_callback('/_(.)/', static fn (array $match): string => strtoupper($match[1]), $key)] = $value;
    }

    $twig = new Twig\Environment(new Twig\Loader\ArrayLoader([
        $base => '{% block layout_head_javascript_tracking %}<!-- shop -->{% endblock %}',
        'app' => str_replace('{% sw_extends', '{% extends', $template),
    ]));
    $twig->addFunction(new Twig\TwigFunction('config', static function (string $path) use ($settings): ?array {
        if ($path !== 'BAUERGROUPAccessibilityWidgetApp.config') {
            throw new RuntimeException("Unexpected setting: $path");
        }

        return $settings ?: null;
    }));

    return $twig->render('app', $variables);
};

return ['render' => $render, 'migrate' => null];

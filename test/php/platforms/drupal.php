<?php

/** Runs the Drupal module's page-attachments hook against stubs of the Drupal API. */

declare(strict_types=1);

namespace Drupal\Core\Render {
    final class Markup
    {
        public static function create(string $markup): string
        {
            return $markup;
        }
    }
}

namespace {
    final class Drupal
    {
        public static array $stored = [];

        public static function config(string $name): object
        {
            return new class (self::$stored) {
                public function __construct(private readonly array $stored) {}

                public function get(string $key): mixed
                {
                    return $this->stored[$key] ?? null;
                }
            };
        }
    }

    $dir = $root . '/packages/cms/drupal/accessibility_widget';
    if (is_file($dir . '/src/ConfigBuilder.php')) {
        require $dir . '/src/ConfigBuilder.php';
    }
    require $dir . '/accessibility_widget.module';

    return static function (array $stored): string {
        \Drupal::$stored = $stored;
        $attachments = [];
        accessibility_widget_page_attachments($attachments);
        $html = '';
        foreach ($attachments['#attached']['html_head'] ?? [] as [$element]) {
            $src = $element['#attributes']['src'] ?? null;
            $html .= $src === null
                ? '<script>' . $element['#value'] . '</script>'
                : '<script src="' . htmlspecialchars($src, ENT_QUOTES) . '" defer></script>';
        }

        return $html;
    };
}

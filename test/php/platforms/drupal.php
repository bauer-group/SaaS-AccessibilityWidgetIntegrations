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

namespace Drupal\Core\Cache {
    final class CacheableMetadata
    {
        private array $cache = ['tags' => [], 'contexts' => []];

        public static function createFromRenderArray(array $build): self
        {
            $self = new self();
            $self->cache = array_merge($self->cache, $build['#cache'] ?? []);

            return $self;
        }

        public function addCacheableDependency(object $dependency): self
        {
            array_push($this->cache['tags'], ...$dependency->getCacheTags());

            return $this;
        }

        public function addCacheContexts(array $contexts): self
        {
            array_push($this->cache['contexts'], ...$contexts);

            return $this;
        }

        public function applyTo(array &$build): void
        {
            $build['#cache'] = $this->cache;
        }
    }
}

namespace {
    final class Drupal
    {
        public static array $stored = [];
        public static bool $isAdminRoute = false;

        public static function service(string $id): object
        {
            return new class ($id) {
                public function __construct(string $id)
                {
                    assert($id === 'router.admin_context');
                }

                public function isAdminRoute(): bool
                {
                    return \Drupal::$isAdminRoute;
                }
            };
        }

        public static function config(string $name): object
        {
            return new class ($name, self::$stored) {
                public function __construct(private readonly string $name, private readonly array $stored) {}

                public function getCacheTags(): array
                {
                    return ['config:' . $this->name];
                }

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

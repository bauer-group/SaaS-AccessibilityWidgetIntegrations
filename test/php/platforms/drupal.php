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

        public static function configFactory(): object
        {
            return new class () {
                public function getEditable(string $name): object
                {
                    return new class () {
                        public function get(string $key): mixed
                        {
                            return \Drupal::$stored[$key] ?? null;
                        }

                        public function set(string $key, mixed $value): void
                        {
                            \Drupal::$stored[$key] = $value;
                        }

                        public function clear(string $key): void
                        {
                            unset(\Drupal::$stored[$key]);
                        }

                        public function save(bool $hasTrustedData): void {}
                    };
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

    function t(string $text): string
    {
        return $text;
    }

    $dir = $root . '/packages/cms/drupal/accessibility_widget';
    require $dir . '/src/ConfigBuilder.php';
    require $dir . '/accessibility_widget.module';
    require $dir . '/accessibility_widget.install';

    $render = static function (array $stored): string {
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

    $migrate = static function (string $shortcut): string {
        \Drupal::$stored = ['keyboardShortcut' => $shortcut, 'cssPath' => '/a.css', 'feature_textAlign' => 'on'];
        accessibility_widget_update_10301();

        // Afterwards the store holds exactly the keys of a new installation.
        $keys = array_column(accessibility_widget_fields()['fields'], 'key');
        if ($unknown = array_diff(array_keys(\Drupal::$stored), $keys)) {
            throw new LogicException('Not in the config schema: ' . implode(', ', $unknown));
        }
        if (\Drupal::$stored['feature_textAlign'] !== 'on') {
            throw new LogicException('The update must keep stored values.');
        }

        return \Drupal::$stored['keyboardShortcut'];
    };

    return ['render' => $render, 'migrate' => $migrate];
}

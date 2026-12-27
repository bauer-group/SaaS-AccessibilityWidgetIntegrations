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

namespace Drupal\Core\StringTranslation {
    final class TranslatableMarkup
    {
        public function __construct(string $string, array $arguments = [], array $options = []) {}
    }

    trait StringTranslationTrait {}
}

namespace Drupal\Core\Config {
    interface ConfigFactoryInterface {}
}

namespace Drupal\Core\Routing {
    final class AdminContext
    {
        public function isAdminRoute(): bool
        {
            return \Drupal::$isAdminRoute;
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
    use Drupal\Core\Config\ConfigFactoryInterface;
    use Drupal\Core\Routing\AdminContext;

    final class Drupal
    {
        public static array $stored = [];
        /** Settings and schema version of the module up to 3.2. */
        public static array $old = [];
        /** Settings of the module in 3.3 and 3.4. */
        public static array $oldBg = [];
        public static int $oldSchema = 10301;
        public static bool $isAdminRoute = false;

        public static function service(string $id): object
        {
            if ($id === 'router.admin_context') {
                return new AdminContext();
            }

            return new class () {
                public function getInstalledVersion(string $module): int
                {
                    return \Drupal::$oldSchema;
                }
            };
        }

        /** Stands for the language manager and the default language. */
        public static function languageManager(): object
        {
            return new class () {
                public function getDefaultLanguage(): self
                {
                    return $this;
                }

                public function getId(): string
                {
                    return 'de';
                }
            };
        }

        public static function configFactory(): object
        {
            return new class () implements ConfigFactoryInterface {
                public function get(string $name): object
                {
                    return \Drupal::config($name);
                }

                public function getEditable(string $name): object
                {
                    return new class ($name) {
                        public function __construct(private readonly string $name) {}

                        public function get(string $key): mixed
                        {
                            return (match ($this->name) {
                                'bg_accessibility_widget.settings' => \Drupal::$oldBg,
                                'accessibility_widget.settings' => \Drupal::$old,
                                default => \Drupal::$stored,
                            })[$key] ?? null;
                        }

                        public function set(string $key, mixed $value): void
                        {
                            \Drupal::$stored[$key] = $value;
                        }

                        public function save(): void {}
                    };
                }
            };
        }

        public static function config(string $name): object
        {
            // The old settings only through getEditable(): these would include overrides of settings.php.
            $override = ['keyboardShortcut' => 'override', 'feature_textAlign' => 'override'];

            return new class ($name, $name === 'accessibility_widget.settings' ? $override : self::$stored) {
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

    $dir = $root . '/packages/cms/drupal/bauergroup_accessibility_widget';
    require $dir . '/src/ConfigBuilder.php';
    require $dir . '/src/WidgetSettings.php';
    require $dir . '/src/Hook/BauergroupAccessibilityWidgetHooks.php';
    require $dir . '/bauergroup_accessibility_widget.module';
    require $dir . '/bauergroup_accessibility_widget.install';

    $render = static function (array $stored): string {
        \Drupal::$stored = $stored;
        $attachments = [];
        bauergroup_accessibility_widget_page_attachments($attachments);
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
        \Drupal::$old = ['keyboardShortcut' => $shortcut, 'cssPath' => '/a.css', 'feature_textAlign' => 'on'];
        if (!function_exists('accessibility_widget_fields')) {
            \Drupal::$stored = [];
            bauergroup_accessibility_widget_install(false);
            if (\Drupal::$stored !== []) {
                throw new LogicException('Took over settings of a module that is not ours.');
            }
            eval('function accessibility_widget_fields() {}');
        }
        $results = [];
        foreach ([10301, 8000] as \Drupal::$oldSchema) {
            \Drupal::$stored = [];
            bauergroup_accessibility_widget_install(false);
            ksort(\Drupal::$stored);
            if (array_keys(\Drupal::$stored) !== ['feature_textAlign', 'keyboardShortcut', 'langcode'] || \Drupal::$stored['feature_textAlign'] !== 'on') {
                throw new LogicException('Wrong settings taken over: ' . json_encode(\Drupal::$stored));
            }
            $results[] = \Drupal::$stored['keyboardShortcut'];
        }
        if ($results[0] !== $shortcut) {
            throw new LogicException('A shortcut set since 3.0 must stay.');
        }
        $attachments = [];
        bauergroup_accessibility_widget_page_attachments($attachments);
        if (isset($attachments['#attached'])) {
            throw new LogicException('The widget must not load twice next to the old module.');
        }

        return $results[1];
    };

    return ['render' => $render, 'migrate' => $migrate];
}

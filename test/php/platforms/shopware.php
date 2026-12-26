<?php

/** Runs the Shopware subscriber against stubs of the Shopware and Symfony classes. */

declare(strict_types=1);

namespace Shopware\Core\System\SystemConfig {
    final class SystemConfigService
    {
        public static array $stored = [];
        /** @var array<string, mixed> Value per sales channel, '' for all of them. */
        public static array $shortcuts = [];

        public function get(string $path, ?string $salesChannelId): mixed
        {
            return self::$stored[$path] ?? null;
        }

        public function set(string $path, mixed $value, ?string $salesChannelId): void
        {
            self::$shortcuts[(string) $salesChannelId] = $value;
        }
    }
}

namespace Symfony\Component\EventDispatcher {
    interface EventSubscriberInterface {}
}

namespace Shopware\Storefront\Event {
    final class StorefrontRenderEvent
    {
        public array $parameters = [];

        public function getSalesChannelContext(): self
        {
            return $this;
        }

        public function getSalesChannelId(): string
        {
            return 'channel';
        }

        public function setParameter(string $key, mixed $value): void
        {
            $this->parameters[$key] = $value;
        }
    }
}

namespace Shopware\Core\Framework\Plugin\Context {
    final class UpdateContext
    {
        public function __construct(private readonly string $from) {}

        public function getCurrentPluginVersion(): string
        {
            return $this->from;
        }
    }
}

namespace Shopware\Core\Framework {
    abstract class Plugin
    {
        public function __construct(protected object $container) {}

        public function update(Plugin\Context\UpdateContext $updateContext): void {}
    }
}

namespace Doctrine\DBAL {
    final class Connection
    {
        public function fetchAllAssociative(string $query, array $params): array
        {
            $rows = [];
            foreach (\Shopware\Core\System\SystemConfig\SystemConfigService::$shortcuts as $channel => $value) {
                $rows[] = ['value' => json_encode(['_value' => $value]), 'salesChannelId' => $channel ?: null];
            }

            return $rows;
        }
    }
}

namespace {
    use BauerGroup\AccessibilityWidget\AccessibilityWidget;
    use BauerGroup\AccessibilityWidget\Subscriber\StorefrontConfigSubscriber;
    use Shopware\Core\Framework\Plugin\Context\UpdateContext;
    use Shopware\Core\System\SystemConfig\SystemConfigService;
    use Shopware\Storefront\Event\StorefrontRenderEvent;

    $dir = $root . '/packages/shop/shopware/AccessibilityWidget/src';
    require $dir . '/AccessibilityWidget.php';
    require $dir . '/ConfigBuilder.php';
    require $dir . '/Subscriber/StorefrontConfigSubscriber.php';

    // Shopware refuses to install the plugin if a name breaks this rule of its config.xsd.
    $names = array_map('strval', simplexml_load_file($dir . '/Resources/config/config.xml')->xpath('//input-field/name'));
    if ($invalid = preg_grep('/^[a-zA-Z][a-zA-Z0-9]*$/D', $names, PREG_GREP_INVERT)) {
        throw new LogicException('Setting names that Shopware rejects: ' . implode(', ', $invalid));
    }
    $paths = array_column((require $dir . '/Resources/config/config-schema.php')['fields'], 'path', 'key');
    $settings = array_map(static fn (string $name): string => "AccessibilityWidget.config.$name", $names);
    if (array_diff($paths, $settings) || array_diff($settings, $paths)) {
        throw new LogicException('config.xml and config-schema.php name different settings');
    }

    $render = static function (array $stored) use ($paths): string {
        SystemConfigService::$stored = [];
        foreach ($stored as $key => $value) {
            SystemConfigService::$stored[$paths[$key] ?? "AccessibilityWidget.config.$key"] = $value;
        }
        $event = new StorefrontRenderEvent();
        (new StorefrontConfigSubscriber(new SystemConfigService()))->onRender($event);
        ['config' => $config, 'loader' => $loader] = $event->parameters['accessibilityWidget'];

        // meta.html.twig prints exactly these two elements.
        return '<script>window.AccessibilityWidgetConfig = ' . $config . ';</script>'
            . '<script src="' . htmlspecialchars($loader, ENT_QUOTES) . '" defer></script>';
    };

    $migrate = static function (string $shortcut): string {
        $container = new class () {
            public function get(string $class): object
            {
                return new $class();
            }
        };
        foreach (['3.0.0' => $shortcut, '2.2.0' => null] as $from => $expected) {
            SystemConfigService::$shortcuts = ['' => 'alt+w', 'channel' => $shortcut];
            (new AccessibilityWidget($container))->update(new UpdateContext($from));
            $migrated = SystemConfigService::$shortcuts;
            if ($migrated[''] !== 'alt+w' || ($expected !== null && $migrated['channel'] !== $expected)) {
                throw new LogicException("Wrong shortcuts after an update from $from: " . json_encode($migrated));
            }
        }
        SystemConfigService::$shortcuts = [];

        return $migrated['channel'];
    };

    return ['render' => $render, 'migrate' => $migrate];
}

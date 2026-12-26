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
            return self::$stored[substr($path, strlen('AccessibilityWidget.config.'))] ?? null;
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

    $render = static function (array $stored): string {
        SystemConfigService::$stored = $stored;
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

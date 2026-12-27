<?php

/** Runs the Shopware subscriber against stubs of the Shopware and Symfony classes. */

declare(strict_types=1);

namespace Shopware\Core\System\SystemConfig {
    final class SystemConfigService
    {
        public static array $stored = [];
        /** @var list<array{string, mixed, ?string}> Path, value and sales channel. */
        public static array $written = [];

        public function get(string $path, ?string $salesChannelId = null): mixed
        {
            return self::$stored[$path] ?? null;
        }

        public function set(string $path, mixed $value, ?string $salesChannelId = null): void
        {
            self::$written[] = [$path, $value, $salesChannelId];
        }

        public function delete(string $path): void
        {
            self::$written = array_values(array_filter(self::$written, static fn (array $row): bool => $row[0] !== $path));
        }
    }
}

namespace Shopware\Core\System\SystemConfig\Event {
    final class SystemConfigMultipleChangedEvent
    {
        public function __construct(private readonly array $config, private readonly ?string $salesChannelId) {}

        public function getConfig(): array
        {
            return $this->config;
        }

        public function getSalesChannelId(): ?string
        {
            return $this->salesChannelId;
        }
    }
}

namespace Shopware\Core\Framework\Adapter\Cache {
    final class CacheInvalidator
    {
        /** @var list<string> */
        public static array $tags = [];

        public function invalidate(array $tags, bool $force = false): void
        {
            if (!$force) {
                throw new \LogicException('Without force, Shopware drops the pages minutes later.');
            }
            array_push(self::$tags, ...$tags);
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
    final class InstallContext {}

    final class UninstallContext
    {
        public function __construct(private readonly bool $keepUserData) {}

        public function keepUserData(): bool
        {
            return $this->keepUserData;
        }
    }
}

namespace Shopware\Core\Framework {
    abstract class Plugin
    {
        public function __construct(protected object $container) {}

        public function install(Plugin\Context\InstallContext $installContext): void {}

        public function uninstall(Plugin\Context\UninstallContext $uninstallContext): void {}

        public function getName(): string
        {
            return (new \ReflectionClass($this))->getShortName();
        }
    }
}

namespace Doctrine\DBAL {
    use Shopware\Core\System\SystemConfig\SystemConfigService;

    final class Connection
    {
        /** Settings and version of the plugin up to 3.2. */
        public static array $rows = [];
        public static string|false $version = false;

        public function fetchAllAssociative(string $query, array $params): array
        {
            return self::$rows;
        }

        public function fetchOne(string $query, array $params): string|false
        {
            if (str_contains($query, 'FROM system_config')) {
                return in_array($params['key'], array_column(SystemConfigService::$written, 0), true) ? '1' : false;
            }

            return self::$version;
        }
    }
}

namespace {
    use BAUERGROUPAccessibilityWidget\BAUERGROUPAccessibilityWidget;
    use BAUERGROUPAccessibilityWidget\Subscriber\CacheSubscriber;
    use BAUERGROUPAccessibilityWidget\Subscriber\StorefrontConfigSubscriber;
    use Doctrine\DBAL\Connection;
    use Shopware\Core\Framework\Adapter\Cache\CacheInvalidator;
    use Shopware\Core\Framework\Plugin\Context\InstallContext;
    use Shopware\Core\Framework\Plugin\Context\UninstallContext;
    use Shopware\Core\System\SystemConfig\Event\SystemConfigMultipleChangedEvent;
    use Shopware\Core\System\SystemConfig\SystemConfigService;
    use Shopware\Storefront\Event\StorefrontRenderEvent;

    $dir = $root . '/packages/shop/shopware/BAUERGROUPAccessibilityWidget/src';
    require $dir . '/BAUERGROUPAccessibilityWidget.php';
    require $dir . '/ConfigBuilder.php';
    require $dir . '/Subscriber/CacheSubscriber.php';
    require $dir . '/Subscriber/StorefrontConfigSubscriber.php';

    // Shopware refuses to install the plugin if a name breaks this rule of its config.xsd.
    $names = array_map('strval', simplexml_load_file($dir . '/Resources/config/config.xml')->xpath('//input-field/name'));
    if ($invalid = preg_grep('/^[a-zA-Z][a-zA-Z0-9]*$/D', $names, PREG_GREP_INVERT)) {
        throw new LogicException('Setting names that Shopware rejects: ' . implode(', ', $invalid));
    }
    $paths = array_column((require $dir . '/Resources/config/config-schema.php')['fields'], 'path', 'key');
    $settings = array_map(static fn (string $name): string => "BAUERGROUPAccessibilityWidget.config.$name", $names);
    // The switch is no option of the widget, so only config.xml has it.
    $switch = 'BAUERGROUPAccessibilityWidget.config.active';
    if (array_diff($paths, $settings) || array_values(array_diff($settings, $paths)) !== [$switch]) {
        throw new LogicException('config.xml and config-schema.php name different settings');
    }

    $render = static function (array $stored) use ($paths): string {
        SystemConfigService::$stored = [];
        foreach ($stored as $key => $value) {
            SystemConfigService::$stored[$paths[$key] ?? "BAUERGROUPAccessibilityWidget.config.$key"] = $value;
        }
        $event = new StorefrontRenderEvent();
        (new StorefrontConfigSubscriber(new SystemConfigService()))->onRender($event);
        ['config' => $config, 'loader' => $loader] = $event->parameters['bauergroupAccessibilityWidget'];

        // meta.html.twig prints exactly these two elements.
        return '<script>window.AccessibilityWidgetConfig = ' . $config . ';</script>'
            . '<script src="' . htmlspecialchars($loader, ENT_QUOTES) . '" defer></script>';
    };

    $container = new class () {
        public function get(string $class): object
        {
            return new $class();
        }
    };

    $migrate = static function (string $shortcut) use ($container): string {
        $row = static fn (string $name, mixed $value, ?string $channel): array => [
            'name' => "AccessibilityWidget.config.$name",
            'value' => json_encode(['_value' => $value]),
            'salesChannelId' => $channel,
        ];
        Connection::$rows = [
            $row('position', 'top-left', null),
            $row('cssPath', '/a.css', null),
            $row('keyboardShortcut', $shortcut, 'channel'),
        ];
        $new = 'BAUERGROUPAccessibilityWidget.config.';
        $results = [];
        foreach (['3.2.0', '2.2.0'] as Connection::$version) {
            SystemConfigService::$written = [];
            (new BAUERGROUPAccessibilityWidget($container))->install(new InstallContext());
            [$position, $results[]] = SystemConfigService::$written;
            if ($position !== [$new . 'position', 'top-left', null] || count(SystemConfigService::$written) !== 3) {
                throw new LogicException('Wrong settings taken over: ' . json_encode(SystemConfigService::$written));
            }
            (new BAUERGROUPAccessibilityWidget($container))->install(new InstallContext());
            if (count(SystemConfigService::$written) !== 3) {
                throw new LogicException('Installing again must not take over the old settings again.');
            }
        }
        if ($results[0] !== [$new . 'keyboardShortcut', $shortcut, 'channel']) {
            throw new LogicException('A shortcut set since 3.0 must stay: ' . json_encode($results[0]));
        }

        return $results[1][1];
    };

    /** What the template gets with this value of the switch; null if the widget is off. */
    $pageData = static function (?bool $active) use ($switch): ?array {
        SystemConfigService::$stored = [$switch => $active];
        $event = new StorefrontRenderEvent();
        (new StorefrontConfigSubscriber(new SystemConfigService()))->onRender($event);

        return $event->parameters['bauergroupAccessibilityWidget'] ?? null;
    };

    /** Settings of the plugin's own that are left after the uninstallation. */
    $uninstall = static function (bool $keepUserData) use ($container): array {
        SystemConfigService::$written = [['BAUERGROUPAccessibilityWidget.oldSettingsTakenOver', true, null]];
        (new BAUERGROUPAccessibilityWidget($container))->uninstall(new UninstallContext($keepUserData));

        return array_column(SystemConfigService::$written, 0);
    };

    /** Cache tags that are dropped when this setting changes. */
    $changeSetting = static function (string $path, ?string $salesChannelId): array {
        CacheInvalidator::$tags = [];
        (new CacheSubscriber(new CacheInvalidator()))
            ->onConfigChanged(new SystemConfigMultipleChangedEvent([$path => 'x'], $salesChannelId));

        return CacheInvalidator::$tags;
    };

    return [
        'render' => $render,
        'migrate' => $migrate,
        'pageData' => $pageData,
        'uninstall' => $uninstall,
        'changeSetting' => $changeSetting,
    ];
}

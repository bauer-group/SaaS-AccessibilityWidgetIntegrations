<?php

/** Runs the Shopware subscriber against stubs of the Shopware and Symfony classes. */

declare(strict_types=1);

namespace Shopware\Core\System\SystemConfig {
    final class SystemConfigService
    {
        public static array $stored = [];

        public function get(string $path, ?string $salesChannelId): mixed
        {
            return self::$stored[substr($path, strlen('AccessibilityWidget.config.'))] ?? null;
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

namespace {
    use BauerGroup\AccessibilityWidget\Subscriber\StorefrontConfigSubscriber;
    use Shopware\Core\System\SystemConfig\SystemConfigService;
    use Shopware\Storefront\Event\StorefrontRenderEvent;

    $dir = $root . '/packages/shop/shopware/AccessibilityWidget/src';
    if (is_file($dir . '/ConfigBuilder.php')) {
        require $dir . '/ConfigBuilder.php';
    }
    require $dir . '/Subscriber/StorefrontConfigSubscriber.php';

    return static function (array $stored): string {
        SystemConfigService::$stored = $stored;
        $event = new StorefrontRenderEvent();
        (new StorefrontConfigSubscriber(new SystemConfigService()))->onRender($event);
        ['config' => $config, 'loader' => $loader] = $event->parameters['accessibilityWidget'];

        // meta.html.twig prints exactly these two elements.
        return '<script>window.AccessibilityWidgetConfig = ' . $config . ';</script>'
            . '<script src="' . htmlspecialchars($loader, ENT_QUOTES) . '" defer></script>';
    };
}

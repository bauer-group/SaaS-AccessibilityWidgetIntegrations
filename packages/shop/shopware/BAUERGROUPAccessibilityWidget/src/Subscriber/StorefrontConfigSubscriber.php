<?php

declare(strict_types=1);

namespace BAUERGROUPAccessibilityWidget\Subscriber;

use BAUERGROUPAccessibilityWidget\ConfigBuilder;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Event\StorefrontRenderEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Injects window.AccessibilityWidgetConfig + the loader into the storefront head.
 *
 * The full runtime config (every widget option) is assembled in PHP from the
 * plugin configuration, described by the generated config-schema.php, and passed
 * to meta.html.twig as a tag-break-safe JSON string.
 */
final class StorefrontConfigSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly SystemConfigService $systemConfig)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [StorefrontRenderEvent::class => 'onRender'];
    }

    public function onRender(StorefrontRenderEvent $event): void
    {
        $salesChannelId = $event->getSalesChannelContext()->getSalesChannelId();
        // Null: the plugin was updated, but its new settings are not stored yet.
        if ($this->systemConfig->get('BAUERGROUPAccessibilityWidget.config.active', $salesChannelId) === false) {
            // Tells our app for the Shopware Cloud that the plugin is active and decides here.
            $event->setParameter('bauergroupAccessibilityWidget', null);

            return;
        }

        $schema = require __DIR__ . '/../Resources/config/config-schema.php';

        ['config' => $config, 'loader' => $loader] = ConfigBuilder::build(
            $schema,
            fn (array $field): mixed => $this->systemConfig->get($field['path'], $salesChannelId)
        );

        $event->setParameter('bauergroupAccessibilityWidget', [
            'config' => ConfigBuilder::toJson($config),
            'loader' => $loader,
            'position' => $config['position'],
            'offset' => $config['offset'],
        ]);
    }
}

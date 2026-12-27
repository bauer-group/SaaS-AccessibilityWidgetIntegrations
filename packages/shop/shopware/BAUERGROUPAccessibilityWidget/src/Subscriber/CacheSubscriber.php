<?php

declare(strict_types=1);

namespace BAUERGROUPAccessibilityWidget\Subscriber;

use Shopware\Core\Framework\Adapter\Cache\CacheInvalidator;
use Shopware\Core\System\SystemConfig\Event\SystemConfigMultipleChangedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Drops the cached pages as soon as a setting of the widget changes.
 *
 * Shopware 6.7 does that with a delay of some minutes. 6.8, and 6.7 with the flag CACHE_REWORK, no
 * longer does it at all for the settings of plugins.
 */
final class CacheSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly CacheInvalidator $cacheInvalidator)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [SystemConfigMultipleChangedEvent::class => 'onConfigChanged'];
    }

    public function onConfigChanged(SystemConfigMultipleChangedEvent $event): void
    {
        if (preg_grep('/^BAUERGROUPAccessibilityWidget\.config\./', array_keys($event->getConfig()))) {
            // Shopware's own tag. For "All Sales Channels" it ends with the dash.
            $this->cacheInvalidator->invalidate(['system.config-' . $event->getSalesChannelId()], true);
        }
    }
}

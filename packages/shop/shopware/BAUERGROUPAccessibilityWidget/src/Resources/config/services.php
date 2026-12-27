<?php

declare(strict_types=1);

use BAUERGROUPAccessibilityWidget\Subscriber\CacheSubscriber;
use BAUERGROUPAccessibilityWidget\Subscriber\StorefrontConfigSubscriber;
use Shopware\Core\Framework\Adapter\Cache\CacheInvalidator;
use Shopware\Core\System\SystemConfig\SystemConfigService;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $container): void {
    $services = $container->services();

    $services->set(StorefrontConfigSubscriber::class)
        ->args([service(SystemConfigService::class)])
        ->tag('kernel.event_subscriber');

    $services->set(CacheSubscriber::class)
        ->args([service(CacheInvalidator::class)])
        ->tag('kernel.event_subscriber');
};

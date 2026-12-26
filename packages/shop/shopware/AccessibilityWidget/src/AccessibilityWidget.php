<?php

declare(strict_types=1);

namespace BauerGroup\AccessibilityWidget;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;

final class AccessibilityWidget extends Plugin
{
    private const SHORTCUT = 'AccessibilityWidget.config.keyboardShortcut';

    public function update(UpdateContext $updateContext): void
    {
        parent::update($updateContext);

        if (version_compare($updateContext->getCurrentPluginVersion(), '3.0.0', '<')) {
            $this->replaceOldDefaultShortcut();
        }
    }

    /**
     * The default of widget 1.x is a VoiceOver command. Custom and empty (= off) shortcuts stay.
     */
    private function replaceOldDefaultShortcut(): void
    {
        // Not through SystemConfigService::get(): it hides the settings of a deactivated plugin.
        $rows = $this->container->get(Connection::class)->fetchAllAssociative(
            'SELECT configuration_value AS value, LOWER(HEX(sales_channel_id)) AS salesChannelId
             FROM system_config WHERE configuration_key = :key',
            ['key' => self::SHORTCUT]
        );

        foreach ($rows as $row) {
            if ((json_decode($row['value'], true)['_value'] ?? null) === 'ctrl+alt+a') {
                // The id is null for "all sales channels".
                $this->container->get(SystemConfigService::class)
                    ->set(self::SHORTCUT, 'alt+shift+k', $row['salesChannelId']);
            }
        }
    }
}

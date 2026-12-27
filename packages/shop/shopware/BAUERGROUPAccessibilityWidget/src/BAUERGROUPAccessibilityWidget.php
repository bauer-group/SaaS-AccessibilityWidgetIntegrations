<?php

declare(strict_types=1);

namespace BAUERGROUPAccessibilityWidget;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\System\SystemConfig\SystemConfigService;

final class BAUERGROUPAccessibilityWidget extends Plugin
{
    /** Name of the plugin up to 3.2. */
    private const OLD_NAME = 'AccessibilityWidget';

    private const TAKEN_OVER = 'BAUERGROUPAccessibilityWidget.oldSettingsTakenOver';

    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);

        $this->takeOverOldSettings();
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        // Shopware itself deletes only the settings of config.xml.
        if (!$uninstallContext->keepUserData()) {
            $this->container->get(SystemConfigService::class)->delete(self::TAKEN_OVER);
        }
    }

    private function takeOverOldSettings(): void
    {
        // Not through SystemConfigService::get(): it hides the settings of a deactivated plugin.
        $connection = $this->container->get(Connection::class);
        // Only once: Shopware keeps settings of the old plugin, and they must not overwrite newer ones
        // when this plugin is installed again.
        if ($connection->fetchOne('SELECT 1 FROM system_config WHERE configuration_key = :key', ['key' => self::TAKEN_OVER]) !== false) {
            return;
        }
        $rows = $connection->fetchAllAssociative(
            'SELECT configuration_key AS name, configuration_value AS value, LOWER(HEX(sales_channel_id)) AS salesChannelId
             FROM system_config WHERE configuration_key LIKE :keys',
            ['keys' => self::OLD_NAME . '.config.%']
        );
        $version = $connection->fetchOne('SELECT version FROM plugin WHERE name = :name', ['name' => self::OLD_NAME]);
        $isBefore3 = $version !== false && version_compare($version, '3.0.0', '<');

        $schema = require __DIR__ . '/Resources/config/config-schema.php';
        $paths = array_column($schema['fields'], 'path');
        foreach ($rows as $row) {
            $path = $this->getName() . substr($row['name'], strlen(self::OLD_NAME));
            $value = json_decode($row['value'], true)['_value'] ?? null;
            if ($value === null || !in_array($path, $paths, true)) {
                continue;
            }
            // The default of widget 1.x is a VoiceOver command. Custom and empty (= off) shortcuts stay.
            if ($isBefore3 && $value === 'ctrl+alt+a') {
                $value = 'alt+shift+k';
            }
            // The id is null for "all sales channels".
            $this->container->get(SystemConfigService::class)->set($path, $value, $row['salesChannelId']);
        }
        if ($rows) {
            $this->container->get(SystemConfigService::class)->set(self::TAKEN_OVER, true);
        }
    }
}

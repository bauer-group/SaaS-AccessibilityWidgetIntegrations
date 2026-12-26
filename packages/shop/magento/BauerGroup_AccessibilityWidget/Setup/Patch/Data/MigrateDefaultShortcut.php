<?php

declare(strict_types=1);

namespace BauerGroup\AccessibilityWidget\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Replaces the default shortcut of widget 1.x, a VoiceOver command, in every scope that
 * has stored it. Custom and empty (= off) shortcuts stay.
 */
class MigrateDefaultShortcut implements DataPatchInterface
{
    public function __construct(private readonly ModuleDataSetupInterface $setup)
    {
    }

    public function apply(): self
    {
        $this->setup->getConnection()->update(
            $this->setup->getTable('core_config_data'),
            ['value' => 'alt+shift+k'],
            [
                'path = ?' => 'accessibility_widget/behavior/keyboardShortcut',
                'value = ?' => 'ctrl+alt+a',
            ]
        );

        return $this;
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }
}

<?php

declare(strict_types=1);

namespace BAUERGROUP\AccessibilityWidget\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchHistory;

/**
 * Replaces the default shortcut of widget 1.x, a VoiceOver command, in every scope that
 * has stored it. Custom and empty (= off) shortcuts stay.
 */
class MigrateDefaultShortcut implements DataPatchInterface
{
    /**
     * Name of this patch up to 3.4. Magento records aliases, but does not look at them before it runs a patch.
     */
    private const OLD_NAME = 'BauerGroup\\AccessibilityWidget\\Setup\\Patch\\Data\\MigrateDefaultShortcut';

    /**
     * @param ModuleDataSetupInterface $setup
     * @param PatchHistory $history
     */
    public function __construct(
        private readonly ModuleDataSetupInterface $setup,
        private readonly PatchHistory $history
    ) {
    }

    /**
     * @inheritdoc
     */
    public function apply(): self
    {
        // A second run would overwrite a shortcut that was chosen since.
        if ($this->history->isApplied(self::OLD_NAME)) {
            return $this;
        }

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

    /**
     * @inheritdoc
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    public function getAliases(): array
    {
        return [];
    }
}

<?php

declare(strict_types=1);

namespace BAUERGROUP\AccessibilityWidget\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Replaces the default shortcut of widget 1.x, a VoiceOver command, in every scope that
 * has stored it. Custom and empty (= off) shortcuts stay.
 */
class MigrateDefaultShortcut implements DataPatchInterface
{
    /**
     * @param ModuleDataSetupInterface $setup
     */
    public function __construct(private readonly ModuleDataSetupInterface $setup)
    {
    }

    /**
     * @inheritdoc
     */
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
        // Its name up to 3.4. Without it, Magento would run the patch a second time.
        return ['BauerGroup\\AccessibilityWidget\\Setup\\Patch\\Data\\MigrateDefaultShortcut'];
    }
}

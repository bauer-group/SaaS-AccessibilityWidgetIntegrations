<?php

declare(strict_types=1);

namespace BAUERGROUP\AccessibilityWidget\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Up to 3.4 the module was called BauerGroup_AccessibilityWidget. Admin roles with limited
 * access store the permission under the name of the module and would lose it.
 */
class RenameAclResource implements DataPatchInterface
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
            $this->setup->getTable('authorization_rule'),
            ['resource_id' => 'BAUERGROUP_AccessibilityWidget::config'],
            ['resource_id = ?' => 'BauerGroup_AccessibilityWidget::config']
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

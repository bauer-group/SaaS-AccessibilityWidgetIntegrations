<?php

declare(strict_types=1);

namespace BauerGroup\AccessibilityWidget\Updates;

use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

/**
 * Replaces the default shortcut of widget 1.x where TYPO3 has stored it. Custom and
 * empty (= off) shortcuts stay.
 */
#[UpgradeWizard('accessibilityWidgetDefaultShortcut')]
final class DefaultShortcutUpgradeWizard implements UpgradeWizardInterface
{
    public function __construct(private readonly ExtensionConfiguration $extensionConfiguration)
    {
    }

    public function getTitle(): string
    {
        return 'Accessibility Widget: replace the old default keyboard shortcut';
    }

    public function getDescription(): string
    {
        return 'Changes the stored shortcut ctrl+alt+a, which is a VoiceOver command, to alt+shift+k. Writes config/system/settings.php.';
    }

    public function updateNecessary(): bool
    {
        return ($this->configuration()['keyboardShortcut'] ?? null) === 'ctrl+alt+a';
    }

    public function executeUpdate(): bool
    {
        $this->extensionConfiguration->set(
            'accessibility_widget',
            ['keyboardShortcut' => 'alt+shift+k'] + $this->configuration()
        );

        return true;
    }

    public function getPrerequisites(): array
    {
        return [];
    }

    private function configuration(): array
    {
        try {
            return (array) $this->extensionConfiguration->get('accessibility_widget');
        } catch (\Throwable) {
            return [];
        }
    }
}

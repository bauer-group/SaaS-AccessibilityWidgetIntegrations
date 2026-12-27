<?php

declare(strict_types=1);

namespace BAUERGROUP\Accessibility\Updates;

use BAUERGROUP\Accessibility\Settings;
use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

/**
 * Replaces the default shortcut of widget 1.x where TYPO3 has stored it. Custom and
 * empty (= off) shortcuts stay.
 */
#[UpgradeWizard('accessibilityWidgetDefaultShortcut')]
final class DefaultShortcutUpgradeWizard implements UpgradeWizardInterface
{
    public function __construct(private readonly Settings $settings)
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
        return ($this->settings->get()['keyboardShortcut'] ?? null) === 'ctrl+alt+a';
    }

    public function executeUpdate(): bool
    {
        $this->settings->set(['keyboardShortcut' => 'alt+shift+k'] + $this->settings->get());

        return true;
    }

    public function getPrerequisites(): array
    {
        return [];
    }
}

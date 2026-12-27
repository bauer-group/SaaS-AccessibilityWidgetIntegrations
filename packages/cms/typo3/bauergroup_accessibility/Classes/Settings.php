<?php

declare(strict_types=1);

namespace BAUERGROUP\Accessibility;

use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\SingletonInterface;

/**
 * The extension's settings in config/system/settings.php.
 *
 * Up to 3.4 the extension had the key accessibility_widget. Settings stored there count
 * until there is something other than the defaults under the new key. TYPO3 stores the
 * defaults of every active extension by itself, so their presence says nothing.
 */
final class Settings implements SingletonInterface
{
    private const KEY = 'bauergroup_accessibility';
    private const OLD_KEY = 'accessibility_widget';
    /** Settings of 2.x that no longer exist. */
    private const REMOVED = ['respectReducedMotion', 'cssPath', 'cssIntegrity'];

    public function __construct(private readonly ExtensionConfiguration $extensionConfiguration)
    {
    }

    public function get(): array
    {
        return $this->toTakeOver() ?? $this->stored(self::KEY);
    }

    public function set(array $settings): void
    {
        $this->extensionConfiguration->set(self::KEY, $settings);
        if ($this->old() !== []) {
            $this->extensionConfiguration->set(self::OLD_KEY);
        }
    }

    /** Move the settings to the new key; does nothing if that has happened. */
    public function takeOver(): void
    {
        $old = $this->toTakeOver();
        if ($old !== null) {
            $this->set($old);
        }
    }

    private function toTakeOver(): ?array
    {
        $old = $this->old();

        return $this->hasOwnValues($old) && !$this->hasOwnValues($this->stored(self::KEY)) ? $old : null;
    }

    private function hasOwnValues(array $settings): bool
    {
        $defaults = $this->defaults();
        foreach ($settings as $key => $value) {
            if ((string) $value !== ($defaults[$key] ?? '')) {
                return true;
            }
        }

        return false;
    }

    private function old(): array
    {
        $old = $this->stored(self::OLD_KEY);

        // An extension of someone else can have the old key, too. Its settings are not ours.
        $ours = [...array_keys($this->defaults()), ...self::REMOVED];

        return array_diff(array_keys($old), $ours) === [] ? $old : [];
    }

    /** @return array<string, string> */
    private function defaults(): array
    {
        $schema = require dirname(__DIR__) . '/Configuration/config-schema.php';

        return array_map(
            static fn (mixed $value): string => is_bool($value) ? (string) (int) $value : (string) $value,
            array_column(array_map(static fn (array $field): array => $field + ['default' => ''], $schema['fields']), 'default', 'key')
        );
    }

    /**
     * Not through ExtensionConfiguration::get(): for a key that is not stored, it deletes the
     * settings of all inactive extensions, and with Composer the old one is inactive.
     */
    private function stored(string $key): array
    {
        $stored = $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS'][$key] ?? [];

        return is_array($stored) ? $stored : [];
    }
}

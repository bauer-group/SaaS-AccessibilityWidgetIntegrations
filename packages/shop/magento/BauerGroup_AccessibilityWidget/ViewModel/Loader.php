<?php

declare(strict_types=1);

namespace BauerGroup\AccessibilityWidget\ViewModel;

use BauerGroup\AccessibilityWidget\Model\ConfigBuilder;
use BauerGroup\AccessibilityWidget\Model\ConfigSchema;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Provides the widget config and the loader URL of the current store to loader.phtml.
 */
class Loader implements ArgumentInterface
{
    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    /**
     * Runtime config and loader URL for the current store.
     *
     * @return array{config: array<string, mixed>, loader: string}
     */
    public function getWidget(): array
    {
        return ConfigBuilder::build(
            ConfigSchema::SCHEMA,
            fn (array $field): ?string => $this->read($field)
        );
    }

    /**
     * Stored value of one setting in the current store.
     *
     * @param array<string, mixed> $field
     */
    private function read(array $field): ?string
    {
        $value = $this->scopeConfig->getValue($field['path'], ScopeInterface::SCOPE_STORE);

        // Magento stores an emptied field as null. A shortcut that was never saved has
        // its default from config.xml, so null can only mean that it is switched off.
        return ($field['special'] ?? '') === 'keyboardShortcut' ? (string) $value : $value;
    }
}

<?php

declare(strict_types=1);

namespace BauerGroup\AccessibilityWidget\ViewModel;

use BauerGroup\AccessibilityWidget\Model\ConfigBuilder;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Provides the widget config and the loader URL of the current store to loader.phtml.
 */
class Loader implements ArgumentInterface
{
    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    /**
     * @return array{config: array<string, mixed>, loader: string}
     */
    public function getWidget(): array
    {
        return ConfigBuilder::build(
            require dirname(__DIR__) . '/config-schema.php',
            fn (array $field): ?string => $this->read($field)
        );
    }

    /**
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

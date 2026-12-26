<?php

/** Renders the Magento template against stubs of the Magento framework classes. */

declare(strict_types=1);

namespace Magento\Store\Model {
    interface ScopeInterface
    {
        public const SCOPE_STORE = 'store';
    }
}

namespace {
    final class StubScopeConfig
    {
        public function __construct(private readonly array $stored) {}

        public function getValue(string $path, string $scope): ?string
        {
            $value = $this->stored[substr($path, strrpos($path, '/') + 1)] ?? null;

            return $value === null ? null : (is_bool($value) ? ($value ? '1' : '0') : (string) $value);
        }
    }

    final class StubBlock
    {
        public function __construct(private readonly StubScopeConfig $scopeConfig) {}

        public function getData(string $key): object
        {
            return $this->scopeConfig;
        }
    }

    final class StubEscaper
    {
        public function escapeUrl(string $url): string
        {
            return htmlspecialchars($url, ENT_QUOTES);
        }
    }

    $dir = $root . '/packages/shop/magento/BauerGroup_AccessibilityWidget';
    if (is_file($dir . '/Model/ConfigBuilder.php')) {
        require $dir . '/Model/ConfigBuilder.php';
    }

    return static function (array $stored) use ($dir): string {
        $block = new StubBlock(new StubScopeConfig($stored));
        $escaper = new StubEscaper();
        ob_start();
        (static function () use ($dir, $block, $escaper): void {
            require $dir . '/view/frontend/templates/loader.phtml';
        })();

        return ob_get_clean();
    };
}

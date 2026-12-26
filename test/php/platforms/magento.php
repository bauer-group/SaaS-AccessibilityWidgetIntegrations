<?php

/** Renders the Magento template against stubs of the Magento framework classes. */

declare(strict_types=1);

namespace Magento\Store\Model {
    interface ScopeInterface
    {
        public const SCOPE_STORE = 'store';
    }
}

namespace Magento\Framework\App\Config {
    interface ScopeConfigInterface {}
}

namespace Magento\Framework\View\Element\Block {
    interface ArgumentInterface {}
}

namespace {
    use BauerGroup\AccessibilityWidget\ViewModel\Loader;
    use Magento\Framework\App\Config\ScopeConfigInterface;

    final class StubScopeConfig implements ScopeConfigInterface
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
        public function __construct(private readonly Loader $viewModel) {}

        public function getData(string $key): ?object
        {
            return $key === 'view_model' ? $this->viewModel : null;
        }
    }

    /** Behaves like SecureHtmlRenderer on a page whose policy forbids inline scripts. */
    final class StubSecureRenderer
    {
        public function renderTag(string $tag, array $attributes, ?string $content = null, bool $textContent = true): string
        {
            if ((string) $content === '' && !preg_match('~^https?://~', $attributes['src'] ?? '')) {
                throw new InvalidArgumentException('Either remote URL or hashable content is required to whitelist');
            }
            $html = '<' . $tag;
            foreach ($attributes + ['nonce' => 'test-nonce'] as $name => $value) {
                $html .= " $name=\"" . htmlspecialchars($value, ENT_QUOTES) . '"';
            }

            return $html . '>' . ($textContent ? htmlspecialchars((string) $content) : $content) . "</$tag>";
        }
    }

    $dir = $root . '/packages/shop/magento/BauerGroup_AccessibilityWidget';
    require $dir . '/Model/ConfigBuilder.php';
    require $dir . '/ViewModel/Loader.php';

    return static function (array $stored) use ($dir): string {
        $block = new StubBlock(new Loader(new StubScopeConfig($stored)));
        $secureRenderer = new StubSecureRenderer();
        ob_start();
        (static function () use ($dir, $block, $secureRenderer): void {
            require $dir . '/view/frontend/templates/loader.phtml';
        })();

        return ob_get_clean();
    };
}

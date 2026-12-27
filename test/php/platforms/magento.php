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

namespace Magento\Framework\Setup {
    interface ModuleDataSetupInterface {}
}

namespace Magento\Framework\Setup\Patch {
    interface DataPatchInterface {}

    final class PatchHistory
    {
        public function __construct(private readonly array $applied) {}

        public function isApplied(string $patch): bool
        {
            return in_array($patch, $this->applied, true);
        }
    }
}

namespace {
    use BAUERGROUP\AccessibilityWidget\Model\ConfigSchema;
    use BAUERGROUP\AccessibilityWidget\Setup\Patch\Data\MigrateDefaultShortcut;
    use BAUERGROUP\AccessibilityWidget\Setup\Patch\Data\RenameAclResource;
    use BAUERGROUP\AccessibilityWidget\ViewModel\Loader;
    use Magento\Framework\App\Config\ScopeConfigInterface;
    use Magento\Framework\Setup\ModuleDataSetupInterface;
    use Magento\Framework\Setup\Patch\PatchHistory;

    final class StubScopeConfig implements ScopeConfigInterface
    {
        public function __construct(private readonly array $stored, private readonly SimpleXMLElement $defaults) {}

        /** Falls back to config.xml, and returns null for an emptied field, like Magento. */
        public function getValue(string $path, string $scope): ?string
        {
            $key = substr($path, strrpos($path, '/') + 1);
            $value = $this->stored[$key] ?? $this->defaults->xpath("default/$path")[0] ?? '';
            $value = is_bool($value) ? (string) (int) $value : (string) $value;

            return $value === '' ? null : $value;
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

    $dir = $root . '/packages/shop/magento/BAUERGROUP_AccessibilityWidget';
    require $dir . '/Model/ConfigBuilder.php';
    require $dir . '/Model/ConfigSchema.php';
    require $dir . '/ViewModel/Loader.php';
    require $dir . '/Setup/Patch/Data/MigrateDefaultShortcut.php';
    require $dir . '/Setup/Patch/Data/RenameAclResource.php';

    $render = static function (array $stored) use ($dir): string {
        $block = new StubBlock(new Loader(new StubScopeConfig($stored, simplexml_load_file($dir . '/etc/config.xml'))));
        $secureRenderer = new StubSecureRenderer();
        ob_start();
        (static function () use ($dir, $block, $secureRenderer): void {
            require $dir . '/view/frontend/templates/loader.phtml';
        })();

        return ob_get_clean();
    };

    $migrate = static function (string $shortcut, array $applied = []) use ($dir): string {
        $setup = new class ($shortcut) implements ModuleDataSetupInterface {
            public string $path = '';

            public function __construct(public string $shortcut) {}

            public function getConnection(): self
            {
                return $this;
            }

            public function getTable(string $name): string
            {
                return $name;
            }

            public function update(string $table, array $values, array $where): void
            {
                $this->path = $where['path = ?'];
                if ($this->shortcut === $where['value = ?']) {
                    $this->shortcut = $values['value'];
                }
            }
        };
        (new MigrateDefaultShortcut($setup, new PatchHistory($applied)))->apply();
        if (!$applied && !in_array($setup->path, array_column(ConfigSchema::SCHEMA['fields'], 'path'), true)) {
            throw new LogicException("No such setting: $setup->path");
        }

        return $setup->shortcut;
    };

    /** The arguments of the database update that moves the permission of the admin roles. */
    $moveAcl = static function (): array {
        $setup = new class implements ModuleDataSetupInterface {
            public array $update = [];

            public function getConnection(): self
            {
                return $this;
            }

            public function getTable(string $name): string
            {
                return $name;
            }

            public function update(string $table, array $values, array $where): void
            {
                $this->update = [$table, $values, $where];
            }
        };
        (new RenameAclResource($setup))->apply();

        return $setup->update;
    };

    return ['render' => $render, 'migrate' => $migrate, 'moveAcl' => $moveAcl];
}

<?php

/** Runs the TYPO3 middleware against stubs of PSR-7/15 and the TYPO3 core classes. */

declare(strict_types=1);

namespace Psr\Http\Message {
    interface ServerRequestInterface {}
    interface ResponseInterface {}
}

namespace Psr\Http\Server {
    interface MiddlewareInterface {}
    interface RequestHandlerInterface {}
}

namespace TYPO3\CMS\Core {
    interface SingletonInterface {}
}

namespace TYPO3\CMS\Core\Attribute {
    #[\Attribute]
    final class AsEventListener
    {
        public function __construct(string $identifier) {}
    }
}

namespace TYPO3\CMS\Core\Package\Event {
    final class PackageInitializationEvent
    {
        public function __construct(private readonly string $extensionKey) {}

        public function getExtensionKey(): string
        {
            return $this->extensionKey;
        }
    }
}

namespace TYPO3\CMS\Core\Utility {
    final class GeneralUtility
    {
        public static function makeInstance(string $class): object
        {
            return new $class();
        }
    }
}

namespace TYPO3\CMS\Core\Configuration {
    final class ExtensionConfiguration
    {
        public static array $stored = [];

        public function get(string $extension): array
        {
            return self::$stored[$extension] ?? throw new \RuntimeException("No settings for $extension.");
        }

        public function set(string $extension, ?array $configuration = null): void
        {
            self::$stored[$extension] = $configuration;
        }
    }
}

namespace TYPO3\CMS\Core\Http {
    final class StreamFactory
    {
        public function createStream(string $body): string
        {
            return $body;
        }
    }
}

namespace TYPO3\CMS\Core\Security\ContentSecurityPolicy {
    enum Directive
    {
        case ScriptSrcElem;
    }

    final class ConsumableNonce
    {
        public bool $consumed = false;

        public function consumeInline(Directive $directive): string
        {
            $this->consumed = true;

            return 'test-nonce';
        }
    }

    final class DirectiveHashCollection
    {
        public array $inline = [];

        public function addInlineHash(Directive $directive, string $content): void
        {
            $this->inline[] = $content;
        }
    }
}

namespace TYPO3\CMS\Install\Attribute {
    #[\Attribute]
    final class UpgradeWizard
    {
        public function __construct(string $identifier) {}
    }
}

namespace TYPO3\CMS\Install\Updates {
    interface UpgradeWizardInterface {}
}

namespace {
    use BAUERGROUP\Accessibility\EventListener\TakeOverSettings;
    use BAUERGROUP\Accessibility\Middleware\WidgetConfigMiddleware;
    use BAUERGROUP\Accessibility\Settings;
    use BAUERGROUP\Accessibility\Updates\DefaultShortcutUpgradeWizard;
    use Psr\Http\Message\ResponseInterface;
    use Psr\Http\Message\ServerRequestInterface;
    use Psr\Http\Server\RequestHandlerInterface;
    use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
    use TYPO3\CMS\Core\Package\Event\PackageInitializationEvent;
    use TYPO3\CMS\Core\Security\ContentSecurityPolicy\ConsumableNonce;

    final class StubResponse implements ResponseInterface
    {
        public function __construct(private readonly string $body) {}

        public function getHeaderLine(string $name): string
        {
            return 'text/html; charset=utf-8';
        }

        public function getBody(): string
        {
            return $this->body;
        }

        public function withBody(string $body): self
        {
            return new self($body);
        }
    }

    $dir = $root . '/packages/cms/typo3/bauergroup_accessibility/Classes';
    require $dir . '/ConfigBuilder.php';
    require $dir . '/Settings.php';
    require $dir . '/EventListener/TakeOverSettings.php';
    require $dir . '/Middleware/WidgetConfigMiddleware.php';
    require $dir . '/Updates/DefaultShortcutUpgradeWizard.php';

    $render = static function (array $stored, ?ConsumableNonce $nonce = null, ?object $policyBag = null): string {
        // Extension Configuration stores every value as a string.
        ExtensionConfiguration::$stored = ['bauergroup_accessibility' => array_map(
            static fn ($v) => is_bool($v) ? ($v ? '1' : '0') : (string) $v,
            $stored
        )];
        $request = new class ($nonce, $policyBag) implements ServerRequestInterface {
            public function __construct(public readonly ?ConsumableNonce $nonce, private readonly ?object $policyBag) {}

            public function getAttribute(string $name): ?object
            {
                return ['nonce' => $this->nonce, 'csp.policyBag' => $this->policyBag][$name] ?? null;
            }
        };
        $handler = new class () implements RequestHandlerInterface {
            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                // TYPO3 drops a nonce that nobody has used by the time the page is rendered.
                if ($request->nonce?->consumed === false) {
                    throw new LogicException('The nonce must be consumed before the page is rendered.');
                }

                return new StubResponse('<html><head></head><body></body></html>');
            }
        };

        return (new WidgetConfigMiddleware(new Settings(new ExtensionConfiguration())))->process($request, $handler)->getBody();
    };

    $migrate = static function (string $shortcut): string {
        $settings = new Settings(new ExtensionConfiguration());
        $old = ['keyboardShortcut' => $shortcut, 'locale' => 'de', 'cssPath' => '/a.css'];
        $foreign = ['position' => 'top-left', 'apiKey' => 'x'];
        $setup = static fn (string $key) => (new TakeOverSettings($settings))(new PackageInitializationEvent($key));

        // Up to 3.4 the key was accessibility_widget. TYPO3 stores the defaults under the new key first.
        ExtensionConfiguration::$stored = ['accessibility_widget' => $old, 'bauergroup_accessibility' => ['locale' => 'auto']];
        $setup('news');
        if ($settings->get() !== $old || ExtensionConfiguration::$stored['bauergroup_accessibility'] !== ['locale' => 'auto']) {
            throw new LogicException('Until the extension is set up, the old settings must count and stay.');
        }
        $setup('bauergroup_accessibility');
        if (ExtensionConfiguration::$stored !== ['accessibility_widget' => null, 'bauergroup_accessibility' => $old]) {
            throw new LogicException('The settings must move to the new key.');
        }
        $settings->set(['locale' => 'fr']);
        $setup('bauergroup_accessibility');
        if ($settings->get() !== ['locale' => 'fr']) {
            throw new LogicException('The settings must move only once.');
        }
        // As long as the old extension is active, TYPO3 stores its defaults again.
        ExtensionConfiguration::$stored['accessibility_widget'] = ['locale' => 'auto', 'hideOnPrint' => '1', 'debug' => '0'];
        $setup('bauergroup_accessibility');
        if ($settings->get() !== ['locale' => 'fr']) {
            throw new LogicException('Defaults of the old extension must not replace the settings.');
        }
        ExtensionConfiguration::$stored = ['accessibility_widget' => $foreign];
        $setup('bauergroup_accessibility');
        if ($settings->get() !== [] || ExtensionConfiguration::$stored !== ['accessibility_widget' => $foreign]) {
            throw new LogicException('Settings of another extension must stay untouched.');
        }

        // The wizard may run before the extension is set up.
        ExtensionConfiguration::$stored = ['accessibility_widget' => $old];
        $wizard = new DefaultShortcutUpgradeWizard($settings);
        if ($wizard->updateNecessary()) {
            $wizard->executeUpdate();
        }
        if ($wizard->updateNecessary() || $settings->get()['locale'] !== 'de') {
            throw new LogicException('The wizard must finish and keep the other settings.');
        }

        return $settings->get()['keyboardShortcut'];
    };

    return ['render' => $render, 'migrate' => $migrate];
}

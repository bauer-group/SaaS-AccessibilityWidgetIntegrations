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
            return self::$stored;
        }

        public function set(string $extension, array $configuration): void
        {
            self::$stored = $configuration;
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
    use BauerGroup\AccessibilityWidget\Middleware\WidgetConfigMiddleware;
    use BauerGroup\AccessibilityWidget\Updates\DefaultShortcutUpgradeWizard;
    use Psr\Http\Message\ResponseInterface;
    use Psr\Http\Message\ServerRequestInterface;
    use Psr\Http\Server\RequestHandlerInterface;
    use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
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

    $dir = $root . '/packages/cms/typo3/accessibility_widget/Classes';
    require $dir . '/ConfigBuilder.php';
    require $dir . '/Middleware/WidgetConfigMiddleware.php';
    require $dir . '/Updates/DefaultShortcutUpgradeWizard.php';

    $render = static function (array $stored, ?ConsumableNonce $nonce = null, ?object $policyBag = null): string {
        // Extension Configuration stores every value as a string.
        ExtensionConfiguration::$stored = array_map(
            static fn ($v) => is_bool($v) ? ($v ? '1' : '0') : (string) $v,
            $stored
        );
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

        return (new WidgetConfigMiddleware())->process($request, $handler)->getBody();
    };

    $migrate = static function (string $shortcut): string {
        ExtensionConfiguration::$stored = ['keyboardShortcut' => $shortcut, 'locale' => 'de'];
        $wizard = new DefaultShortcutUpgradeWizard(new ExtensionConfiguration());
        if ($wizard->updateNecessary()) {
            $wizard->executeUpdate();
        }
        if ($wizard->updateNecessary() || ExtensionConfiguration::$stored['locale'] !== 'de') {
            throw new LogicException('The wizard must finish and keep the other settings.');
        }

        return ExtensionConfiguration::$stored['keyboardShortcut'];
    };

    return ['render' => $render, 'migrate' => $migrate];
}

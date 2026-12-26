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

namespace {
    use BauerGroup\AccessibilityWidget\Middleware\WidgetConfigMiddleware;
    use Psr\Http\Message\ResponseInterface;
    use Psr\Http\Message\ServerRequestInterface;
    use Psr\Http\Server\RequestHandlerInterface;
    use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;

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
    if (is_file($dir . '/ConfigBuilder.php')) {
        require $dir . '/ConfigBuilder.php';
    }
    require $dir . '/Middleware/WidgetConfigMiddleware.php';

    return static function (array $stored): string {
        // Extension Configuration stores every value as a string.
        ExtensionConfiguration::$stored = array_map(
            static fn ($v) => is_bool($v) ? ($v ? '1' : '0') : (string) $v,
            $stored
        );
        $request = new class () implements ServerRequestInterface {};
        $handler = new class () implements RequestHandlerInterface {
            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                return new StubResponse('<html><head></head><body></body></html>');
            }
        };

        return (new WidgetConfigMiddleware())->process($request, $handler)->getBody();
    };
}

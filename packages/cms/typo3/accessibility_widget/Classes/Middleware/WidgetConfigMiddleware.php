<?php

declare(strict_types=1);

namespace BauerGroup\AccessibilityWidget\Middleware;

use BauerGroup\AccessibilityWidget\ConfigBuilder;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Http\StreamFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Injects window.AccessibilityWidgetConfig + the loader into the frontend <head>.
 *
 * Replaces the previous raw TypoScript interpolation: the config is assembled in
 * PHP from Extension Configuration (described by Configuration/config-schema.php)
 * and JSON-encoded so that no value can break out of the <script>.
 * Runs automatically — no static TypoScript template inclusion required.
 */
final class WidgetConfigMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = $handler->handle($request);

        if (!str_contains($response->getHeaderLine('Content-Type'), 'text/html')) {
            return $response;
        }
        $body = (string) $response->getBody();
        $pos = stripos($body, '</head>');
        if ($pos === false) {
            return $response;
        }

        $merged = substr($body, 0, $pos) . $this->buildHtml() . substr($body, $pos);

        return $response->withBody(
            GeneralUtility::makeInstance(StreamFactory::class)->createStream($merged)
        );
    }

    private function buildHtml(): string
    {
        $schema = require dirname(__DIR__, 2) . '/Configuration/config-schema.php';

        try {
            $conf = GeneralUtility::makeInstance(ExtensionConfiguration::class)->get('accessibility_widget');
        } catch (\Throwable) {
            $conf = [];
        }
        $conf = is_array($conf) ? $conf : [];

        ['config' => $config, 'loader' => $loader] = ConfigBuilder::build(
            $schema,
            static fn (array $field): mixed => $conf[$field['key']] ?? null
        );

        return '<script>window.AccessibilityWidgetConfig = ' . ConfigBuilder::toJson($config) . ';</script>'
            . '<script src="' . htmlspecialchars($loader, ENT_QUOTES) . '" defer data-aw-loader="1"></script>';
    }
}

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
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\ConsumableNonce;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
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
        // Consumed before the page is rendered: TYPO3 (since 13.4.20) decides during
        // rendering whether the policy keeps the nonce, and drops an unused one.
        $nonce = $this->consumeNonce($request);
        $response = $handler->handle($request);

        if (!str_contains($response->getHeaderLine('Content-Type'), 'text/html')) {
            return $response;
        }
        $body = (string) $response->getBody();
        $pos = stripos($body, '</head>');
        if ($pos === false) {
            return $response;
        }

        $merged = substr($body, 0, $pos) . $this->buildHtml($request, $nonce) . substr($body, $pos);

        return $response->withBody(
            GeneralUtility::makeInstance(StreamFactory::class)->createStream($merged)
        );
    }

    private function buildHtml(ServerRequestInterface $request, string $nonce): string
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

        $script = 'window.AccessibilityWidgetConfig = ' . ConfigBuilder::toJson($config) . ';';
        $this->allowByHash($request, $script);

        $nonceAttribute = $nonce === '' ? '' : ' nonce="' . htmlspecialchars($nonce, ENT_QUOTES) . '"';

        return '<script' . $nonceAttribute . '>' . $script . '</script>'
            . '<script src="' . htmlspecialchars($loader, ENT_QUOTES) . '" defer data-aw-loader="1"' . $nonceAttribute . '></script>';
    }

    /**
     * Since TYPO3 14.2 a site can allow inline scripts by hash instead of nonce
     * (csp.yaml: useNonce false, useHash true). TYPO3 builds the header after this
     * middleware and uses the hash only in that mode. TYPO3 13 has no such collection.
     */
    private function allowByHash(ServerRequestInterface $request, string $script): void
    {
        $hashes = $request->getAttribute('csp.policyBag')?->directiveHashCollection ?? null;
        $hashes?->addInlineHash(Directive::ScriptSrcElem, $script);
    }

    /**
     * The request carries a nonce only while a frontend Content Security Policy is active.
     */
    private function consumeNonce(ServerRequestInterface $request): string
    {
        $nonce = $request->getAttribute('nonce');
        if (!$nonce instanceof ConsumableNonce) {
            return '';
        }

        // Before 13.4.20 there is only consume(); since then a plain consume() no
        // longer counts as use by an inline script.
        return method_exists($nonce, 'consumeInline')
            ? $nonce->consumeInline(Directive::ScriptSrcElem)
            : $nonce->consume();
    }
}

<?php

declare(strict_types=1);

namespace BAUERGROUP\Accessibility\Middleware;

use BAUERGROUP\Accessibility\Settings;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * Moves the settings of the old extension key with the first request to the backend.
 *
 * The Admin Tools delete the settings of every inactive extension when they open. Whoever
 * opens them before "typo3 extension:setup" would lose the settings.
 */
final class TakeOverSettingsMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly Settings $settings)
    {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        try {
            $this->settings->takeOver();
        } catch (\Throwable) {
            // The file is not writable, so TYPO3 cannot delete the old settings either. They still count.
        }

        return $handler->handle($request);
    }
}

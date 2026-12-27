<?php

declare(strict_types=1);

/**
 * Registers the frontend middleware that injects window.AccessibilityWidgetConfig
 * + the loader. Placed inside content-length-headers so the recomputed length
 * reflects the injected markup, and inside csp-headers, which provides the nonce.
 *
 * Up to 3.4 the extension had another key. Both use this identifier, so that the widget
 * loads once if the old extension is still active.
 *
 * The backend middleware takes over the settings of that old key.
 */
return [
    'frontend' => [
        'bauergroup/accessibility-widget' => [
            'target' => \BAUERGROUP\Accessibility\Middleware\WidgetConfigMiddleware::class,
            'after' => [
                'typo3/cms-frontend/content-length-headers',
                'typo3/cms-frontend/csp-headers',
            ],
        ],
    ],
    'backend' => [
        'bauergroup/accessibility-take-over-settings' => [
            'target' => \BAUERGROUP\Accessibility\Middleware\TakeOverSettingsMiddleware::class,
        ],
    ],
];

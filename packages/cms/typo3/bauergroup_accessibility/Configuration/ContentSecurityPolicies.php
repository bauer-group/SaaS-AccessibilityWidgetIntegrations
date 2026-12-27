<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Mutation;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationCollection;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\MutationMode;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Scope;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\UriValue;
use TYPO3\CMS\Core\Type\Map;

/**
 * Allows the widget CDN in the frontend policy: script-src for loader and core,
 * connect-src for the locale packs that the core fetches. Only used while a
 * frontend CSP is active. Self-hosted assets on another origin need the same two
 * entries in the site's csp.yaml.
 */
return Map::fromEntries([
    Scope::frontend(),
    new MutationCollection(
        new Mutation(MutationMode::Extend, Directive::ScriptSrc, new UriValue('https://widgets.professional-hosting.com')),
        new Mutation(MutationMode::Extend, Directive::ConnectSrc, new UriValue('https://widgets.professional-hosting.com')),
    ),
]);

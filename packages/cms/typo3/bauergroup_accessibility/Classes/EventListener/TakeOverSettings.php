<?php

declare(strict_types=1);

namespace BAUERGROUP\Accessibility\EventListener;

use BAUERGROUP\Accessibility\Settings;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Package\Event\PackageInitializationEvent;

/** Runs with "typo3 extension:setup" and when the extension is activated in the backend. */
#[AsEventListener('bauergroup-accessibility/take-over-settings')]
final class TakeOverSettings
{
    public function __construct(private readonly Settings $settings)
    {
    }

    public function __invoke(PackageInitializationEvent $event): void
    {
        if ($event->getExtensionKey() === 'bauergroup_accessibility') {
            $this->settings->takeOver();
        }
    }
}

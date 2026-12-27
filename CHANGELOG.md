# Changelog

All notable changes to this project are documented here. This file is maintained
automatically by [semantic-release](https://github.com/semantic-release/semantic-release)
on every release to `main`.

## [4.0.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v3.4.0...v4.0.0) (2026-12-27)

### ⚠ BREAKING CHANGES

* **drupal:** Drupal treats the module as a new one. Enable it, then
  uninstall the old one. The settings are taken over. Overrides in
  `settings.php` need the new name.
* **typo3:** the extension key is `bauergroup_accessibility`. Run
  `typo3 extension:setup` after the update. Without Composer, activate the
  new extension and then remove `accessibility_widget`.
* **magento:** the Magento module is called
  BAUERGROUP_AccessibilityWidget instead of BauerGroup_AccessibilityWidget.
  Delete the old folder in app/code before copying the new one, and rename
  template overrides in themes. See docs/upgrade-to-4.0.md.
* **wordpress:** WordPress treats the plugin as a new one. Install and
  activate it, then delete the older version. The settings are taken over.

### 🚀 Features

* **app-server:** moved the Shopify server into a shared app server ([0326231](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/032623129ee59d3d097cca92cb4dbdb8019f234d))
* **drupal:** added a help page and texts per language ([0956155](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/0956155ed4d3e70fc9985ed3373e4809529588ca))
* **drupal:** renamed the module to bauergroup_accessibility_widget ([6c20d19](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/6c20d19ec01261980500067d5276ef583aaaa2dd))
* **magento:** checked the number fields before saving ([184953c](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/184953cc21d674aa9ebc2c665293a69bea511797))
* **magento:** renamed the module to BAUERGROUP_AccessibilityWidget ([259dc6c](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/259dc6c24bb6b9c52741a756384106b726148f4b))
* **shopify:** hid the setup steps once the panel is switched on ([51d14e4](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/51d14e46be31a25e39a880cb269771a82822161c))
* **shopware:** added a switch for the widget per sales channel ([03fb595](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/03fb595d116a617e6042cc95f3d604885660379f))
* **shopware:** added an app for the Shopware Cloud ([5ed7726](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/5ed7726b80f1fcd7c514f9f776b0023218af0ad3))
* **site:** listed the Shopware Cloud app and TYPO3 14 ([32a0e91](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/32a0e91453a86966ede07dfaf366c2eaf3ebf873))
* **typo3:** added support for TYPO3 14 ([02b0aa3](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/02b0aa3e9cb7b8c61196a5366a00ea9e44378317))
* **typo3:** renamed the extension to bauergroup_accessibility ([97183dd](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/97183dd5ec97b89eaa9034c72f9f73bdbd0c8824))
* **wordpress:** added the pictures for the listing on WordPress.org ([c2ebd0e](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/c2ebd0eaae768d7c0a304cedef72aefb698be5a7))
* **wordpress:** removed the settings when the plugin is deleted ([a62ee64](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/a62ee64f6a01ed46e5fe9ab00e7a9d8f8cba0072))
* **wordpress:** renamed the plugin to bauergroup-accessibility-widget ([094764b](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/094764b9fc66f48d6cc79ee5a31297f9f8310638))

### 🐛 Bug Fixes

* **build:** kept LF line endings in plugin ZIPs built on Windows ([f71a594](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/f71a59465f0cef1a683a5ef19005d7e6615321e1))
* **magento:** declared the PHP versions and modules that are used ([6fa067e](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/6fa067ebf9518f567e78476ead8c568d93b98e4e))
* **magento:** kept setup:upgrade running after the new module name ([806377a](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/806377a1adafccbeb2cc8f695d8c7c8843b97c7d))
* **magento:** met the coding standard of the Marketplace ([cf7753d](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/cf7753db191bd91218202feb5ea0b737bc6b1629))
* **release:** kept old versions installable after the new folder names ([efd12cc](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/efd12cce31b6c5c96c213db3d8b806590a6b54c4))
* **release:** wrote the version into the Magento ZIP ([0e37464](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/0e374648a1a9758e71bbb1b8224a5057fc2f41a7))
* **shopify:** answered HEAD requests like GET ([ca8ccc5](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/ca8ccc5f22d2c731f2e23f3651b4c5b5c29c7527))
* **shopify:** moved the app to a domain without the word Shopify ([e2321e8](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/e2321e8db0d798589387e24c193eeead3a76b6b4))
* **shopware:** fixed cache, uninstallation and covered shop buttons ([79bab50](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/79bab50b4b3c5ec93c8b7741d75b6776ddac348e))
* **shopware:** kept the app silent where the plugin is switched off ([f8088c2](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/f8088c268d4cb54c489b8eeaa055d04d8dec8303))
* **typo3:** gave the tabs of the settings page proper names ([7cf6dac](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/7cf6dac0e5915ebfab48620478313b614509a0a8))
* **typo3:** kept the old settings after an update with Composer ([bfe8ca9](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/bfe8ca90300f9dd87928d15ce68c96ccb2459c03))
* **typo3:** kept the settings under a hash-based CSP ([9e73a3d](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/9e73a3d9eb31021ae314bedb50f0a337bb200ab2))
* **wordpress:** encoded the inline configuration with wp_json_encode ([f7dbcae](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/f7dbcae6e4dbe3f46810d2f96c3869fbad2fe142))
* **wordpress:** made number fields wide enough for the z-index ([421e854](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/421e85423be47984b76f70175b1ae5b69d511f83))
* **wordpress:** made the admin texts translatable on WordPress.org ([a447d90](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/a447d90e1f873d94600ded497a44e23f35a24742))

### 💄 UI/UX Improvements

* **wordpress:** moved the note on the missing script version ([d8c064e](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/d8c064e74d78ba2b1f0b537c1dddf65de3b9fcff))

## [3.4.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v3.3.0...v3.4.0) (2026-12-27)

### 🚀 Features

* **typo3:** changed the license of the extension to GPL ([d3963d4](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/d3963d471ee7c9462294870b0530b4f97c7f642f))

## [3.3.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v3.2.0...v3.3.0) (2026-12-27)

### 🚀 Features

* **config:** explained what "on by default" does to leveled features ([bd66ef3](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/bd66ef35af17c1b5493ac8d89056338fbc4e665b))
* **drupal,shopware:** renamed the plugins to publish them in stores ([f437e1c](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/f437e1c81f86fca8f1a563f77bf29b4ee16b11c8))
* **shopify:** added the app for the Shopify App Store ([2ccb752](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/2ccb752077aa3a12bc6830c6cb80db04192075d4))

## [3.2.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v3.1.0...v3.2.0) (2026-12-26)

### 🚀 Features

* **shopify:** made the setup possible without copying files ([261f2e8](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/261f2e814d93db500329d09a1985c14ac94ccc62))
* **wordpress:** renamed the plugin to publish it on WordPress.org ([0709c87](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/0709c8709fe3c7f98568166a8f7fe762a223c02b))

## [3.1.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v3.0.0...v3.1.0) (2026-12-26)

### 🚀 Features

* **config:** added the panel links of widget 2.1 ([c9177e7](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/c9177e7439276cf82ea7c9ad7ebf592d36534bf5))

### 🐛 Bug Fixes

* **shopware:** renamed the feature settings that blocked installation ([d88a79e](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/d88a79ecf5878440539300018758a4b8dbda7256))

## [3.0.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v2.2.0...v3.0.0) (2026-12-26)

### ⚠ BREAKING CHANGES

* **config:** All integrations load widget 2.x from /v2/.

  * If the widget supports neither the page language nor the browser
    language, it now shows English instead of German. Set fallbackLocale
    to "de" to keep German.
  * cssPath, cssIntegrity, respectReducedMotion and the cssHref prop,
    input or option are gone. CSS that styled the inside of the widget
    has no effect any more.
  * Self-hosted files must be replaced by those of one 2.x release, and a
    coreIntegrity must be updated or removed.
  * Sites that combine, inline or rename scripts must exclude the loader.
  * npm: the widget leaves the page with its component, the packages no
    longer declare window.AccessibilityWidget, and
    resetAccessibilityWidget() returns a promise and no longer reloads.
  * Nuxt: delete the old plugin copies and copy both files again.
  * Drupal, TYPO3, Shopware and Magento need their update command.

### 🚀 Features

* **config:** switched all integrations to widget 2.x ([9ff5f52](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/9ff5f521d0c4456404eb38e9971ea5e93ad6fcda))

### 🐛 Bug Fixes

* **shopware:** added the version to the plugin ZIP ([b7db2e6](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/b7db2e67999795af710b2518d285f4e90a3e06fa))

## [2.2.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v2.1.2...v2.2.0) (2026-12-26)

### 🚀 Features

* **config:** added Latvian as a widget language ([8579de2](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/8579de24cb133db84066da6da76043e36afad43b))
* **magento:** added a switch to disable the widget ([ecaa19f](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/ecaa19fe9a4077198c08d2d01a16ce651015b7b7))

### 🐛 Bug Fixes

* **angular:** fixed the component for ahead-of-time compiled apps ([ac22a45](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/ac22a45ff502116acef3789c983fee1e284196f0))
* **config:** aligned the link check with the widget ([25147a7](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/25147a7ab7c67c3da0fd5a69b7608bd2b81a3ce9))
* **drupal:** fixed stale settings and kept admin pages clean ([7fc4df6](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/7fc4df6d8614b1425edce1ee8abce52b1a3a02e8))
* **license:** shipped the license text with every package ([cd42b81](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/cd42b818c2290d8fe07b06fced4d677d303336d8))
* **magento:** made the widget work in the checkout ([e273894](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/e273894c7083c740b7a2ed54c6e6f2dd3086f78b))
* **nuxt:** corrected the install path of the plugin files ([9e1c182](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/9e1c182d03c484797334b8ccf6c28f56433872bd))
* **react:** supported server components as importers ([a821f68](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/a821f688f3c9c4f20ada11cfc52870875751e45b))
* **shopify:** kept the keyboard shortcut in the classic snippet ([b824a34](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/b824a343112ffe7f3a52a08fa25e5e5b68ae042a))
* **shopify:** made the block installable in a theme ([56385c8](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/56385c83f6eb5f429cc3adf87fc3c22159111873))
* **svelte:** fixed the package entry for JavaScript consumers ([73b94de](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/73b94de00665d6c2cb1bea20fe6e269c41d96824))
* **typo3:** supported the frontend content security policy ([f0ab1a6](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/f0ab1a69b6eaa199a1b6490505fbb686ea730e45))
* **wordpress:** corrected the update source and documented its purpose ([3a1ae3b](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/3a1ae3b9dbf95d421f8e91580c984027685e2eab))

### ♻️ Code Refactoring

* **config:** moved the PHP config assembly into one class ([2d90322](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/2d903220b3b7c69077374bc342bd19f5c02b6748))

### 🔧 Maintenance

* **ci:** bump actions/setup-node from 6 to 7 ([#3](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/3)) ([00f7b63](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/00f7b63b89089d1558a83d204c55fe65c477372b))
* **ci:** ignored major updates of @types/node ([d908b2f](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/d908b2f19a20b83b5eba2aae9a236b216d0ce9e1))
* **deps:** added glob and minimatch overrides for advisories ([83f902b](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/83f902ba9e2b1cc6d1f91e4427d5ea561c25342d))
* **deps:** bump @angular/common from 20.3.34 to 22.3.4 ([#21](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/21)) ([51516d8](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/51516d8dfa5b527988da76b1d6a19edee7ac803e))
* **deps:** bump @angular/core from 20.3.33 to 22.3.3 ([#23](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/23)) ([9d88bee](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/9d88bee247d8e72abc26d989f5933a7ed9a26c42))
* **deps:** bump @eslint/js from 9.39.4 to 9.39.5 ([#18](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/18)) ([49ed8fd](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/49ed8fdea143abe6ae9d7eb77145f76a81c74f58))
* **deps:** bump eslint from 9.39.4 to 10.17.0 ([#25](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/25)) ([0f4bcd8](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/0f4bcd8919b4293398c0e418484ca7b171e86b94))
* **deps:** bump globals from 15.15.0 to 17.15.0 ([#24](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/24)) ([1e80013](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/1e800131c94e0888939590859e720b45fb9e8bd7))
* **deps:** bump next from 15.5.29 to 16.5.3 ([#27](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/27)) ([4a0ab6b](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/4a0ab6ba2cd50e8fa23aea122379fe32c31a061d))
* **deps:** bump the npm-minor-and-patch group with 13 updates ([#17](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/17)) ([4d4f95b](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/4d4f95b7d2e8a37e2aed046440ecd0c35fc65d4f))
* **deps:** bump the npm-minor-and-patch group with 4 updates ([#26](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/26)) ([dd5a05e](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/dd5a05edaa7ddca774449ca2caf4015cc5c45ea1))
* **deps:** bump vitest from 4.1.11 to 5.1.2 ([#19](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/19)) ([079ed26](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/079ed26b8ee7cb431bc88cc1de30b9c1bae260a8))
* **deps:** updated cross-spawn to 7.1.2 ([3c9f67f](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/3c9f67f7420e79ae41c8f799bd919296e4cfc4fe))
* **deps:** updated happy-dom and lifted vulnerable transitive packages ([bc02462](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/bc024622fc9a8aab00e280be03525e05325a798c))
* **deps:** updated tar to 7.5.24 ([84f6917](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/84f6917f20ee5f70521c7037d17692443470bc63))

## [2.1.2](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v2.1.1...v2.1.2) (2026-10-11)

### 🐛 Bug Fixes

* **deps:** updated http-cache-semantics to 4.3.0 ([c47b846](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/c47b846f821bdadc29a41d6fa37a07547266a2f4))

## [2.1.1](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v2.1.0...v2.1.1) (2026-10-10)

### 🐛 Bug Fixes

* **ci:** added the missing permissions block ([f665c12](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/f665c12dca9ad206c902134d0ec3b92d11c0c947))
* **deps:** remediated all open Dependabot security alerts ([41ca3a4](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/41ca3a4c647bdd65212bc203df4c58fb023cd90d))

### 🔧 Maintenance

* **ci:** removed issue AI summary workflow ([061f2d3](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/061f2d333a2031a06d00a7763db79b6f89f17828)), references [bauer-group/automation-templates#105](https://github.com/bauer-group/automation-templates/issues/105)
* **ci:** removed redundant teams notification ([800bb5b](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/800bb5bb057ca3f3b3c5bae0d8b5933ac36f55ac))
* **codeowners:** reassigned ownership to core team [skip ci] ([afc681a](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/afc681adfd2bb8d04b64aee7792ba7334f23de2e))

## [2.1.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v2.0.1...v2.1.0) (2026-06-22)

### 🚀 Features

* **js:** exposed the full widget imperative API ([300c6d0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/300c6d0dec23ef6ddc5bf3af8eff53b0821e224b))

## [2.0.1](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v2.0.0...v2.0.1) (2026-06-22)

### ♻️ Refactoring

* **config:** sourced JS wrapper CDN defaults from the schema ([2d12934](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/2d12934458edfcf54e20f079b5578540955427a1))

## [2.0.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v1.1.1...v2.0.0) (2026-06-22)

### ⚠ BREAKING CHANGES

* **config:** admin setting keys were unified to the runtime camelCase
names (primary_color -> primaryColor, cdn_base/asset_base -> assetBase);
Magento config paths moved to accessibility_widget/<group>/<key> and
etc/frontend/default.xml was replaced by etc/config.xml; TYPO3 settings moved
from TypoScript constants to Extension Configuration; Shopware now requires
shopware/storefront. Existing installs must re-enter their settings.

Signed-off-by: Karl Bauer <karl.bauer@bauer-group.com>

### 🚀 Features

* **config:** added schema-driven full config parity ([8c1c283](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/8c1c283c1e11f487f8ab6b280e67c863c228a225))

### 🐛 Bug Fixes

* **site:** adopted real brand mark, favicon and colours from core ([efd8af8](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/efd8af88bd293d8eb2190c368868e307e006b916)), closes [#0058a3](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/issues/0058a3)

## [1.1.1](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v1.1.0...v1.1.1) (2026-06-21)

### 🐛 Bug Fixes

* **site:** reworked directory per review feedback ([f91fcba](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/f91fcbad34d7b4334ee10a4889b6121477a07e4b))

## [1.1.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v1.0.0...v1.1.0) (2026-06-21)

### 🚀 Features

* **site:** added GitHub Pages integrations directory ([eb49499](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/eb49499caca650b69f26a41ceafd8abcf5d89994))

## [1.0.0](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/compare/v0.0.0...v1.0.0) (2026-06-21)

### ⚠ BREAKING CHANGES

* **workspace:** Integration-Pakete müssen ab jetzt eigenständig
installiert werden (cd integrations/js/<name> && pnpm install). Konsumenten
aus dem Registry sind nicht betroffen — @bauer-group/accessibility-widget
wird über Caret-Version referenziert statt workspace:*.
* **naming:** renamed all BFSG identifiers to AccessibilityWidget

### 🚀 Features

* add initial configuration files for GitHub workflows and CODEOWNERS ([48f1478](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/48f1478402321430a17ef98c8d4f00fff6b56972))
* **cdn:** added R2 hosting and release pipeline ([0d614b1](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/0d614b1f6e73e4b9986ab5e5349dc6b0c3587a4e))
* **embed:** defaulted all integrations to the CDN v1 tag ([58f44b6](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/58f44b6492ee87f066542f28d419a67f7ea8d3b7))
* **monorepo:** scaffolded accessibility widget repository ([2324c49](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/2324c498140bd56354511d8e53cdd6af9868b7ba))

### 🐛 Bug Fixes

* **ci:** made cold builds robust (build before typecheck, clean drops tsbuildinfo) ([e7bac3f](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/e7bac3f87b8a9b5ad78485880d91162a12258748))
* corrected stale MIT license notices to AGPL ([dc1d73a](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/dc1d73a6864aa65f4293d343b2e90329def34580))
* **integrations:** completed BFSG→AccessibilityWidget rename ([4360e37](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/4360e379c1cba84408630bbd9490c1ff7fc20606))
* updated author email format across multiple package and composer files ([d903a5a](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/d903a5a5daab58de82d46a7d49800113fe650ade))

### ⏪ Reverts

* kept the SaaS-AccessibilityWidget repo URL ([dd488e4](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/dd488e4fa24937f2c3a944de23863d8b71687fc1))

### ♻️ Refactoring

* **monorepo:** decoupled integrations from core dev/release path ([ffcd5d7](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/ffcd5d7c6e733cd73189c9d9f293720334866719))
* **naming:** renamed all BFSG identifiers to AccessibilityWidget ([e7844e7](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/e7844e745bb658c083dde00f669d3bca60d1f64f))
* **naming:** renamed npm packages bfsg-widget to accessibility-widget ([af94d37](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/af94d372bb664a715fb4f7d3276b6cc4d3409cd3))
* **structure:** consolidated integrations under packages/ ([6323a51](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/6323a51bfda4201f9448c7b5a954176479001cbc))
* **workspace:** detached integrations from pnpm workspace ([a0de352](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/commit/a0de3523dd59cf8152e0a6e47e76c4c1d51cad4f))

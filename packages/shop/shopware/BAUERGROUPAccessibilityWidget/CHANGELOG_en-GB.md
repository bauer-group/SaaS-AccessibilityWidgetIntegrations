# Changelog

## Unreleased

- New setting “Show the widget”: switches the widget off, also for single sales channels. After the update it stays on.
- The options of “Position” and “Font size method” now have readable names. Your choice is kept.
- Changed settings show up in the shop at once, also in cached pages.
- The button no longer covers buttons of the cookie notice and Shopware's “back to top” button.
- If you uninstall the plugin and delete its data, none of its settings stay in the shop.

## 3.4.0

- No changes to this plugin; the version matches the other integrations.

## 3.3.0

- The plugin is now called BAUERGROUPAccessibilityWidget, the name it gets in the Shopware Store. Shopware treats it as a new plugin: install it, then uninstall the old one. The settings are taken over.
- Font size, line height, letter spacing, contrast and saturation now take effect when set to “On by default”. Until now this setting had almost no effect. Please check whether you want these features on for every new visitor.

## 3.1.0

- Fixed: Shopware refused to install versions 2.0.0 to 3.0.0, because the names of the feature settings contained an underscore.
- Three new optional links in the widget panel: report a barrier, easy read and sign language. They lead to pages of your own.
- If you host the widget files yourself, the links need widget 2.1 or later.

## 3.0.0

- Loads widget 2.x, whose look is independent of the theme's CSS.
- Four more features and ten more languages of the widget can be set in the plugin.
- New options: fallback language (default English, formerly German) and font size method.
- The default keyboard shortcut is now alt+shift+k. A stored ctrl+alt+a is changed once; custom shortcuts stay.
- Removed: stylesheet URL, stylesheet SRI hash and "Respect reduced motion" (the widget always does).
- If you host the widget files yourself, replace them with a 2.x release and update or empty the core SRI hash.

## 2.2.0

- Added Latvian as a widget language.
- Links accept only targets that the widget shows: http, https, mailto and paths on the same site.

## 2.0.0

- All widget options can be set in the plugin configuration, in English and German.

## 1.0.0

- Initial release: loads the BAUER GROUP Accessibility Widget from the CDN (v1 tag), always current.
- Configurable position, locale and primary color; optional custom asset base URL.

=== BAUER GROUP Accessibility Widget ===
Contributors: bauergroup
Tags: accessibility, a11y, bfsg, wcag, barrierefreiheit
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 3.4.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Accessibility panel for your visitors: text size, contrast, read aloud and more. 39 languages, no cookies, no tracking.

== Description ==

Adds a button to your website that opens a panel with accessibility settings. Visitors adapt the page to their needs; their choice stays in their own browser.

What sets it apart:

* Free with all features: no account, no key, no paid version of the plugin.
* No cookies, no tracking, no usage statistics.
* Light: a page loads one script of about 10 KB. The rest follows when a visitor opens the panel.
* You decide about each of the 19 features: leave it to the visitor, switch it on for everyone or remove it from the panel.
* The panel can link to your own accessibility statement, feedback page, easy read page and sign language page.
* The source code is public, and you can host the files yourself.

Features:

* Text size, line height, letter spacing, text spacing, left-aligned text
* Contrast (normal, high, dark, inverted), grayscale, saturation
* Readable font, highlighted links, big cursor, thick focus ring
* Reading mask, reading guide, paused animations, hidden images
* Read aloud (Web Speech API of the browser)
* Structure navigation

The settings page is available in English and German. The panel speaks 39 languages: de, en, fr, es, it, pl, tr, ar, zh, hi, pt, bn, ru, ja, ko, vi, fa, ur, th, id, he, nl, sv, cs, el, hu, ro, uk, lv, bg, hr, da, et, fi, ga, lt, mt, sk, sl.

The widget assists visitors. It does not repair your website, and no plugin can make a website compliant with laws or standards such as BFSG, ADA, EN 301 549 or WCAG.

== External services ==

This plugin embeds the Accessibility Widget, a service that BAUER GROUP hosts and keeps up to date. The same service also works on other systems, such as TYPO3, Drupal and Shopify. It is free and needs no account. The widget itself is not part of the plugin: the visitor's browser loads it from `widgets.professional-hosting.com`, a CDN served via Cloudflare.

* When: on every public page the browser loads the loader script. It loads the rest of the widget when the visitor opens the panel, or right after the page if the visitor has saved settings or you enable the reading mask, the reading guide or paused animations by default.
* What is sent: what every web request contains, such as the IP address, the time, the requested file and the user agent. The widget sends no other data to us and sets no cookies. The visitor's settings stay in the local storage of the browser.
* Read aloud: the browser itself speaks the text. If the device has no voice for the language of the page, the browser may use an online voice and send the text to its own vendor.
* "Powered by": the panel shows a small line with a link to the provider of the service. You can hide it under Settings → Accessibility Widget → Behavior.
* To avoid these requests, host the widget files yourself and enter their address under Settings → Accessibility Widget → Advanced.

Links: [the service](https://accessibility.widget.professional-hosting.com), [its readable source code](https://github.com/bauer-group/SaaS-AccessibilityWidget). The service is provided by BAUER GROUP: [licence and terms](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/LICENSING.md), [privacy](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/privacy.md).

== Installation ==

1. In WordPress, open the Plugins page, add this plugin and activate it. The widget appears on the website immediately.
2. Change the options under Settings → Accessibility Widget.

== Frequently Asked Questions ==

= Does this make my website compliant? =

No. The widget helps visitors to adapt a page. Whether a website meets BFSG, ADA, EN 301 549 or WCAG depends on its own code and content.

= The button shows, but the panel does not open. What can I do? =

A caching or optimization plugin (WP Rocket, Autoptimize, LiteSpeed Cache and others) probably combines, renames or delays the scripts. Exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` there.

= Do I need a cookie banner or a privacy note? =

The widget sets no cookies. The visitor's browser does load files from our CDN, which transmits the IP address, so mention it in your privacy policy. The [privacy page](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/privacy.md) describes the details and has a sample text in German. This is not legal advice.

= Can I host the files myself? =

Yes. Copy the loader, the core and the `i18n` folder of one 2.x release to your server and enter the folder's address under Settings → Accessibility Widget → Advanced.

= Can I hide the "Powered by" line? =

Yes, under Settings → Accessibility Widget → Behavior.

= What happens to my settings when I delete the plugin? =

They are deleted, too. Deactivating or updating the plugin keeps them.

== Screenshots ==

1. The panel opened on a website.
2. The same page with high contrast and larger text.
3. Settings: position, color and language of the button and the panel.
4. Settings: leave each feature to the visitor, switch it on or off, or remove it.

== Changelog ==

= Unreleased =
* The plugin has a new folder, "bauergroup-accessibility-widget". WordPress therefore treats it as another plugin: install and activate it, then delete the older version. The settings are taken over.
* Deleting the plugin now also deletes its settings. Updating and deactivating keep them.
* All texts of the settings page can be translated on translate.wordpress.org.
* The field for the z-index shows the whole number.

= 3.4.0 =
* No changes for WordPress.

= 3.3.0 =
* Font size, line height, letter spacing, contrast and saturation now take effect when set to "On by default". Until now this setting had almost no effect. Please check whether you want these features on for every new visitor.

= 3.2.0 =
* The plugin is now called "BAUER GROUP Accessibility Widget" and has its own folder. It takes over the settings of the old plugin "Accessibility Widget" (2.0 or later), which you can then delete.

= 3.1.0 =
* Three new optional links in the widget's panel: report a barrier, easy read and sign language. They lead to pages of your own.
* If you host the widget files yourself, the links need widget 2.1 or later.

= 3.0.0 =
* Loads widget 2.x, whose look is independent of the theme's CSS.
* Four more features and ten more languages of the widget can be set in the plugin.
* New options: fallback language (default English, formerly German) and font size method.
* The default keyboard shortcut is now alt+shift+k. A stored ctrl+alt+a is changed once; custom shortcuts stay.
* Removed: stylesheet URL, stylesheet SRI hash and "Respect reduced motion" (the widget always does).

== Upgrade Notice ==

= Unreleased =
New folder: install and activate this plugin, then delete the older version. The settings are taken over.

= 3.3.0 =
Font size, line height, letter spacing, contrast and saturation now take effect when set to "On by default". Please check whether you want them on for every new visitor.

= 3.2.0 =
New name and folder: install and activate this plugin, then delete the old plugin "Accessibility Widget". The settings are taken over.

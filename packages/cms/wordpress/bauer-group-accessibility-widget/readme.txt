=== BAUER GROUP Accessibility Widget ===
Contributors: bauergroup
Tags: accessibility, a11y, bfsg, wcag, barrierefreiheit
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 3.3.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Accessibility panel for your visitors: text size, contrast, read aloud and more. 39 languages, no cookies, no tracking.

== Description ==

Adds a button to your website that opens a panel with accessibility settings. Visitors adapt the page to their needs; their choice stays in their own browser. The widget is an aid for the German Accessibility Strengthening Act (BFSG), EN 301 549 and WCAG 2.2 AA. It does not replace an accessible website.

Features:

* Text size, line height, letter spacing, text spacing, left-aligned text
* Contrast (normal, high, dark, inverted), grayscale, saturation
* Readable font, highlighted links, big cursor, thick focus ring
* Reading mask, reading guide, paused animations, hidden images
* Read aloud (Web Speech API of the browser)
* Structure navigation
* Optional links to your accessibility statement, feedback, easy read and sign language pages

The settings page is available in English and German. The panel speaks 39 languages: de, en, fr, es, it, pl, tr, ar, zh, hi, pt, bn, ru, ja, ko, vi, fa, ur, th, id, he, nl, sv, cs, el, hu, ro, uk, lv, bg, hr, da, et, fi, ga, lt, mt, sk, sl.

== External services ==

This plugin embeds the Accessibility Widget, a service that BAUER GROUP hosts and keeps up to date. The widget itself is not part of the plugin: the visitor's browser loads it from `widgets.professional-hosting.com`, a CDN served via Cloudflare.

* When: on every public page the browser loads the loader script. It loads the rest of the widget when the visitor opens the panel, or right after the page if the visitor has saved settings or you enable the reading mask, the reading guide or paused animations by default.
* What is sent: what every web request contains, such as the IP address, the time, the requested file and the user agent. The widget sends no other data to us and sets no cookies. The visitor's settings stay in the local storage of the browser.
* Read aloud: the browser itself speaks the text. If the device has no voice for the language of the page, the browser may use an online voice and send the text to its own vendor.
* To avoid these requests, host the widget files yourself and enter their address under Settings → Accessibility Widget → Advanced.

The service is provided by BAUER GROUP: [licence and terms](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/LICENSING.md), [privacy](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/privacy.md).

== Installation ==

1. In WordPress, open Plugins → Add New → Upload Plugin and choose the ZIP file.
2. Activate the plugin. The widget appears on the website immediately.
3. Change the options under Settings → Accessibility Widget.

== Changelog ==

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

= 3.3.0 =
Font size, line height, letter spacing, contrast and saturation now take effect when set to "On by default". Please check whether you want them on for every new visitor.

= 3.2.0 =
New name and folder: install and activate this plugin, then delete the old plugin "Accessibility Widget". The settings are taken over.

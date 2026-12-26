=== Accessibility Widget ===
Contributors: bauergroup
Tags: accessibility, a11y, bfsg, wcag, barrierefreiheit
Requires at least: 6.5
Tested up to: 7.0
Requires PHP: 8.1
Stable tag: 3.1.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Lazy-loading Accessibility-Widget nach BFSG / EN 301 549 / WCAG 2.2 AA. Loader ~8,5 KB gzip, Core ~24 KB gzip, 39 Sprachen.

== Description ==

BAUER GROUP Accessibility Widget — Hilfsmittel für das Barrierefreiheitsstärkungsgesetz (BFSG), EN 301 549 und WCAG 2.2 AA. Kein Tracking, kein Cookie, kein DOM-Override.

Features:
* Schriftgröße, Zeilenhöhe, Buchstabenabstand, Textabstände, linksbündiger Text
* Kontrast (normal, hoch, dunkel, invertiert), Graustufen, Sättigung
* Lesefreundliche Schrift, hervorgehobene Links, großer Mauszeiger, Fokus-Umrandung
* Lesemaske, Leselineal, Animationen pausieren, Bilder ausblenden
* Vorlesefunktion (Web Speech API)
* Struktur-Navigation

39 Sprachen: de, en, fr, es, it, pl, tr, ar, zh, hi, pt, bn, ru, ja, ko, vi, fa, ur, th, id, he, nl, sv, cs, el, hu, ro, uk, lv, bg, hr, da, et, fi, ga, lt, mt, sk, sl.

== Installation ==

1. Plugin-Ordner `accessibility-widget/` in `wp-content/plugins/` hochladen.
2. Plugin aktivieren.
3. Unter "Einstellungen → Accessibility Widget" konfigurieren.

== Changelog ==

= 3.1.0 =
* Drei neue optionale Links im Panel des Widgets: Barriere melden, Leichte Sprache und Gebärdensprache. Sie führen zu Ihren eigenen Seiten.
* Wer die Widget-Dateien selbst hostet, braucht für die Links Widget 2.1 oder neuer.

= 3.0.0 =
* Lädt Widget 2.x, dessen Darstellung unabhängig vom CSS des Themes ist.
* Vier weitere Funktionen und zehn weitere Sprachen des Widgets sind im Plugin einstellbar.
* Neue Optionen: Ersatzsprache (Standard Englisch, bisher Deutsch) und Methode der Schriftvergrößerung.
* Das Standard-Tastenkürzel ist jetzt alt+shift+k. Ein gespeichertes ctrl+alt+a wird einmalig umgestellt; eigene Tastenkürzel bleiben.
* Entfernt: Stylesheet-URL, Stylesheet-SRI-Hash und "Reduzierte Bewegung beachten" (das tut das Widget immer).

== Upgrade Notice ==

= 3.0.0 =
Wer die Widget-Dateien selbst hostet, muss sie durch ein 2.x-Release ersetzen und den Core-SRI-Hash anpassen oder leeren. Optimierungs-Plugins müssen den Loader jetzt ausnehmen, siehe README.

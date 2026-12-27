# BAUER GROUP Accessibility Widget für Drupal

Dieses Modul für Drupal 10 bis 12 zeigt auf jeder öffentlichen Seite eine Schaltfläche. Sie öffnet ein Panel, in dem Besucher die Seite an ihre Bedürfnisse anpassen: Schriftgröße, Kontrast, Abstände, eine lesefreundliche Schrift, ein Leselineal, Vorlesen und mehr. Das Widget ist ein Dienst der BAUER GROUP; das Modul bindet es ein und bringt eine Einstellungsseite auf Deutsch und Englisch mit.

Das Widget hilft Besuchern. Es macht eine Website nicht von allein konform zu WCAG, EN 301 549 oder einem Gesetz.

Die englische Fassung ist die [README des Moduls](./bauergroup_accessibility_widget/README.md).

## Voraussetzungen

Das Modul braucht nur den Drupal-Core.

Die Browser der Besucher laden ein Skript von `widgets.professional-hosting.com`. Dieser Server sieht dabei ihre IP-Adresse. Das Widget ist nicht Teil des Moduls und hat eine eigene Lizenz (AGPL-3.0-only oder kommerziell). Die Dateien des Widgets lassen sich auch selbst hosten.

## Installation

1. `drupal-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen und den Ordner `bauergroup_accessibility_widget` nach `web/modules/custom` entpacken.
2. Das Modul unter **Erweitern** aktivieren oder mit `drush en bauergroup_accessibility_widget`.

Sobald das Modul auf Drupal.org steht, geht es auch mit Composer: `composer require drupal/bauergroup_accessibility_widget`.

## Einstellungen

Die Schaltfläche erscheint nach dem Aktivieren auf allen öffentlichen Seiten, nicht in der Verwaltung.

1. **Konfiguration → Benutzeroberfläche → BAUER GROUP Accessibility Widget** öffnen. Nötig ist die Berechtigung „Website-Konfiguration verwalten“.
2. Farbe, Position und Sprache der Schaltfläche wählen.
3. Unter **Inhalt** die Barrierefreiheitserklärung und die Kontaktseite verlinken.
4. Unter **Funktionen** einzelne Funktionen ein- oder ausschalten oder ausblenden.
5. Speichern.

Das Panel enthält einen Link zum Anbieter. Er lässt sich unter **Verhalten** mit **„Powered by“ ausblenden** abschalten.

Mehrsprachige Websites aktivieren das Core-Modul „Configuration Translation“. Die Einstellungsseite hat dann einen Reiter, in dem sich Schaltflächen-Beschriftung, Haftungsausschluss und Links je Sprache übersetzen lassen.

Alle Optionen: [Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md).

### Deutsche Texte

Die deutschen Texte sind im Modul enthalten und brauchen keinen Download von localize.drupal.org. Eigene Übersetzungen unter **Konfiguration → Regionales und Sprache → Benutzeroberfläche übersetzen** haben Vorrang.

## Fehlersuche

Erscheint die Schaltfläche, aber das Panel öffnet sich nicht, fasst vielleicht ein Modul oder ein CDN Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie. Dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse.

Sendet die Website eine Content Security Policy, helfen die [CSP-Rezepte](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/csp.md) des Widgets.

## Aktualisieren

Nach jeder Aktualisierung des Moduls die Datenbank-Aktualisierungen ausführen, mit `drush updatedb` oder unter `/update.php`.

### Umstieg von 3.4 oder älter

Das Modul hieß in 3.3 und 3.4 `bg_accessibility_widget`, davor `accessibility_widget`. Drupal behandelt es deshalb als neues Modul:

1. Das neue Modul installieren und aktivieren, solange das alte noch aktiv ist. Es übernimmt die Einstellungen.
2. Das alte Modul deinstallieren (zum Beispiel `drush pm:uninstall bg_accessibility_widget`) und seinen Ordner löschen. Solange es aktiv ist, lädt es weiter das Widget, und das neue bleibt still.

Exportiert die Website ihre Konfiguration, danach erneut exportieren (`drush config:export`). Overrides in `settings.php` brauchen den neuen Namen `bauergroup_accessibility_widget.settings`.

**Wird die Website aus Git bereitgestellt, sind zwei Bereitstellungen nötig**, weil Drupal abbricht, wenn der Ordner eines aktiven Moduls fehlt. Die erste enthält beide Ordner und den neuen Export. Erst die zweite löscht den alten Ordner.

Beim Umstieg von 2.x oder älter müssen auch selbst gehostete Widget-Dateien ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

## Lizenz

GPL-2.0-or-later · © 2026 BAUER GROUP. Das zur Laufzeit geladene Widget ist separat lizenziert.

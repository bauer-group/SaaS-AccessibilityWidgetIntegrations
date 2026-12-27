# Änderungsverlauf

## Unreleased

- Neue Einstellung „Widget anzeigen“: schaltet das Widget aus, auch für einzelne Verkaufskanäle. Nach dem Update bleibt es eingeschaltet.
- Die Optionen von „Position“ und „Methode der Schriftvergrößerung“ haben jetzt verständliche Namen. Ihre Auswahl bleibt erhalten.
- Geänderte Einstellungen erscheinen sofort im Shop, auch auf zwischengespeicherten Seiten.
- Die Schaltfläche verdeckt keine Schaltflächen des Cookie-Hinweises und des Shopware-Knopfs „Zurück zum Seitenanfang“ mehr.
- Wird das Plugin samt Daten deinstalliert, bleibt keine seiner Einstellungen im Shop zurück.

## 3.4.0

- Keine Änderungen an diesem Plugin; die Version entspricht der der anderen Integrationen.

## 3.3.0

- Das Plugin heißt jetzt BAUERGROUPAccessibilityWidget, wie im Shopware Store. Shopware behandelt es als neues Plugin: installieren, dann das alte deinstallieren. Die Einstellungen werden übernommen.
- Schriftgröße, Zeilenhöhe, Buchstabenabstand, Kontrast und Sättigung wirken jetzt, wenn sie auf „Standardmäßig an“ stehen. Bisher blieb diese Einstellung fast ohne Wirkung. Bitte prüfen Sie, ob Sie diese Funktionen für alle neuen Besucher einschalten möchten.

## 3.1.0

- Behoben: Shopware lehnte die Installation der Versionen 2.0.0 bis 3.0.0 ab, weil die Namen der Funktions-Einstellungen einen Unterstrich enthielten.
- Drei neue optionale Links im Panel des Widgets: Barriere melden, Leichte Sprache und Gebärdensprache. Sie führen zu Ihren eigenen Seiten.
- Wer die Widget-Dateien selbst hostet, braucht für die Links Widget 2.1 oder neuer.

## 3.0.0

- Lädt Widget 2.x, dessen Darstellung unabhängig vom CSS des Themes ist.
- Vier weitere Funktionen und zehn weitere Sprachen des Widgets sind im Plugin einstellbar.
- Neue Optionen: Ersatzsprache (Standard Englisch, bisher Deutsch) und Methode der Schriftvergrößerung.
- Das Standard-Tastenkürzel ist jetzt alt+shift+k. Ein gespeichertes ctrl+alt+a wird einmalig umgestellt; eigene Tastenkürzel bleiben.
- Entfernt: Stylesheet-URL, Stylesheet-SRI-Hash und „Reduzierte Bewegung beachten“ (das tut das Widget immer).
- Wer die Widget-Dateien selbst hostet, ersetzt sie durch ein 2.x-Release und passt den Core-SRI-Hash an oder leert ihn.

## 2.2.0

- Lettisch als Widget-Sprache ergänzt.
- Links akzeptieren nur noch Ziele, die das Widget auch anzeigt: http, https, mailto und Pfade auf derselben Website.

## 2.0.0

- Alle Widget-Optionen sind in der Plugin-Konfiguration einstellbar, auf Deutsch und Englisch.

## 1.0.0

- Erstveröffentlichung: lädt das BAUER GROUP Accessibility Widget vom CDN (v1-Tag), immer aktuell.
- Konfigurierbare Position, Sprache und Primärfarbe; optionale eigene Asset-Basis-URL.

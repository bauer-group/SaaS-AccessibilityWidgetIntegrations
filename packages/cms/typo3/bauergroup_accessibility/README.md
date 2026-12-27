# BAUER GROUP Accessibility Widget — TYPO3 extension

<a id="english"></a>

> Adds a button with 19 accessibility functions (font size, contrast, read aloud and more) to every page. For TYPO3 13.4 and 14.3, PHP 8.2 to 8.5.

The widget is an aid for the German Accessibility Strengthening Act (BFSG), EN 301 549 and WCAG 2.2 AA. It does not replace an accessible website. The script comes from a hosted service, see [External service](#external-service).

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation via Composer

The extension is **not on Packagist** (public Packagist can't host subdirectory packages from a monorepo). It ships from a small static Composer repository, so add that once, then require as usual:

```bash
# 1. Register the BAUER GROUP Composer repository (one-time, per project)
composer config repositories.bauer-group-accessibility composer \
  https://accessibility-integration.widget.professional-hosting.com/composer

# 2. Require the extension (resolves from the matching release tag)
composer require bauer-group/accessibility-widget-typo3

# 3. Run the extension setup
vendor/bin/typo3 extension:setup
```

Composer-installed extensions are active automatically — **nothing else to wire up**. There is no static TypoScript template to include and **no assets to host**: the widget loads from the BAUER GROUP CDN (floating `v2` path) and a PSR-15 middleware injects the config + loader into every page automatically.

## Installation without Composer

1. Download `bauergroup_accessibility_<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest). Keep the file name: TYPO3 reads the extension key from it.
2. Open the Extensions module (TYPO3 14: **System → Extensions**, TYPO3 13: **Admin Tools → Extensions**), choose **Upload Extension** and select the file. For an update, also tick **Overwrite**. The settings are kept.

If TYPO3 answers "Extension bauergroup_accessibility is not available", it is the first extension in the folder `typo3conf/ext`, which the upload cannot handle. In this case, unpack the ZIP into `typo3conf/ext/bauergroup_accessibility` and activate the extension in the module.

## Configuration

**System → Settings → Extension Configuration → `bauergroup_accessibility`** (TYPO3 13: **Admin Tools → Settings**). Every option is exposed, grouped (**Appearance / Behavior / Content / Features / Advanced**) with English labels (TYPO3 always shows this page in English) — position, offset, colour, locale, the 19 accessibility features (two comma-separated lists), behaviour, the panel links (accessibility statement, feedback, easy read, sign language) and advanced self-hosting. The panel ends with a small "Powered by" link, which you can turn off under **Behavior**. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## External service

This extension embeds the Accessibility Widget, a service that BAUER GROUP hosts and keeps up to date. The widget itself is not part of the extension: the visitor's browser loads it from `widgets.professional-hosting.com`, a CDN served via Cloudflare.

- **When:** on every page the browser loads the loader script. It loads the rest of the widget when the visitor opens the panel, or right after the page if the visitor has saved settings or you enable the reading mask, the reading guide or paused animations by default.
- **What is sent:** what every web request contains, such as the IP address, the time, the requested file and the user agent. The widget sends no other data to us and sets no cookies. The visitor's settings stay in the local storage of the browser.
- **Read aloud:** the browser itself speaks the text. If the device has no voice for the language of the page, the browser may use an online voice and send the text to its own vendor.
- **To avoid these requests,** host the widget files yourself and enter their address in the group **Advanced** of the settings.

The service is provided by BAUER GROUP: [licence and terms](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/LICENSING.md), [privacy](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/privacy.md).

## Content Security Policy

If the frontend policy of TYPO3 is active, the extension adds the CDN to it and marks its scripts with the nonce of TYPO3, or with a hash if the site uses hashes (`useNonce: false`, `useHash: true`, TYPO3 14). There is nothing to configure. If you host the widget files on another domain, add that domain to `script-src` and `connect-src` in the `csp.yaml` of the site.

## JavaScript optimizers

If an extension or a CDN combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Upgrading from 3.4 or older

The extension key is now `bauergroup_accessibility` instead of `accessibility_widget`; the Composer package keeps its name.

- **With Composer:** run `composer require bauer-group/accessibility-widget-typo3:^4.0`, then `vendor/bin/typo3 extension:setup`. This moves your settings to the new key in `config/system/settings.php`. If that file is in Git, commit the change. Run the second command directly after the first: until then the old settings stay in effect, but TYPO3 deletes settings of a removed extension on some occasions.
- **Without Composer:** upload and activate the new ZIP as described above, then deactivate and remove the old extension `accessibility_widget`. The settings are taken over when the new one is activated.

## Upgrading from 2.x

In addition to the steps above, run the upgrade wizard: `vendor/bin/typo3 upgrade:run accessibilityWidgetDefaultShortcut`, or **System → Upgrade → Upgrade Wizard** (TYPO3 13: **Admin Tools → Upgrade**). Self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

GPL-2.0-or-later · © 2026 BAUER GROUP — like TYPO3 itself; versions of this extension up to 3.3.0 are MIT. The widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Fügt jeder Seite eine Schaltfläche mit 19 Barrierefreiheits-Funktionen hinzu (Schriftgröße, Kontrast, Vorlesen und mehr). Für TYPO3 13.4 und 14.3, PHP 8.2 bis 8.5.

Das Widget ist ein Hilfsmittel im Rahmen von BFSG, EN 301 549 und WCAG 2.2 AA. Es ersetzt keine barrierefreie Website. Das Skript kommt von einem gehosteten Dienst, siehe [Externer Dienst](#externer-dienst).

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation per Composer

Die Extension ist **nicht auf Packagist** (öffentliches Packagist kann keine Unterordner-Pakete aus einem Monorepo hosten). Sie kommt aus einem kleinen statischen Composer-Repository — dieses einmal hinzufügen, dann wie gewohnt installieren:

```bash
# 1. BAUER GROUP Composer-Repository registrieren (einmalig je Projekt)
composer config repositories.bauer-group-accessibility composer \
  https://accessibility-integration.widget.professional-hosting.com/composer

# 2. Extension installieren (löst über das passende Release-Tag auf)
composer require bauer-group/accessibility-widget-typo3

# 3. Extension-Setup ausführen
vendor/bin/typo3 extension:setup
```

Per Composer installierte Extensions sind automatisch aktiv — **mehr ist nicht nötig**. Es gibt kein statisches TypoScript-Template einzubinden und **keine Assets zu hosten**: Das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad), und eine PSR-15-Middleware injiziert Config + Loader automatisch in jede Seite.

### Installation ohne Composer

1. `bauergroup_accessibility_<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen. Den Dateinamen nicht ändern: TYPO3 liest daraus den Schlüssel der Extension.
2. Das Modul für Extensions öffnen (TYPO3 14: **System → Extension**, TYPO3 13: **Verwaltungswerkzeuge → Erweiterungen**), oben die Schaltfläche zum Hochladen wählen und die Datei angeben. Für ein Update zusätzlich das Überschreiben ankreuzen. Die Einstellungen bleiben erhalten.

Meldet TYPO3 „Extension bauergroup_accessibility is not available“, ist sie die erste Extension im Ordner `typo3conf/ext`; damit kommt das Hochladen nicht zurecht. Dann das ZIP nach `typo3conf/ext/bauergroup_accessibility` entpacken und die Extension im Modul aktivieren.

### Konfiguration

**System → Einstellungen → Extension Configuration → `bauergroup_accessibility`** (TYPO3 13: **Verwaltungswerkzeuge → Einstellungen**). Jede Option ist verfügbar, gruppiert (**Appearance / Behavior / Content / Features / Advanced**) mit englischen Beschriftungen (TYPO3 zeigt diese Seite immer auf Englisch) — Position, Abstand, Farbe, Sprache, die 19 Barrierefreiheits-Funktionen (zwei kommagetrennte Listen), Verhalten, die Links im Panel (Barrierefreiheitserklärung, Feedback, Leichte Sprache, Gebärdensprache) und erweitertes Self-Hosting. Am Ende des Panels steht ein kleiner Link „Powered by“, der sich unter **Behavior** ausschalten lässt. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### Externer Dienst

Diese Extension bindet das Accessibility Widget ein, einen Dienst, den BAUER GROUP hostet und aktuell hält. Das Widget selbst ist nicht Teil der Extension: Der Browser der Besucher lädt es von `widgets.professional-hosting.com`, einem CDN hinter Cloudflare.

- **Wann:** Auf jeder Seite lädt der Browser das Loader-Skript. Den Rest des Widgets lädt es, wenn jemand das Panel öffnet, oder direkt nach der Seite, wenn bereits eigene Einstellungen gespeichert sind oder Lesemaske, Leselineal oder angehaltene Animationen standardmäßig aktiv sind.
- **Was übertragen wird:** was jede Web-Anfrage enthält, etwa IP-Adresse, Zeitpunkt, angefragte Datei und User-Agent. Das Widget sendet keine weiteren Daten an uns und setzt keine Cookies. Die Einstellungen der Besucher bleiben im lokalen Speicher des Browsers.
- **Vorlesen:** Den Text spricht der Browser selbst. Hat das Gerät keine Stimme für die Sprache der Seite, kann der Browser eine Online-Stimme verwenden und den Text an seinen eigenen Hersteller senden.
- **Um diese Anfragen zu vermeiden,** die Widget-Dateien selbst hosten und ihre Adresse in der Gruppe **Advanced** der Einstellungen eintragen.

Anbieter des Dienstes ist BAUER GROUP: [Lizenz und Bedingungen](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/LICENSING.md), [Datenschutz](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/privacy.md).

### Content Security Policy

Ist die Frontend-Policy von TYPO3 aktiv, trägt die Extension das CDN darin ein und versieht ihre Skripte mit der Nonce von TYPO3 oder mit einem Hash, wenn die Site Hashes verwendet (`useNonce: false`, `useHash: true`, TYPO3 14). Einzurichten ist nichts. Liegen die Widget-Dateien auf einer anderen eigenen Domain, diese in der `csp.yaml` der Site bei `script-src` und `connect-src` ergänzen.

### JavaScript-Optimierung

Fasst eine Extension oder ein CDN Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Umstieg von 3.4 oder älter

Der Extension-Key heißt jetzt `bauergroup_accessibility` statt `accessibility_widget`; das Composer-Paket behält seinen Namen.

- **Mit Composer:** `composer require bauer-group/accessibility-widget-typo3:^4.0` ausführen, dann `vendor/bin/typo3 extension:setup`. Das übernimmt die Einstellungen in `config/system/settings.php` unter den neuen Key. Liegt diese Datei in Git, die Änderung committen. Den zweiten Befehl direkt nach dem ersten ausführen: Bis dahin gelten die alten Einstellungen weiter, aber TYPO3 löscht bei manchen Gelegenheiten die Einstellungen einer entfernten Extension.
- **Ohne Composer:** das neue ZIP wie oben beschrieben hochladen und aktivieren, dann die alte Extension `accessibility_widget` deaktivieren und entfernen. Beim Aktivieren der neuen werden die Einstellungen übernommen.

### Umstieg von 2.x

Zusätzlich zu den Schritten oben den Upgrade-Assistenten ausführen: `vendor/bin/typo3 upgrade:run accessibilityWidgetDefaultShortcut` oder **System → Upgrade → Upgrade Wizard** (TYPO3 13: **Verwaltungswerkzeuge → Aktualisierung**). Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

GPL-2.0-or-later · © 2026 BAUER GROUP — wie TYPO3 selbst; Versionen dieser Extension bis 3.3.0 stehen unter MIT. Das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

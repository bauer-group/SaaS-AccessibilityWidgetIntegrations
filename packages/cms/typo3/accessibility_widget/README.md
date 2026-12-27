# Accessibility Widget — TYPO3 13 Extension

<a id="english"></a>

> TYPO3 13 extension that loads the BAUER GROUP Accessibility Widget (BFSG / EN 301 549 / WCAG 2.2 AA).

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

> **Without Composer:** download `typo3-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) and install it in the Extensions module.

## Configuration

**Admin Tools → Settings → Extension Configuration → `accessibility_widget`.** Every option is exposed, grouped (**Appearance / Behavior / Content / Features / Advanced**) with English labels (TYPO3 always shows this page in English) — position, offset, colour, locale, the 19 accessibility features (two comma-separated lists), behaviour, the panel links (accessibility statement, feedback, easy read, sign language) and advanced self-hosting. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## JavaScript optimizers

If an extension or a CDN combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Upgrading from 2.x

Get the new version with `composer require bauer-group/accessibility-widget-typo3:^3.0` (or install the new ZIP), then run `vendor/bin/typo3 extension:setup` and then the upgrade wizard: `vendor/bin/typo3 upgrade:run accessibilityWidgetDefaultShortcut`, or **Admin Tools → Upgrade → Upgrade Wizard**. Self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

GPL-2.0-or-later · © 2026 BAUER GROUP — like TYPO3 itself; versions of this extension up to 3.3.0 are MIT. The widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> TYPO3-13-Extension, die das BAUER GROUP Accessibility Widget lädt (BFSG / EN 301 549 / WCAG 2.2 AA).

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

> **Ohne Composer:** `typo3-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen und im Erweiterungen-Modul installieren.

### Konfiguration

**Admin-Werkzeuge → Einstellungen → Extension-Konfiguration → `accessibility_widget`.** Jede Option ist verfügbar, gruppiert (**Darstellung / Verhalten / Inhalt / Funktionen / Erweitert**) mit englischen Beschriftungen (TYPO3 zeigt diese Seite immer auf Englisch) — Position, Abstand, Farbe, Sprache, die 19 Barrierefreiheits-Funktionen (zwei kommagetrennte Listen), Verhalten, die Links im Panel (Barrierefreiheitserklärung, Feedback, Leichte Sprache, Gebärdensprache) und erweitertes Self-Hosting. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### JavaScript-Optimierung

Fasst eine Extension oder ein CDN Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Umstieg von 2.x

Die neue Version mit `composer require bauer-group/accessibility-widget-typo3:^3.0` holen (oder das neue ZIP installieren), dann `vendor/bin/typo3 extension:setup` und dann den Upgrade-Assistenten ausführen: `vendor/bin/typo3 upgrade:run accessibilityWidgetDefaultShortcut` oder **Admin-Werkzeuge → Upgrade → Upgrade Wizard**. Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

GPL-2.0-or-later · © 2026 BAUER GROUP — wie TYPO3 selbst; Versionen dieser Extension bis 3.3.0 stehen unter MIT. Das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

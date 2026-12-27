# Accessibility Widget — Magento 2 Module

<a id="english"></a>

> Module for Magento Open Source 2.4.7 to 2.4.9 (PHP 8.1 to 8.5) that loads the BAUER GROUP Accessibility Widget. The widget is an aid for visitors; it does not make a store legally compliant.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation via Composer

**From the Magento Marketplace:** nothing to prepare; Composer uses the access keys of your Marketplace account.

**Without the Marketplace:** register the Composer repository of BAUER GROUP once per project. The module is not on Packagist.

```bash
composer config repositories.bauer-group-accessibility composer \
  https://accessibility-integration.widget.professional-hosting.com/composer
```

Then, in both cases:

```bash
composer require bauer-group/accessibility-widget-magento
bin/magento module:enable BauerGroup_AccessibilityWidget
bin/magento setup:upgrade
bin/magento cache:flush
```

In production mode run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy` before `cache:flush`. **No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and the module injects the config + loader into the storefront automatically.

> **Without Composer:** download `magento-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest), extract it to `app/code/BauerGroup/AccessibilityWidget/`, then run the `module:enable` / `setup:upgrade` steps above.

## Configuration

**Stores → Configuration → General → Accessibility Widget.** Every option is exposed, grouped into sections (**Appearance / Behavior / Content / Features / Advanced**) with typed dropdowns and **bilingual (EN + DE)** labels following the admin locale — position, offset, colour, locale, the 19 accessibility features, behaviour, the panel links (accessibility statement, feedback, easy read, sign language) and advanced self-hosting. Settings are scope-aware (default / website / store). To switch the widget off for a scope without uninstalling the module, set **General → Enabled** to **No**. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## JavaScript optimizers

If an optimization extension or a CDN combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Upgrading from 2.x

Get the new version with `composer require bauer-group/accessibility-widget-magento:^3.0` (or replace the folder with the one from the new ZIP), then run `bin/magento setup:upgrade` and `bin/magento cache:flush`. In production mode run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy` in between; without them the storefront has no CSS and JavaScript. The settings are migrated automatically. Self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Modul für Magento Open Source 2.4.7 bis 2.4.9 (PHP 8.1 bis 8.5), das das BAUER GROUP Accessibility Widget lädt. Das Widget ist eine Hilfe für Besucher; es macht einen Shop nicht rechtskonform.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation per Composer

**Aus dem Magento Marketplace:** nichts vorzubereiten; Composer nutzt die Zugangsschlüssel des eigenen Marketplace-Kontos.

**Ohne Marketplace:** einmal je Projekt das Composer-Repository der BAUER GROUP registrieren. Das Modul ist nicht auf Packagist.

```bash
composer config repositories.bauer-group-accessibility composer \
  https://accessibility-integration.widget.professional-hosting.com/composer
```

Danach in beiden Fällen:

```bash
composer require bauer-group/accessibility-widget-magento
bin/magento module:enable BauerGroup_AccessibilityWidget
bin/magento setup:upgrade
bin/magento cache:flush
```

Im Produktionsmodus vor `cache:flush` noch `bin/magento setup:di:compile` und `bin/magento setup:static-content:deploy` ausführen. **Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad), und das Modul injiziert Config + Loader automatisch in die Storefront.

> **Ohne Composer:** `magento-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen, nach `app/code/BauerGroup/AccessibilityWidget/` entpacken, dann die `module:enable`-/`setup:upgrade`-Schritte oben ausführen.

### Konfiguration

**Stores → Configuration → General → Accessibility Widget.** Jede Option ist verfügbar, gruppiert in Bereiche (**Darstellung / Verhalten / Inhalt / Funktionen / Erweitert**) mit typisierten Dropdowns und **zweisprachigen (EN + DE)** Labels gemäß Admin-Sprache — Position, Abstand, Farbe, Sprache, die 19 Barrierefreiheits-Funktionen, Verhalten, die Links im Panel (Barrierefreiheitserklärung, Feedback, Leichte Sprache, Gebärdensprache) und erweitertes Self-Hosting. Einstellungen sind scope-fähig (Default / Website / Store). Um das Widget für einen Scope abzuschalten, ohne das Modul zu deinstallieren, **Allgemein → Aktiviert** auf **Nein** setzen. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### JavaScript-Optimierung

Fasst eine Optimierungs-Extension oder ein CDN Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Umstieg von 2.x

Die neue Version mit `composer require bauer-group/accessibility-widget-magento:^3.0` holen (oder den Ordner durch den aus dem neuen ZIP ersetzen), dann `bin/magento setup:upgrade` und `bin/magento cache:flush` ausführen. Im Produktionsmodus dazwischen `bin/magento setup:di:compile` und `bin/magento setup:static-content:deploy` ausführen, sonst fehlen im Shop CSS und JavaScript. Die Einstellungen werden automatisch angepasst. Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

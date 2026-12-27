# Accessibility Widget — Shopware 6 Plugin

<a id="english"></a>

> Shopware 6 plugin that adds the BAUER GROUP accessibility panel to your storefront.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation via Composer

The plugin is **not on Packagist** (public Packagist can't host subdirectory packages from a monorepo). It ships from a small static Composer repository, so add that once, then require as usual:

```bash
# 1. Register the BAUER GROUP Composer repository (one-time, per project)
composer config repositories.bauer-group-accessibility composer \
  https://accessibility-integration.widget.professional-hosting.com/composer

# 2. Require, then install + activate the plugin
composer require bauer-group/accessibility-widget-shopware6
bin/console plugin:refresh
bin/console plugin:install --activate BAUERGROUPAccessibilityWidget
bin/console cache:clear
```

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path); a storefront subscriber injects the config + loader automatically, so there is nothing to `assets:install`.

> **Without Composer:** download `shopware-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) and install it under **Extensions → My extensions**.

## Configuration

**Extensions → My extensions → BAUER GROUP Accessibility Widget → Configure.** At the top, choose all sales channels or a single one; the widget can also be switched off for single sales channels. Every option is exposed, grouped into cards (**Appearance / Behavior / Content / Features / Advanced**) with native **bilingual (EN + DE)** labels — position, offset, colour, locale, the 19 accessibility features, behaviour, the panel links (accessibility statement, feedback, easy read, sign language) and advanced self-hosting. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## JavaScript optimizers

If a plugin or a CDN combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Upgrading from 3.2 or older

Up to 3.2 the plugin was called `AccessibilityWidget`. The Shopware Store requires our manufacturer prefix in the name, and Shopware therefore treats the new one as another plugin:

1. Install and activate the new plugin as described above, while the old one is still installed. It takes over the settings.
2. Uninstall the old plugin. As long as it is active, it keeps loading the widget and the new one stays silent. With Composer, also run `composer remove bauer-group/accessibility-widget-shopware`.

If you come from 2.x: self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Shopware-6-Plugin, das den Shop um das Barrierefreiheits-Panel der BAUER GROUP ergänzt.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation per Composer

Das Plugin ist **nicht auf Packagist** (öffentliches Packagist kann keine Unterordner-Pakete aus einem Monorepo hosten). Es kommt aus einem kleinen statischen Composer-Repository — dieses einmal hinzufügen, dann wie gewohnt installieren:

```bash
# 1. BAUER GROUP Composer-Repository registrieren (einmalig je Projekt)
composer config repositories.bauer-group-accessibility composer \
  https://accessibility-integration.widget.professional-hosting.com/composer

# 2. Plugin installieren + aktivieren
composer require bauer-group/accessibility-widget-shopware6
bin/console plugin:refresh
bin/console plugin:install --activate BAUERGROUPAccessibilityWidget
bin/console cache:clear
```

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad); ein Storefront-Subscriber injiziert Config + Loader automatisch, es gibt also kein `assets:install`.

> **Ohne Composer:** `shopware-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen und unter **Erweiterungen → Meine Erweiterungen** installieren.

### Konfiguration

**Erweiterungen → Meine Erweiterungen → BAUER GROUP Barrierefreiheits-Widget → Konfigurieren.** Oben alle Verkaufskanäle oder einen einzelnen wählen; das Widget lässt sich auch für einzelne Verkaufskanäle ausschalten. Jede Option ist verfügbar, gruppiert in Karten (**Darstellung / Verhalten / Inhalt / Funktionen / Erweitert**) mit nativen **zweisprachigen (EN + DE)** Labels — Position, Abstand, Farbe, Sprache, die 19 Barrierefreiheits-Funktionen, Verhalten, die Links im Panel (Barrierefreiheitserklärung, Feedback, Leichte Sprache, Gebärdensprache) und erweitertes Self-Hosting. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### JavaScript-Optimierung

Fasst ein Plugin oder ein CDN Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Umstieg von 3.2 oder älter

Bis 3.2 hieß das Plugin `AccessibilityWidget`. Der Shopware Store verlangt unser Herstellerkürzel im Namen, und Shopware behandelt das neue deshalb als weiteres Plugin:

1. Das neue Plugin wie oben beschrieben installieren und aktivieren, solange das alte noch installiert ist. Es übernimmt die Einstellungen.
2. Das alte Plugin deinstallieren. Solange es aktiv ist, lädt es weiter das Widget, und das neue bleibt still. Mit Composer zusätzlich `composer remove bauer-group/accessibility-widget-shopware` ausführen.

Beim Umstieg von 2.x: Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

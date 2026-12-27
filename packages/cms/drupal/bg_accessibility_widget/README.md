# Accessibility Widget — Drupal 10 to 12 Module

<a id="english"></a>

> Drupal 10 to 12 module that loads the BAUER GROUP Accessibility Widget (BFSG / EN 301 549 / WCAG 2.2 AA).

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

1. Download `drupal-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) and extract the `bg_accessibility_widget/` folder into `web/modules/custom/`.
2. Enable it:

```bash
drush en bg_accessibility_widget
```

## Configuration

**Configuration → User interface → BAUER GROUP Accessibility Widget** (`/admin/config/user-interface/bg-accessibility-widget`). Every option is exposed, grouped into collapsible sections (**Appearance / Behavior / Content / Features / Advanced**) and rendered in the **active interface language (EN + DE)** — position, offset, colour, locale, the 19 accessibility features, behaviour, the panel links (accessibility statement, feedback, easy read, sign language) and advanced self-hosting. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## JavaScript optimizers

If a contributed module or a CDN combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Upgrading from 3.2 or older

Up to 3.2 the module was called `accessibility_widget`. That name belongs to another vendor on Drupal.org, so the module has a new one and Drupal treats it as another module:

1. Install and enable the new module as described above, while the old one is still enabled. It takes over the settings.
2. Uninstall the old module (`drush pm:uninstall accessibility_widget`) and delete its folder. As long as it is enabled, it keeps loading the widget and the new one stays silent.

If the site exports its configuration, export it again after step 2 (`drush config:export`). Overrides in `settings.php` need the new name `bg_accessibility_widget.settings`.

**If you deploy the site from Git, use two deployments.** Drupal breaks off the installation if the folder of an enabled module is missing:

1. The first contains both folders and the new export. It enables the new module and uninstalls the old one, through `drush config:import` or by hand.
2. Only the second deletes the folder `accessibility_widget`.

Self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

GPL-2.0-or-later · © 2026 BAUER GROUP — required by Drupal.org; the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Modul für Drupal 10 bis 12, das das BAUER GROUP Accessibility Widget lädt (BFSG / EN 301 549 / WCAG 2.2 AA).

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

1. `drupal-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen und den Ordner `bg_accessibility_widget/` nach `web/modules/custom/` entpacken.
2. Aktivieren:

```bash
drush en bg_accessibility_widget
```

### Konfiguration

**Konfiguration → Benutzeroberfläche → BAUER GROUP Accessibility Widget** (`/admin/config/user-interface/bg-accessibility-widget`). Jede Option ist verfügbar, gruppiert in einklappbare Bereiche (**Darstellung / Verhalten / Inhalt / Funktionen / Erweitert**) und in der **aktiven Oberflächensprache (EN + DE)** dargestellt — Position, Abstand, Farbe, Sprache, die 19 Barrierefreiheits-Funktionen, Verhalten, die Links im Panel (Barrierefreiheitserklärung, Feedback, Leichte Sprache, Gebärdensprache) und erweitertes Self-Hosting. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### JavaScript-Optimierung

Fasst ein Zusatzmodul oder ein CDN Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Umstieg von 3.2 oder älter

Bis 3.2 hieß das Modul `accessibility_widget`. Dieser Name gehört auf Drupal.org einem anderen Anbieter. Das Modul hat deshalb einen neuen, und Drupal behandelt es als weiteres Modul:

1. Das neue Modul wie oben beschrieben installieren und aktivieren, solange das alte noch aktiv ist. Es übernimmt die Einstellungen.
2. Das alte Modul deinstallieren (`drush pm:uninstall accessibility_widget`) und seinen Ordner löschen. Solange es aktiv ist, lädt es weiter das Widget, und das neue bleibt still.

Exportiert die Website ihre Konfiguration, nach Schritt 2 erneut exportieren (`drush config:export`). Overrides in `settings.php` brauchen den neuen Namen `bg_accessibility_widget.settings`.

**Wird die Website aus Git bereitgestellt, sind zwei Bereitstellungen nötig.** Drupal bricht die Installation ab, wenn der Ordner eines aktiven Moduls fehlt:

1. Die erste enthält beide Ordner und den neuen Export. Sie aktiviert das neue Modul und deinstalliert das alte, über `drush config:import` oder von Hand.
2. Erst die zweite löscht den Ordner `accessibility_widget`.

Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

GPL-2.0-or-later · © 2026 BAUER GROUP — von Drupal.org gefordert; das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

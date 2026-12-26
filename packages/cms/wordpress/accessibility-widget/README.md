# Accessibility Widget — WordPress Plugin

<a id="english"></a>

> WordPress plugin that loads the BAUER GROUP Accessibility Widget (BFSG / EN 301 549 / WCAG 2.2 AA).

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

1. Download `wordpress-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest).
2. WordPress admin → **Plugins → Add New → Upload Plugin** → choose the ZIP → **Install** → **Activate**.

That's it — the widget appears on the front end immediately.

## Configuration

**Settings → Accessibility Widget.** Every option is exposed, grouped into **Appearance / Behavior / Content / Features / Advanced** and shown **bilingual (EN + DE)** in your admin language — position, offset, colour, locale, the 19 accessibility features, behaviour, the panel links (accessibility statement, feedback, easy read, sign language) and advanced self-hosting. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## JavaScript optimizers

If a caching or optimization plugin (WP Rocket, Autoptimize, LiteSpeed Cache, …) combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Upgrading from 2.x

Upload the new ZIP and confirm the replacement. The settings are migrated automatically. Self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> WordPress-Plugin, das das BAUER GROUP Accessibility Widget lädt (BFSG / EN 301 549 / WCAG 2.2 AA).

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

1. `wordpress-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen.
2. WordPress-Admin → **Plugins → Installieren → Plugin hochladen** → ZIP wählen → **Installieren** → **Aktivieren**.

Fertig — das Widget erscheint sofort im Frontend.

### Konfiguration

**Einstellungen → Accessibility Widget.** Jede Option ist verfügbar, gruppiert in **Darstellung / Verhalten / Inhalt / Funktionen / Erweitert** und **zweisprachig (EN + DE)** in der Admin-Sprache — Position, Abstand, Farbe, Sprache, die 19 Barrierefreiheits-Funktionen, Verhalten, die Links im Panel (Barrierefreiheitserklärung, Feedback, Leichte Sprache, Gebärdensprache) und erweitertes Self-Hosting. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### JavaScript-Optimierung

Fasst ein Cache- oder Optimierungs-Plugin (WP Rocket, Autoptimize, LiteSpeed Cache …) Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Umstieg von 2.x

Das neue ZIP hochladen und das Ersetzen bestätigen. Die Einstellungen werden automatisch angepasst. Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

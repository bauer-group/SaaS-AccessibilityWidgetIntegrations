# Accessibility Widget — WordPress Plugin

<a id="english"></a>

> WordPress plugin that loads the BAUER GROUP Accessibility Widget: a panel with which visitors adapt text size, contrast and more. It does not make a website compliant with BFSG, EN 301 549 or WCAG.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

1. Download `wordpress-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest).
2. WordPress admin → **Plugins → Add New → Upload Plugin** → choose the ZIP → **Install** → **Activate**.

That's it — the widget appears on the front end immediately.

## Configuration

**Settings → Accessibility Widget.** Every option is exposed, grouped into **Appearance / Behavior / Content / Features / Advanced** and shown **bilingual (EN + DE)** in your admin language — position, offset, colour, locale, the 19 accessibility features, behaviour, the panel links (accessibility statement, feedback, easy read, sign language) and advanced self-hosting. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

The panel shows a small “Powered by” line. **Hide "powered by"** under Behavior turns it off.

Deleting the plugin deletes its settings, too. Deactivating or updating it keeps them.

## JavaScript optimizers

If a caching or optimization plugin (WP Rocket, Autoptimize, LiteSpeed Cache, …) combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Upgrading from 3.4 or older

Older versions live in another folder: `bauer-group-accessibility-widget` (3.2 to 3.4) or `accessibility-widget` (up to 3.1). WordPress therefore treats the new ZIP as another plugin:

1. Install and activate the new ZIP as described above. It takes over the settings.
2. Delete the older version; the plugin list shows its version number. As long as it is active, the new one keeps it from loading the widget a second time.

From 1.x, enter the primary color and the address of self-hosted files again; they were stored differently. From 1.x and 2.x, self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> WordPress-Plugin, das das BAUER GROUP Accessibility Widget lädt: ein Bedienfeld, mit dem Besucher Schriftgröße, Kontrast und mehr anpassen. Es macht eine Website nicht konform mit BFSG, EN 301 549 oder WCAG.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

1. `wordpress-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen.
2. WordPress-Admin → **Plugins → Installieren → Plugin hochladen** → ZIP wählen → **Installieren** → **Aktivieren**.

Fertig — das Widget erscheint sofort im Frontend.

### Konfiguration

**Einstellungen → Accessibility Widget.** Jede Option ist verfügbar, gruppiert in **Darstellung / Verhalten / Inhalt / Funktionen / Erweitert** und **zweisprachig (EN + DE)** in der Admin-Sprache — Position, Abstand, Farbe, Sprache, die 19 Barrierefreiheits-Funktionen, Verhalten, die Links im Panel (Barrierefreiheitserklärung, Feedback, Leichte Sprache, Gebärdensprache) und erweitertes Self-Hosting. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

Das Panel zeigt eine kleine Zeile „Powered by“. **„Powered by“ ausblenden** unter Verhalten schaltet sie ab.

Beim Löschen des Plugins werden auch seine Einstellungen gelöscht. Beim Deaktivieren oder Aktualisieren bleiben sie erhalten.

### JavaScript-Optimierung

Fasst ein Cache- oder Optimierungs-Plugin (WP Rocket, Autoptimize, LiteSpeed Cache …) Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Umstieg von 3.4 oder älter

Ältere Versionen liegen in einem anderen Ordner: `bauer-group-accessibility-widget` (3.2 bis 3.4) oder `accessibility-widget` (bis 3.1). WordPress behandelt das neue ZIP deshalb als weiteres Plugin:

1. Das neue ZIP wie oben beschrieben installieren und aktivieren. Es übernimmt die Einstellungen.
2. Die ältere Version löschen; die Plugin-Liste zeigt ihre Versionsnummer. Solange sie aktiv ist, verhindert das neue Plugin, dass sie das Widget ein zweites Mal lädt.

Beim Umstieg von 1.x die Primärfarbe und die Adresse selbst gehosteter Dateien neu eintragen; sie waren anders gespeichert. Von 1.x und 2.x aus müssen auch selbst gehostete Widget-Dateien ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

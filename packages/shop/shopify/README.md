# Accessibility Widget — Shopify Theme Integration

<a id="english"></a>

> Shopify (Online Store 2.0) integration that loads the BAUER GROUP Accessibility Widget (BFSG / EN 301 549 / WCAG 2.2 AA).

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

## The easy way: paste one code, no files

1. Theme editor → **Footer** → **Add section** → **Custom Liquid**.
2. Paste this code into the field **Liquid code** and save:

```html
<script>
  window.AccessibilityWidgetConfig = { primaryColor: '#0058a3', position: 'bottom-right' };
</script>
<script
  src="https://widgets.professional-hosting.com/accessibility-widget/v2/accessibility-widget-loader.min.js"
  defer
></script>
```

The widget then loads on every page that shows the footer. Color and position are in the first lines; without them the defaults apply. The panel speaks the visitor's language by itself. All options: [configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md).

The two ways below are for theme developers. They offer every option as a field in the theme editor. Use only one way.

## Embedding as a section (Online Store 2.0)

1. Download `shopify-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) and copy these files into your theme:
   - `blocks/accessibility-widget.liquid` → theme `blocks/`. Its settings are labelled in English; for German labels take the file of the same name from `blocks-de/` instead
   - `sections/accessibility-widget.liquid` → theme `sections/`
   - `snippets/accessibility-widget.liquid` → theme `snippets/`
2. Theme editor → **Footer** → **Add section** → **Accessibility Widget**. The widget then loads on every page that shows the footer. Its options are on the block inside the section.

In sections that accept theme blocks you can use **Add block** → **Accessibility Widget** instead. The widget then loads only where that section is shown. Use one of the two ways, not both.

## Embedding via `theme.liquid` (classic)

```liquid
{% render 'accessibility-widget',
  position: 'bottom-left',
  locale: 'auto',
  primaryColor: '#0058a3',
  initiallyEnabled: 'focusOutline' %}
```

## Configuration

In the theme editor the block exposes every option, grouped under **Appearance / Behavior / Content / Features / Advanced** headers. The labels are fixed in English or German, depending on the block file you copied; Shopify allows no more than one language in a block. This does not affect the visitors: the panel speaks 39 languages. To keep the list short, the accessibility features are two comma-separated fields (**Initially enabled** / **Hidden**); every other option is a dedicated control. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## JavaScript optimizers

If an app combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Updating

After every update, replace the block, section and snippet files in the theme. For German labels, take the block from `blocks-de/` again. The settings are kept.

Up to 3.1 the labels had to be merged into the theme's locale files. That is no longer needed; you can delete the `accessibility_widget` object there.

## Upgrading from 2.x

Replace the block, section and snippet files in the theme. Then open the block in the theme editor: if **Keyboard shortcut** still says `ctrl+alt+a`, the old default, change it to `alt+shift+k`. Self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Shopify-Integration (Online Store 2.0), die das BAUER GROUP Accessibility Widget lädt (BFSG / EN 301 549 / WCAG 2.2 AA).

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

### Der einfache Weg: einen Code einfügen, keine Dateien

1. Theme-Editor → **Footer** → **Sektion hinzufügen** → **Benutzerdefiniertes Liquid** (in manchen Themes **Custom Liquid**).
2. Diesen Code in das Feld **Liquid-Code** einfügen und speichern:

```html
<script>
  window.AccessibilityWidgetConfig = { primaryColor: '#0058a3', position: 'bottom-right' };
</script>
<script
  src="https://widgets.professional-hosting.com/accessibility-widget/v2/accessibility-widget-loader.min.js"
  defer
></script>
```

Das Widget lädt dann auf jeder Seite, die den Footer zeigt. Farbe und Position stehen in den ersten Zeilen; ohne sie gelten die Standardwerte. Das Panel spricht von selbst die Sprache der Besucher:innen. Alle Optionen: [Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md).

Die beiden Wege darunter sind für Theme-Entwickler:innen. Sie bieten jede Option als Feld im Theme-Editor. Nur einen Weg nutzen.

### Einbindung als Sektion (Online Store 2.0)

1. `shopify-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) laden und diese Dateien ins Theme kopieren:
   - `blocks/accessibility-widget.liquid` → Theme-`blocks/`. Die Einstellungen sind darin englisch beschriftet; für deutsche Beschriftungen stattdessen die gleichnamige Datei aus `blocks-de/` nehmen
   - `sections/accessibility-widget.liquid` → Theme-`sections/`
   - `snippets/accessibility-widget.liquid` → Theme-`snippets/`
2. Theme-Editor → **Footer** → **Sektion hinzufügen** → **Accessibility Widget**. Das Widget lädt dann auf jeder Seite, die den Footer zeigt. Die Optionen liegen am Block innerhalb der Sektion.

In Sektionen, die Theme-Blöcke zulassen, geht stattdessen auch **Block hinzufügen** → **Accessibility Widget**. Das Widget lädt dann nur dort, wo diese Sektion erscheint. Nur einen der beiden Wege nutzen, nicht beide.

### Einbindung per `theme.liquid` (klassisch)

```liquid
{% render 'accessibility-widget',
  position: 'bottom-left',
  locale: 'auto',
  primaryColor: '#0058a3',
  initiallyEnabled: 'focusOutline' %}
```

### Konfiguration

Im Theme-Editor bietet der Block jede Option, gruppiert unter **Darstellung / Verhalten / Inhalt / Funktionen / Erweitert**. Die Beschriftungen sind fest englisch oder deutsch, je nach kopierter Block-Datei; mehr als eine Sprache lässt Shopify in einem Block nicht zu. Besucher:innen betrifft das nicht: Das Panel spricht 39 Sprachen. Damit die Liste kurz bleibt, sind die Barrierefreiheits-Funktionen zwei kommagetrennte Felder (**Standardmäßig aktiviert** / **Ausgeblendet**); jede andere Option ist ein eigenes Steuerelement. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### JavaScript-Optimierung

Fasst eine App Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Aktualisieren

Nach jedem Update die Block-, Sektions- und Snippet-Datei im Theme ersetzen, für deutsche Beschriftungen wieder mit dem Block aus `blocks-de/`. Die Einstellungen bleiben erhalten.

Bis 3.1 mussten die Beschriftungen in die Sprachdateien des Themes übernommen werden. Das entfällt; das Objekt `accessibility_widget` kann dort gelöscht werden.

### Umstieg von 2.x

Die Block-, Sektions- und Snippet-Datei im Theme ersetzen. Danach den Block im Theme-Editor öffnen: Steht unter **Tastenkürzel** noch der alte Standard `ctrl+alt+a`, auf `alt+shift+k` ändern. Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

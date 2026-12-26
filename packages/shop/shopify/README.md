# Accessibility Widget — Shopify Theme Integration

<a id="english"></a>

> Shopify (Online Store 2.0) integration that loads the BAUER GROUP Accessibility Widget (BFSG / EN 301 549 / WCAG 2.2 AA).

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

## Embedding as a section (Online Store 2.0)

1. Download `shopify-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) and copy these files into your theme:
   - `blocks/accessibility-widget.liquid` → theme `blocks/`
   - `sections/accessibility-widget.liquid` → theme `sections/`
   - `snippets/accessibility-widget.liquid` → theme `snippets/`
2. Add the setting labels. **Merge, do not copy:** your theme already has files with these names, and replacing them would delete its own labels. Add the `accessibility_widget` object
   - from `locales-to-merge/en.default.schema.json` to your theme's `locales/*.default.schema.json`
   - from `locales-to-merge/de.schema.json` to `locales/de.schema.json`, if your theme has one
3. Theme editor → **Footer** → **Add section** → **Accessibility Widget**. The widget then loads on every page that shows the footer. Its options are on the block inside the section.

In sections that accept theme blocks you can use **Add block** → **Accessibility Widget** instead. The widget then loads only where that section is shown. Use one of the two ways, not both.

## Embedding via `theme.liquid` (classic)

```liquid
{% render 'accessibility-widget',
  position: 'bottom-left',
  locale: 'auto',
  primaryColor: '#0058a3',
  initiallyEnabled: 'contrast' %}
```

## Configuration

In the theme editor the block exposes every option, grouped under **Appearance / Behavior / Content / Features / Advanced** headers and shown **bilingual (EN + DE)** in the admin language. To keep the list short, the accessibility features are two comma-separated fields (**Initially enabled** / **Hidden**); every other option is a dedicated control. Full option list: **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

## JavaScript optimizers

If an app combines, inlines, renames or delays scripts, exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig` from it. The loader finds the rest of the widget through its own address; without it the button shows up, but the panel does not open.

## Updating

After every update, replace the block, section and snippet files in the theme and merge the labels from `locales-to-merge/` again. Otherwise new settings, such as the panel links of 3.1, have no names in the theme editor or no effect.

## Upgrading from 2.x

Replace the block, section and snippet files in the theme and merge the labels from `locales-to-merge/` again. Then open the block in the theme editor: if **Keyboard shortcut** still says `ctrl+alt+a`, the old default, change it to `alt+shift+k`. Self-hosted widget files must be replaced, too. Details: [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Shopify-Integration (Online Store 2.0), die das BAUER GROUP Accessibility Widget lädt (BFSG / EN 301 549 / WCAG 2.2 AA).

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

### Einbindung als Sektion (Online Store 2.0)

1. `shopify-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) laden und diese Dateien ins Theme kopieren:
   - `blocks/accessibility-widget.liquid` → Theme-`blocks/`
   - `sections/accessibility-widget.liquid` → Theme-`sections/`
   - `snippets/accessibility-widget.liquid` → Theme-`snippets/`
2. Beschriftungen der Einstellungen ergänzen. **Zusammenführen, nicht kopieren:** Ihr Theme hat bereits Dateien mit diesen Namen; ein Ersetzen würde die eigenen Beschriftungen des Themes löschen. Das Objekt `accessibility_widget` übernehmen
   - aus `locales-to-merge/en.default.schema.json` in die `locales/*.default.schema.json` Ihres Themes
   - aus `locales-to-merge/de.schema.json` in `locales/de.schema.json`, falls Ihr Theme diese Datei hat
3. Theme-Editor → **Footer** → **Sektion hinzufügen** → **Accessibility Widget**. Das Widget lädt dann auf jeder Seite, die den Footer zeigt. Die Optionen liegen am Block innerhalb der Sektion.

In Sektionen, die Theme-Blöcke zulassen, geht stattdessen auch **Block hinzufügen** → **Accessibility Widget**. Das Widget lädt dann nur dort, wo diese Sektion erscheint. Nur einen der beiden Wege nutzen, nicht beide.

### Einbindung per `theme.liquid` (klassisch)

```liquid
{% render 'accessibility-widget',
  position: 'bottom-left',
  locale: 'auto',
  primaryColor: '#0058a3',
  initiallyEnabled: 'contrast' %}
```

### Konfiguration

Im Theme-Editor bietet der Block jede Option, gruppiert unter **Darstellung / Verhalten / Inhalt / Funktionen / Erweitert** und **zweisprachig (EN + DE)** in der Admin-Sprache. Damit die Liste kurz bleibt, sind die Barrierefreiheits-Funktionen zwei kommagetrennte Felder (**Standardmäßig aktiviert** / **Ausgeblendet**); jede andere Option ist ein eigenes Steuerelement. Komplette Optionsliste: **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

### JavaScript-Optimierung

Fasst eine App Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` davon ausnehmen. Der Loader findet den Rest des Widgets über seine eigene Adresse; ohne sie erscheint zwar die Schaltfläche, aber das Panel öffnet sich nicht.

### Aktualisieren

Nach jedem Update die Block-, Sektions- und Snippet-Datei im Theme ersetzen und die Beschriftungen aus `locales-to-merge/` erneut zusammenführen. Sonst haben neue Einstellungen, etwa die Panel-Links aus 3.1, im Theme-Editor keine Namen oder keine Wirkung.

### Umstieg von 2.x

Die Block-, Sektions- und Snippet-Datei im Theme ersetzen und die Beschriftungen aus `locales-to-merge/` erneut zusammenführen. Danach den Block im Theme-Editor öffnen: Steht unter **Tastenkürzel** noch der alte Standard `ctrl+alt+a`, auf `alt+shift+k` ändern. Selbst gehostete Widget-Dateien müssen ebenfalls ersetzt werden. Details: [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

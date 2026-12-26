# @bauer-group/accessibility-widget-nuxt

<a id="english"></a>

> Nuxt 3 and 4 client plugin for the BAUER GROUP Accessibility Widget.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Setup

```bash
npm install @bauer-group/accessibility-widget-nuxt
```

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v1` tag) and stays current automatically.

1. Copy **both** plugin files into a folder of their own (Nuxt 3: `plugins/accessibility-widget/` without `app/`). Name the first one `index.ts`, otherwise Nuxt does not find it:

```bash
mkdir -p app/plugins/accessibility-widget
cp node_modules/@bauer-group/accessibility-widget-nuxt/src/plugin.client.ts app/plugins/accessibility-widget/index.ts
cp node_modules/@bauer-group/accessibility-widget-nuxt/src/widget-config.generated.ts app/plugins/accessibility-widget/
```

2. Done — the widget loads on every page. To configure it, add `accessibilityWidget` to `runtimeConfig.public` in `nuxt.config.ts`:

```ts
export default defineNuxtConfig({
  runtimeConfig: {
    public: {
      accessibilityWidget: {
        config: { position: 'bottom-left', locale: 'de', initialFeatures: { contrast: true } },
      },
    },
  },
});
```

## Configuration

`config` is the typed `WidgetConfig` and accepts **every** option of `window.AccessibilityWidgetConfig` — appearance, behaviour, content and the 15 accessibility features (`initialFeatures` / `disabledFeatures`). Full list (types, defaults, EN/DE): **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**. To self-host instead of the CDN, add `loaderSrc`, `coreSrc` and `cssHref` next to `config`.

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Client-Plugin des BAUER GROUP Accessibility Widgets für Nuxt 3 und 4.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Einrichtung

```bash
npm install @bauer-group/accessibility-widget-nuxt
```

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (floating `v1`-Tag) und bleibt automatisch aktuell.

1. **Beide** Plugin-Dateien in einen eigenen Ordner kopieren (Nuxt 3: `plugins/accessibility-widget/` ohne `app/`). Die erste muss `index.ts` heißen, sonst findet Nuxt sie nicht:

```bash
mkdir -p app/plugins/accessibility-widget
cp node_modules/@bauer-group/accessibility-widget-nuxt/src/plugin.client.ts app/plugins/accessibility-widget/index.ts
cp node_modules/@bauer-group/accessibility-widget-nuxt/src/widget-config.generated.ts app/plugins/accessibility-widget/
```

2. Fertig — das Widget lädt auf jeder Seite. Zur Konfiguration `accessibilityWidget` in `runtimeConfig.public` in `nuxt.config.ts` ergänzen:

```ts
export default defineNuxtConfig({
  runtimeConfig: {
    public: {
      accessibilityWidget: {
        config: { position: 'bottom-left', locale: 'de', initialFeatures: { contrast: true } },
      },
    },
  },
});
```

### Konfiguration

`config` ist das typisierte `WidgetConfig` und akzeptiert **jede** Option von `window.AccessibilityWidgetConfig` — Darstellung, Verhalten, Inhalt und die 15 Barrierefreiheits-Funktionen (`initialFeatures` / `disabledFeatures`). Komplette Liste (Typen, Defaults, EN/DE): **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**. Zum Self-Hosting statt CDN `loaderSrc`, `coreSrc` und `cssHref` neben `config` ergänzen.

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

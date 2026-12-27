# @bauer-group/accessibility-widget-nuxt

<a id="english"></a>

> Nuxt 3 and 4 client plugin for the BAUER GROUP Accessibility Widget.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Setup

```bash
npm install @bauer-group/accessibility-widget-nuxt
```

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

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
        config: { position: 'bottom-left', locale: 'de', initialFeatures: { focusOutline: true } },
      },
    },
  },
});
```

## Configuration

`config` is the typed `WidgetConfig` and accepts **every** option of `window.AccessibilityWidgetConfig` — appearance, behaviour, content and the 19 accessibility features (`initialFeatures` / `disabledFeatures`). Full list (types, defaults, EN/DE): **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**. To self-host instead of the CDN, add `loaderSrc` with the URL of your copy of the loader next to `config`. The core file and the `i18n/` folder of the same release belong in the same folder; `coreSrc` is only needed if they are elsewhere. There is no stylesheet ([details](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md)).

**After every update** of this package, copy both files again; Nuxt runs your copies. Upgrading from 2.x: first delete the old copies `accessibility-widget.client.ts` and `widget-config.generated.ts` directly in the `plugins/` folder, otherwise Nuxt keeps loading widget 1.x. More in the [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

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

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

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
        config: { position: 'bottom-left', locale: 'de', initialFeatures: { focusOutline: true } },
      },
    },
  },
});
```

### Konfiguration

`config` ist das typisierte `WidgetConfig` und akzeptiert **jede** Option von `window.AccessibilityWidgetConfig` — Darstellung, Verhalten, Inhalt und die 19 Barrierefreiheits-Funktionen (`initialFeatures` / `disabledFeatures`). Komplette Liste (Typen, Defaults, EN/DE): **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**. Zum Self-Hosting statt CDN `loaderSrc` mit der URL der eigenen Loader-Kopie neben `config` ergänzen. Die Core-Datei und der Ordner `i18n/` desselben Release gehören in denselben Ordner; `coreSrc` ist nur nötig, wenn sie woanders liegen. Ein Stylesheet gibt es nicht ([Details](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md)).

**Nach jedem Update** dieses Pakets beide Dateien erneut kopieren; Nuxt nutzt Ihre Kopien. Umstieg von 2.x: zuerst die alten Kopien `accessibility-widget.client.ts` und `widget-config.generated.ts` direkt im Ordner `plugins/` löschen, sonst lädt Nuxt weiter Widget 1.x. Mehr in der [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

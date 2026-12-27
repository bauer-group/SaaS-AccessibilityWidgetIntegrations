# @bauer-group/accessibility-widget-svelte

<a id="english"></a>

> Svelte 5 action for the BAUER GROUP Accessibility Widget.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation

```bash
npm install @bauer-group/accessibility-widget-svelte
```

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

## Usage

Zero-config — attach the action to any element once (e.g. in your root layout):

```svelte
<script lang="ts">
  import { accessibilityWidget } from '@bauer-group/accessibility-widget-svelte';
</script>

<div use:accessibilityWidget></div>
```

## Configuration

Pass `config` in the action options — fully typed (`WidgetConfig`), accepting **every** option of `window.AccessibilityWidgetConfig` (appearance, behaviour, content and the 19 accessibility features via `initialFeatures` / `disabledFeatures`). Full list (types, defaults, EN/DE): **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

```svelte
<div
  use:accessibilityWidget={{
    config: { position: 'bottom-left', locale: 'de', initialFeatures: { focusOutline: true } },
  }}
></div>
```

To self-host instead of the CDN, add `loaderSrc` with the URL of your copy of the loader to the action options. The core file and the `i18n/` folder of the same release belong in the same folder; `coreSrc` is only needed if they are elsewhere. There is no stylesheet ([details](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md)).

Upgrading from 2.x: see the [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Svelte-5-Action für das BAUER GROUP Accessibility Widget.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation

```bash
npm install @bauer-group/accessibility-widget-svelte
```

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

### Nutzung

Zero-Config — die Action einmal an ein beliebiges Element hängen (z. B. im Root-Layout):

```svelte
<script lang="ts">
  import { accessibilityWidget } from '@bauer-group/accessibility-widget-svelte';
</script>

<div use:accessibilityWidget></div>
```

### Konfiguration

`config` in den Action-Optionen übergeben — vollständig typisiert (`WidgetConfig`), akzeptiert **jede** Option von `window.AccessibilityWidgetConfig` (Darstellung, Verhalten, Inhalt und die 19 Barrierefreiheits-Funktionen über `initialFeatures` / `disabledFeatures`). Komplette Liste (Typen, Defaults, EN/DE): **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

```svelte
<div
  use:accessibilityWidget={{
    config: { position: 'bottom-left', locale: 'de', initialFeatures: { focusOutline: true } },
  }}
></div>
```

Zum Self-Hosting statt CDN `loaderSrc` mit der URL der eigenen Loader-Kopie zu den Action-Optionen hinzufügen. Die Core-Datei und der Ordner `i18n/` desselben Release gehören in denselben Ordner; `coreSrc` ist nur nötig, wenn sie woanders liegen. Ein Stylesheet gibt es nicht ([Details](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md)).

Umstieg von 2.x: siehe [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

# @bauer-group/accessibility-widget-vue

<a id="english"></a>

> Vue 3 wrapper for the BAUER GROUP Accessibility Widget.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

## Installation

```bash
npm install @bauer-group/accessibility-widget-vue
```

**No assets to host** — the widget loads from the BAUER GROUP CDN (floating `v2` path) and stays current automatically.

## Usage

Zero-config — drop the component in once (e.g. in `App.vue`):

```vue
<script setup lang="ts">
import { AccessibilityWidget } from '@bauer-group/accessibility-widget-vue';
</script>

<template>
  <AccessibilityWidget />
</template>
```

## Configuration

The `config` prop is fully typed (`WidgetConfig`) and accepts **every** option of `window.AccessibilityWidgetConfig` — appearance, behaviour, content and the 19 accessibility features (`initialFeatures` / `disabledFeatures`). Full list (types, defaults, EN/DE): **[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

```vue
<AccessibilityWidget
  :config="{ position: 'bottom-left', locale: 'de', initialFeatures: { focusOutline: true } }"
/>
```

To self-host instead of the CDN, set the `loader-src` prop to your copy of the loader. The core file and the `i18n/` folder of the same release belong in the same folder; `core-src` is only needed if they are elsewhere. There is no stylesheet ([details](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md)).

Upgrading from 2.x: see the [upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Vue-3-Wrapper für das BAUER GROUP Accessibility Widget.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

### Installation

```bash
npm install @bauer-group/accessibility-widget-vue
```

**Keine Assets zu hosten** — das Widget lädt vom BAUER GROUP CDN (wandernder `v2`-Pfad) und bleibt automatisch aktuell.

### Nutzung

Zero-Config — die Komponente einmal einbinden (z. B. in `App.vue`):

```vue
<script setup lang="ts">
import { AccessibilityWidget } from '@bauer-group/accessibility-widget-vue';
</script>

<template>
  <AccessibilityWidget />
</template>
```

### Konfiguration

Die `config`-Prop ist vollständig typisiert (`WidgetConfig`) und akzeptiert **jede** Option von `window.AccessibilityWidgetConfig` — Darstellung, Verhalten, Inhalt und die 19 Barrierefreiheits-Funktionen (`initialFeatures` / `disabledFeatures`). Komplette Liste (Typen, Defaults, EN/DE): **[Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)**.

```vue
<AccessibilityWidget
  :config="{ position: 'bottom-left', locale: 'de', initialFeatures: { focusOutline: true } }"
/>
```

Zum Self-Hosting statt CDN die Prop `loader-src` auf die eigene Kopie des Loaders setzen. Die Core-Datei und der Ordner `i18n/` desselben Release gehören in denselben Ordner; `core-src` ist nur nötig, wenn sie woanders liegen. Ein Stylesheet gibt es nicht ([Details](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md)).

Umstieg von 2.x: siehe [Upgrade-Anleitung](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md#-deutsch).

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

import { type LoadWidgetOptions, loadWidget } from './widget-config.generated.js';

/**
 * Typed from the shared MIT schema (config/widget-config.mjs), so this wrapper keeps
 * no dependency on the (AGPL) widget package. Unknown config keys pass through.
 */
export type {
  WidgetConfig,
  WidgetPosition,
  WidgetLocale,
  FeatureId,
} from './widget-config.generated.js';

/**
 * Nuxt plugin; does nothing on the server. Copy this file as `index.ts`, together
 * with its sibling `widget-config.generated.ts`, into a folder of their own:
 * `app/plugins/accessibility-widget/` (Nuxt 3: `plugins/accessibility-widget/`).
 * Directly in `plugins/`, Nuxt would register the config file as a plugin, too.
 * By default the widget loads from the CDN, without any config. Options and a
 * self-hosted loader go into `runtimeConfig.public.accessibilityWidget` in
 * nuxt.config.ts:
 *
 *   export default defineNuxtConfig({
 *     runtimeConfig: {
 *       public: {
 *         accessibilityWidget: {
 *           loaderSrc: '/accessibility-widget/accessibility-widget-loader.min.js',
 *           config: { locale: 'auto' },
 *         },
 *       },
 *     },
 *   });
 */
interface NuxtRuntime {
  public: { accessibilityWidget?: LoadWidgetOptions };
}

declare function defineNuxtPlugin(fn: () => void): unknown;
declare function useRuntimeConfig(): NuxtRuntime;

export default defineNuxtPlugin(() => {
  loadWidget(useRuntimeConfig().public.accessibilityWidget);
});

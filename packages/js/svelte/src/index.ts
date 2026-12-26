import { type LoadWidgetOptions, loadWidget } from './widget-config.generated.js';

export {
  openAccessibilityWidget,
  closeAccessibilityWidget,
  resetAccessibilityWidget,
  setAccessibilityWidgetFeature,
  getAccessibilityWidgetState,
  getAccessibilityWidget,
} from './widget-config.generated.js';

/**
 * Typed from the shared MIT schema (config/widget-config.mjs), so this wrapper keeps
 * no dependency on the (AGPL) widget package. Unknown config keys pass through.
 */
export type {
  WidgetConfig,
  WidgetApi,
  WidgetState,
  WidgetEventMap,
  WidgetOpenOptions,
  WidgetPosition,
  WidgetLocale,
  FeatureId,
  ProfileId,
} from './widget-config.generated.js';

export type AccessibilityWidgetOptions = LoadWidgetOptions;

/**
 * Svelte 5 "action" — attach to any element, e.g.
 * <div use:accessibilityWidget={{ config: {...} }} />.
 * Several elements share one widget; it leaves the page with the last of them.
 */
export function accessibilityWidget(
  _node: HTMLElement,
  opts: AccessibilityWidgetOptions = {},
): { destroy(): void } {
  return { destroy: loadWidget(opts) };
}

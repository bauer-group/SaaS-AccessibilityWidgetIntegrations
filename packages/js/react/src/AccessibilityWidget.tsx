'use client';
import { useEffect } from 'react';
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

export type AccessibilityWidgetProps = LoadWidgetOptions;

/** Loads the widget when it mounts and removes it with the last instance that unmounts. */
export function AccessibilityWidget({
  loaderSrc,
  coreSrc,
  config,
}: AccessibilityWidgetProps): null {
  // Once per mount: `config` is often an inline object, new with every render.
  useEffect(() => loadWidget({ loaderSrc, coreSrc, config }), []);

  return null;
}

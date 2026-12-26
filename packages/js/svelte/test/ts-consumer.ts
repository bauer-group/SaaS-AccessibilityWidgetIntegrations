// Type-checked only (test/tsconfig.json): the published types resolve by package name.
import {
  accessibilityWidget,
  type AccessibilityWidgetOptions,
  type WidgetConfig,
} from '@bauer-group/accessibility-widget-svelte';

const config: WidgetConfig = { position: 'bottom-left', locale: 'de' };
const options: AccessibilityWidgetOptions = { config };

export const handle: { destroy(): void } = accessibilityWidget(document.body, options);

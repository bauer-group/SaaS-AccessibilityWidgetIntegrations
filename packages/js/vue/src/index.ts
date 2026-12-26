import { defineComponent, onMounted, onUnmounted, type PropType } from 'vue';
import { type WidgetConfig, loadWidget } from './widget-config.generated.js';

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

/** Loads the widget when it mounts and removes it with the last instance that unmounts. */
export const AccessibilityWidget = defineComponent({
  name: 'AccessibilityWidget',
  props: {
    /** Loader script URL. Default: the CDN. */
    loaderSrc: String,
    /** Core URL, only for a self-hosted core that is not next to the loader file. */
    coreSrc: String,
    config: Object as PropType<WidgetConfig>,
  },
  setup(props) {
    let remove: (() => void) | undefined;
    onMounted(() => {
      remove = loadWidget(props);
    });
    onUnmounted(() => remove?.());
    return () => null;
  },
});

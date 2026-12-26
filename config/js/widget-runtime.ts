/**
 * Source of the runtime part of `widget-config.generated.ts` in the JS wrappers:
 * everything below the import. The wrappers share no package, so each one gets its
 * own copy. Edit this file, never a copy, then run `pnpm generate-config`.
 */
import {
  DEFAULT_LOADER_SRC,
  type FeatureId,
  type WidgetConfig,
  type WidgetLocale,
  type WidgetPosition,
} from './widget-config.generated.js';

export type ProfileId =
  'easierToSee' | 'easierToOperate' | 'easierToRead' | 'reduceMotion' | 'fewerDistractions';

/** The visitor's settings, as `getState()` and the events report them. */
export interface WidgetState {
  features: Record<FeatureId, boolean>;
  fontSizeLevel: number;
  lineHeightLevel: number;
  letterSpacingLevel: number;
  saturationLevel: number;
  contrastMode: 'off' | 'high' | 'dark' | 'invert';
  oversized?: boolean;
  /** Where the visitor dragged the button, in pixels from the top left. */
  fabPosition?: { x: number; y: number } | null;
  /** Corner the visitor chose for the button in the panel. */
  fabCorner?: WidgetPosition;
  /** Language the visitor chose in the panel. */
  locale?: string;
  ttsRate?: number;
}

/** Who caused an event: the visitor in the panel, a script, or the loader itself. */
export type WidgetEventSource = 'panel' | 'api' | 'loader';

/** Events of the widget with their details, for `on()`. */
export interface WidgetEventMap {
  stateChange: { state: WidgetState; source: WidgetEventSource };
  open: { trigger?: HTMLElement | null; source: WidgetEventSource };
  close: { source: WidgetEventSource };
  profileApplied: { profile: ProfileId; state: WidgetState; source: WidgetEventSource };
  localeChanged: { locale: Exclude<WidgetLocale, 'auto'>; source: WidgetEventSource };
  reset: { source: WidgetEventSource };
  error: { phase: 'core-load' | 'trusted-types' | 'locale-load'; url: string; source: 'loader' };
}

export interface WidgetOpenOptions {
  /** Element that gets the focus back when the panel closes. */
  trigger?: HTMLElement;
  /** Config for this panel, over the config of the page. */
  config?: WidgetConfig;
  locale?: WidgetLocale;
  statementUrl?: string;
}

/** Runtime API that the loader sets as `window.AccessibilityWidget` (widget 2.x). */
export interface WidgetApi {
  open(opts?: WidgetOpenOptions): Promise<void>;
  close(): void;
  reset(): Promise<void>;
  set(id: string, value: unknown): Promise<void>;
  /** Resolves `false` for an unknown profile. */
  applyProfile(id: ProfileId | (string & {})): Promise<boolean>;
  /** Resolves `false` for an unsupported language. */
  setLocale(locale: string): Promise<boolean>;
  /** Moves the button to viewport coordinates, or with `null` back to its corner. */
  setPosition(pos: { x: number; y: number } | null): Promise<void>;
  /** `null` while nothing is stored or configured. */
  getState(): WidgetState | null;
  mount(): void;
  destroy(): void;
  /** Subscribes to an event; returns the function that unsubscribes. */
  on<K extends keyof WidgetEventMap>(
    name: K,
    handler: (detail: WidgetEventMap[K]) => void,
  ): () => void;
  readonly version: string;
}

export interface LoadWidgetOptions {
  /** Loader script URL. Default: the CDN. */
  loaderSrc?: string;
  /** Core URL, only for a self-hosted core that is not next to the loader file. */
  coreSrc?: string;
  /** Widget options; they win over what `window.AccessibilityWidgetConfig` already has. */
  config?: WidgetConfig;
}

// Cast instead of `declare global`: the types of the widget package declare the
// same two globals, and TypeScript rejects a second declaration.
const page = () =>
  window as unknown as {
    AccessibilityWidgetConfig?: WidgetConfig;
    AccessibilityWidget?: WidgetApi;
  };

/** The widget's runtime API, or `undefined` until the loader has run (and on the server). */
export const getAccessibilityWidget = (): WidgetApi | undefined => {
  const api = typeof window === 'undefined' ? undefined : page().AccessibilityWidget;
  // An element with the id "AccessibilityWidget" is a global of that name, too.
  return typeof api?.open === 'function' ? api : undefined;
};

// The second part matches a tag that the page has of its own.
const LOADER_SELECTOR = 'script[data-aw-loader], script[src*="accessibility-widget-loader"]';

let users = 0;
let hasAddedLoader = false;

/**
 * Loads the widget once per page and returns the function that takes it away again.
 * The widget leaves the page with its last user, and only if this function added it.
 * Does nothing on the server.
 */
export function loadWidget({ loaderSrc, coreSrc, config }: LoadWidgetOptions = {}): () => void {
  if (typeof window === 'undefined') return () => {};
  page().AccessibilityWidgetConfig = {
    ...page().AccessibilityWidgetConfig,
    ...(coreSrc ? { corePath: coreSrc } : {}),
    ...config,
  };
  users++;

  const widget = getAccessibilityWidget();
  if (widget) {
    // Optional call: a page may still load widget 1.x itself, which has no mount().
    widget.mount?.();
  } else if (!document.querySelector(LOADER_SELECTOR)) {
    const script = document.createElement('script');
    script.src = loaderSrc || DEFAULT_LOADER_SRC;
    script.defer = true;
    script.setAttribute('data-aw-loader', '1');
    // The loader shows the widget as it runs, even if its last user has gone meanwhile.
    script.addEventListener('load', () => {
      if (users === 0) getAccessibilityWidget()?.destroy();
    });
    // Without the failed tag, the next user tries again.
    script.addEventListener('error', () => {
      script.remove();
      hasAddedLoader = false;
    });
    document.head.appendChild(script);
    hasAddedLoader = true;
  }

  let isActive = true;
  return () => {
    if (!isActive) return;
    isActive = false;
    users--;
    if (users === 0 && hasAddedLoader) getAccessibilityWidget()?.destroy();
  };
}

export const openAccessibilityWidget = (opts?: WidgetOpenOptions): Promise<void> | undefined =>
  getAccessibilityWidget()?.open(opts);
export const closeAccessibilityWidget = (): void => getAccessibilityWidget()?.close();
export const resetAccessibilityWidget = (): Promise<void> | undefined =>
  getAccessibilityWidget()?.reset();

/** Programmatically toggle a widget feature, e.g. `setAccessibilityWidgetFeature('contrast', true)`. */
export const setAccessibilityWidgetFeature = (
  id: string,
  value: unknown,
): Promise<void> | undefined => getAccessibilityWidget()?.set(id, value);

/** The visitor's settings: `null` if there are none, `undefined` until the loader has run. */
export const getAccessibilityWidgetState = (): WidgetState | null | undefined =>
  getAccessibilityWidget()?.getState();

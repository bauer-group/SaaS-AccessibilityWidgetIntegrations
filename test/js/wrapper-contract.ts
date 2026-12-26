/**
 * What every JS wrapper promises, checked against each of them: a wrapper's own test
 * only says how to put it on a page and how to take it off again.
 */
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';

interface Options {
  loaderSrc?: string;
  coreSrc?: string;
  config?: Record<string, unknown>;
}

/** Shows the wrapper and returns the function that removes it. */
type Mount = (options?: Options) => () => void;

interface Wrapper {
  /** Loads a fresh copy of the wrapper; called once per test. */
  load: () => Promise<{ mount: Mount; helpers?: Record<string, (...args: never[]) => unknown> }>;
  /** False when the framework never removes the wrapper again (a Nuxt plugin). */
  canUnmount?: boolean;
}

const LOADER =
  'https://widgets.professional-hosting.com/accessibility-widget/v2/accessibility-widget-loader.min.js';

const page = window as unknown as {
  AccessibilityWidgetConfig?: Record<string, unknown>;
  AccessibilityWidget?: Record<string, unknown>;
};
const loaders = () => [...document.querySelectorAll<HTMLScriptElement>('script[data-aw-loader]')];

/** Stands in for the loader script: sets the API and reports the script as loaded. */
function finishLoading() {
  const api = { open: vi.fn(), mount: vi.fn(), destroy: vi.fn() };
  page.AccessibilityWidget = api;
  loaders()[0]?.dispatchEvent(new Event('load'));
  return api;
}

export function describeWrapper(name: string, { load, canUnmount = true }: Wrapper): void {
  describe(name, () => {
    let mount: Mount;
    let helpers: Awaited<ReturnType<Wrapper['load']>>['helpers'];

    beforeEach(async () => {
      vi.resetModules();
      ({ mount, helpers } = await load());
    });
    afterEach(() => {
      document.head.innerHTML = '';
      document.body.innerHTML = '';
      delete page.AccessibilityWidgetConfig;
      delete page.AccessibilityWidget;
    });

    it('loads the 2.x loader from the CDN and leaves the rest to it', () => {
      mount();
      expect(loaders().map((script) => script.src)).toEqual([LOADER]);
      expect(loaders()[0]?.hasAttribute('integrity')).toBe(false);
      expect(document.querySelector('link')).toBeNull();
      expect(page.AccessibilityWidgetConfig).toEqual({});
    });

    it('adds the loader once', () => {
      mount();
      mount();
      expect(loaders()).toHaveLength(1);
    });

    it('merges its config into the one of the page', () => {
      page.AccessibilityWidgetConfig = { debug: true, locale: 'en' };
      mount({ config: { locale: 'de' } });
      expect(page.AccessibilityWidgetConfig).toEqual({ debug: true, locale: 'de' });
    });

    it('takes a self-hosted loader and core', () => {
      mount({ loaderSrc: '/aw/loader.js', coreSrc: '/aw/core.js' });
      expect(loaders()[0]?.getAttribute('src')).toBe('/aw/loader.js');
      expect(page.AccessibilityWidgetConfig).toEqual({ corePath: '/aw/core.js' });
    });

    it('prefers corePath in the config over coreSrc', () => {
      mount({ coreSrc: '/aw/core.js', config: { corePath: '/other/core.js' } });
      expect(page.AccessibilityWidgetConfig).toEqual({ corePath: '/other/core.js' });
    });

    describe.runIf(canUnmount)('when it is removed', () => {
      it('takes the widget off the page with its last user', () => {
        const removeFirst = mount();
        const removeSecond = mount();
        const { destroy } = finishLoading();

        removeFirst();
        expect(destroy).not.toHaveBeenCalled();
        removeSecond();
        expect(destroy).toHaveBeenCalledTimes(1);
      });

      it('takes the widget off the page even if the loader arrives later', () => {
        mount()();
        expect(finishLoading().destroy).toHaveBeenCalledTimes(1);
      });

      it('brings the widget back without a second loader', () => {
        mount()();
        mount();
        const api = finishLoading();
        expect(api.destroy).not.toHaveBeenCalled();

        mount();
        expect(api.mount).toHaveBeenCalled();
        expect(loaders()).toHaveLength(1);
      });

      it('leaves a widget alone that the page loaded itself', () => {
        const { destroy } = finishLoading();
        mount()();
        expect(loaders()).toHaveLength(0);
        expect(destroy).not.toHaveBeenCalled();
      });

      it('leaves it alone, too, if the loader of the page is still on its way', () => {
        document.head.innerHTML = `<script src="${LOADER}" async></script>`;
        const remove = mount();
        const { destroy } = finishLoading();
        remove();
        expect(document.querySelectorAll('script')).toHaveLength(1);
        expect(destroy).not.toHaveBeenCalled();
      });

      it('tries again after the loader failed to load', () => {
        const remove = mount();
        loaders()[0]?.dispatchEvent(new Event('error'));
        remove();
        expect(loaders()).toHaveLength(0);
        mount();
        expect(loaders()).toHaveLength(1);
      });
    });

    it('does not take an element with the id "AccessibilityWidget" for the widget', () => {
      const element = document.createElement('div');
      page.AccessibilityWidget = element as unknown as Record<string, unknown>;
      expect(() => mount()).not.toThrow();
      expect(loaders()).toHaveLength(1);
      expect(helpers?.getAccessibilityWidget?.()).toBeUndefined();
    });

    it('does not break on a page that loads widget 1.x itself', () => {
      page.AccessibilityWidget = { open: vi.fn() };
      expect(() => mount()()).not.toThrow();
      expect(loaders()).toHaveLength(0);
    });

    it('offers helpers that are safe before the loader has run', async () => {
      if (!helpers) return;
      expect(helpers.getAccessibilityWidget?.()).toBeUndefined();
      expect(helpers.openAccessibilityWidget?.()).toBeUndefined();
      expect(helpers.getAccessibilityWidgetState?.()).toBeUndefined();
      expect(() => helpers?.closeAccessibilityWidget?.()).not.toThrow();

      const reset = Promise.resolve();
      page.AccessibilityWidget = { open: vi.fn(), reset: () => reset, getState: () => null };
      expect(helpers.resetAccessibilityWidget?.()).toBe(reset);
      expect(helpers.getAccessibilityWidgetState?.()).toBeNull();
    });
  });
}

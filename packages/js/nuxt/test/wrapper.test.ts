import { vi } from 'vitest';
import { describeWrapper } from '../../../../test/js/wrapper-contract.js';

describeWrapper('Nuxt', {
  canUnmount: false,
  load: async () => {
    // Nuxt makes these two available without an import.
    vi.stubGlobal('defineNuxtPlugin', (plugin: () => void) => plugin);
    const { default: plugin } = await import('../src/plugin.client.js');
    return {
      mount: (accessibilityWidget) => {
        vi.stubGlobal('useRuntimeConfig', () => ({ public: { accessibilityWidget } }));
        (plugin as () => void)();
        return () => {};
      },
    };
  },
});

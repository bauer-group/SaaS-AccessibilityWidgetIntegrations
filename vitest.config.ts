import { defineConfig } from 'vitest/config';

// The contract test of every JS wrapper (test/js/wrapper-contract.ts) in one run.
export default defineConfig({
  test: {
    environment: 'happy-dom',
    // The loader is never fetched: the tests stand in for it.
    environmentOptions: {
      happyDOM: {
        settings: { disableJavaScriptFileLoading: true, handleDisabledFileLoadingAsSuccess: true },
      },
    },
    include: ['packages/js/*/test/**/*.test.{ts,tsx}'],
  },
});

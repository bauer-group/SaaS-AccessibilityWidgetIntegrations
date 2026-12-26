import { describeWrapper } from '../../../../test/js/wrapper-contract.js';

describeWrapper('Svelte', {
  load: async () => {
    const { accessibilityWidget, ...helpers } = await import('../src/index.js');
    return { helpers, mount: (options) => accessibilityWidget(document.body, options).destroy };
  },
});

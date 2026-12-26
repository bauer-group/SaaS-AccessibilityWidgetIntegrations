import { createApp } from 'vue';
import { describeWrapper } from '../../../../test/js/wrapper-contract.js';

describeWrapper('Vue', {
  load: async () => {
    const { AccessibilityWidget, ...helpers } = await import('../src/index.js');
    return {
      helpers,
      mount: (props) => {
        const app = createApp(AccessibilityWidget, { ...props });
        app.mount(document.createElement('div'));
        return () => app.unmount();
      },
    };
  },
});

// Compiles the component in the test, as Angular's own test setup does.
import '@angular/compiler';
import { describeWrapper } from '../../../../test/js/wrapper-contract.js';

describeWrapper('Angular', {
  load: async () => {
    const { AccessibilityWidgetComponent, ...helpers } = await import('../src/index.js');
    return {
      helpers,
      mount: (inputs) => {
        const component = Object.assign(new AccessibilityWidgetComponent('browser'), inputs);
        component.ngOnInit();
        return () => component.ngOnDestroy();
      },
    };
  },
});

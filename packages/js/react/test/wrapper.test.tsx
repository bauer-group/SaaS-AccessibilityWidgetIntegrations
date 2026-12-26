import { StrictMode } from 'react';
import { render } from '@testing-library/react';
import { describeWrapper } from '../../../../test/js/wrapper-contract.js';

describeWrapper('React', {
  load: async () => {
    const { AccessibilityWidget, ...helpers } = await import('../src/index.js');
    return { helpers, mount: (props) => render(<AccessibilityWidget {...props} />).unmount };
  },
});

// Strict Mode runs every effect twice, with a removal in between.
describeWrapper('React in Strict Mode', {
  load: async () => {
    const { AccessibilityWidget } = await import('../src/index.js');
    return {
      mount: (props) => render(<AccessibilityWidget {...props} />, { wrapper: StrictMode }).unmount,
    };
  },
});

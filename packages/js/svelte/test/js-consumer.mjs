// Resolves the package by its name, as an app does: Node applies `exports` to a
// self-reference, so this fails when the entry points at a file that is not built.
import assert from 'node:assert/strict';
import * as pkg from '@bauer-group/accessibility-widget-svelte';

assert.equal(typeof pkg.accessibilityWidget, 'function');
assert.equal(typeof pkg.openAccessibilityWidget, 'function');
// Without `window` (SSR) the action is a no-op.
assert.equal(typeof pkg.accessibilityWidget(null).destroy, 'function');

process.stdout.write('svelte JS consumer: package entry resolves\n');

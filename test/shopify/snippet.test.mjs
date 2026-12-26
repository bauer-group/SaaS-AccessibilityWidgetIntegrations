/**
 * Renders the Shopify snippet with liquidjs and evaluates the script it prints,
 * so the test sees the config object that a visitor's browser would see.
 */
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';
import { runInNewContext } from 'node:vm';
import { Liquid } from 'liquidjs';

const source = readFileSync(
  new URL('../../packages/shop/shopify/snippets/accessibility-widget.liquid', import.meta.url),
  'utf8',
);
const engine = new Liquid();

/** Render with the given parameters, exactly as `{% render %}` passes them. */
function render(params = {}) {
  const html = engine.parseAndRenderSync(source, params);
  const [, script] = html.match(/<script>([\s\S]*?)<\/script>/);
  const window = {};
  runInNewContext(script, { window });
  // Through JSON, because objects from another VM context have other prototypes.
  const config = JSON.parse(JSON.stringify(window.AccessibilityWidgetConfig));
  return { config, loader: html.match(/<script src="([^"]+)" defer/)[1] };
}

test('uses the defaults when the theme passes nothing', () => {
  const { config, loader } = render();
  assert.match(loader, /\/accessibility-widget-loader\.min\.js$/);
  assert.equal(config.position, 'bottom-right');
  assert.deepEqual(config.offset, { x: 20, y: 20 });
  assert.equal(config.hideOnPrint, true);
  assert.deepEqual(config.disabledFeatures, []);
});

test('passes settings through', () => {
  const { config } = render({
    position: 'top-left',
    offsetX: 0,
    hideOnPrint: false,
    disclaimer: 'Größe "x"',
    initiallyEnabled: 'contrast, tts',
    disabledFeatures: 'bigCursor',
  });
  assert.equal(config.position, 'top-left');
  assert.equal(config.offset.x, 0);
  assert.equal(config.hideOnPrint, false);
  assert.equal(config.disclaimer, 'Größe "x"');
  assert.deepEqual(config.initialFeatures, { contrast: true, tts: true });
  assert.deepEqual(config.disabledFeatures, ['bigCursor']);
});

test('keeps the default shortcut unless the setting was emptied', () => {
  assert.equal('keyboardShortcut' in render().config, false);
  assert.equal(render({ keyboardShortcut: '' }).config.keyboardShortcut, false);
  assert.equal(render({ keyboardShortcut: 'alt+w' }).config.keyboardShortcut, 'alt+w');
});

// The widget drops every other link target, so the snippet must not pass one on.
for (const url of [
  '/pages/accessibility',
  'statement.html',
  '/a:b',
  '?page=a:b',
  '#top',
  'https://example.com/a',
  'HTTPS://example.com',
  'mailto:a@example.com',
]) {
  test(`keeps the link target ${url}`, () => {
    assert.equal(render({ statementUrl: url }).config.statementUrl, url);
  });
}
for (const url of [
  'tel:+49123',
  '//example.com',
  '\\\\example.com',
  '/\\example.com',
  'javascript:alert(1)',
  ' JavaScript:alert(1)',
  'data:text/html,x',
]) {
  test(`drops the link target ${url}`, () => {
    assert.equal(render({ statementUrl: url }).config.statementUrl, undefined);
  });
}

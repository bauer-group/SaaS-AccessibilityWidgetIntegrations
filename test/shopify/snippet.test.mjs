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
const CDN = 'https://widgets.professional-hosting.com/accessibility-widget/v2';

/** Render with the given parameters, exactly as `{% render %}` passes them. */
function render(params = {}) {
  const html = engine.parseAndRenderSync(source, params);
  const [, script] = html.match(/<script>([\s\S]*?)<\/script>/i);
  const window = {};
  runInNewContext(script, { window });
  // Through JSON, because objects from another VM context have other prototypes.
  const config = JSON.parse(JSON.stringify(window.AccessibilityWidgetConfig));
  return { config, loader: html.match(/<script src="([^"]+)" defer/)[1] };
}

test('uses the defaults when the theme passes nothing', () => {
  const { config, loader } = render();
  assert.equal(loader, `${CDN}/accessibility-widget-loader.min.js`);
  assert.equal('corePath' in config, false);
  assert.equal(config.fallbackLocale, 'en');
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

test('loads a self-hosted widget from one folder', () => {
  for (const assetBase of ['https://shop.example/aw', 'https://shop.example/aw/']) {
    const { config, loader } = render({ assetBase, coreIntegrity: 'sha384-abc' });
    assert.equal(loader, 'https://shop.example/aw/accessibility-widget-loader.min.js');
    assert.equal(config.corePath, 'https://shop.example/aw/accessibility-widget-core.min.js');
    assert.equal(config.coreIntegrity, 'sha384-abc');
  }
});

// The hash of a 1.x core, still stored in the theme, would block the core of 2.x.
test('passes no stored core hash on while the widget comes from the CDN', () => {
  for (const assetBase of [undefined, '', CDN, `${CDN}/`]) {
    const { config } = render({ assetBase, coreIntegrity: 'sha384-old' });
    assert.equal('coreIntegrity' in config, false);
    assert.equal('corePath' in config, false);
  }
});

test('keeps the default shortcut unless the setting was emptied', () => {
  assert.equal('keyboardShortcut' in render().config, false);
  assert.equal(render({ keyboardShortcut: '' }).config.keyboardShortcut, false);
  assert.equal(render({ keyboardShortcut: 'alt+w' }).config.keyboardShortcut, 'alt+w');
});

const LINKS = ['statementUrl', 'feedbackUrl', 'easyLanguageUrl', 'signLanguageUrl'];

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
  for (const key of LINKS) {
    test(`keeps the ${key} target ${url}`, () => {
      assert.equal(render({ [key]: url }).config[key], url);
    });
  }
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
  for (const key of LINKS) {
    test(`drops the ${key} target ${url}`, () => {
      assert.equal(render({ [key]: url }).config[key], undefined);
    });
  }
}

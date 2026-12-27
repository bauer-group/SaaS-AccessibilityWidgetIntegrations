/** Checks the app embed: what it hands to the widget, and Shopify's limits for app extensions. */
import assert from 'node:assert/strict';
import { readdirSync, readFileSync } from 'node:fs';
import { test } from 'node:test';
import vm from 'node:vm';
import { Liquid } from 'liquidjs';
import { LOCALES } from '../../config/widget-config.mjs';
import { EMBED_HANDLE } from '../../services/app-server/server/shopify/pages.mjs';

const app = new URL('../../packages/shop/shopify-app/', import.meta.url);
const read = (path) => readFileSync(new URL(path, app), 'utf8');
const embed = read(`extensions/accessibility-panel/blocks/${EMBED_HANDLE}.liquid`);
const [, template, json] = embed.match(/^([\s\S]*){% schema %}([\s\S]*){% endschema %}/);
const schema = JSON.parse(json);
const files = (dir) => readdirSync(new URL(dir, app)).map((file) => [file, read(dir + file)]);
const locales = files('extensions/accessibility-panel/locales/');
const pages = files('../../../services/app-server/server/shopify/locales/');

/** Widget language → language tags of Shopify, where they differ. */
const TAGS = { pt: ['pt-BR', 'pt-PT'], zh: ['zh-CN', 'zh-TW'] };
const languages = LOCALES.filter((locale) => locale !== 'auto')
  .flatMap((locale) => TAGS[locale] ?? [locale])
  .sort();

/** Paths of all texts, with the placeholders that each of them contains. */
const shape = (node, path = '') =>
  Object.entries(node).flatMap(([key, value]) =>
    typeof value === 'string'
      ? [[path + key, value.trim() !== '', ...(value.match(/\{\w+\}/g) ?? []).sort()].join(' ')]
      : shape(value, `${path}${key}.`),
  );

/** `undefined` is what Shopify stores for a field without default that nobody filled in. */
const defaults = Object.fromEntries(
  schema.settings.filter((s) => s.id).map((s) => [s.id, s.default]),
);

function configFor(settings = {}) {
  const html = new Liquid().parseAndRenderSync(template, {
    block: { settings: { ...defaults, ...settings } },
  });
  const window = {};
  vm.runInNewContext(html.match(/<script>([\s\S]*?)<\/script>/)[1], { window });
  return JSON.parse(JSON.stringify(window.AccessibilityWidgetConfig));
}

test('the defaults give the widget its own defaults, without the provider credit', () => {
  assert.deepEqual(configFor(), {
    offset: { x: 20, y: 20 },
    position: 'bottom-right',
    primaryColor: '#0058a3',
    locale: 'auto',
    fallbackLocale: 'en',
    draggableFab: false,
    textSizeMode: 'zoom',
    hideOnPrint: true,
    keyboardShortcut: 'alt+shift+k',
    hidePoweredBy: true,
    disabledFeatures: [],
  });
});

test('hands over what the merchant sets', () => {
  const config = configFor({
    statementUrl: '/pages/barrierefreiheit',
    disclaimer: 'a "quoted" text',
    keyboardShortcut: '',
    feature_tts: false,
    feature_fontSize: false,
  });
  assert.equal(config.statementUrl, '/pages/barrierefreiheit');
  assert.equal(config.disclaimer, 'a "quoted" text');
  assert.equal(config.keyboardShortcut, false);
  assert.deepEqual(config.disabledFeatures, ['fontSize', 'tts']);
});

test('the app speaks every language of the widget', () => {
  for (const [name, source, translations] of [
    ['app embed', 'en.default.schema.json', locales],
    ['pages', 'en.json', pages],
  ]) {
    const tags = translations.map(([file]) => file.split('.')[0]).sort();
    assert.deepEqual(tags, languages, name);
    const expected = shape(JSON.parse(Object.fromEntries(translations)[source]));
    for (const [file, content] of translations) {
      assert.deepEqual(shape(JSON.parse(content)), expected, `${name}: ${file}`);
    }
  }
});

test('every label of the app embed has a text', () => {
  const texts = shape(JSON.parse(Object.fromEntries(locales)['en.default.schema.json']));
  const keys = [...JSON.stringify(schema).matchAll(/"t:([\w.-]+)"/g)].map(([, key]) => key);
  assert.ok(keys.length > 50);
  for (const key of keys) assert.ok(texts.includes(`${key} true`), key);
});

test('the pages call the app embed by its name in the theme editor', () => {
  const names = Object.fromEntries(
    locales.map(([file, content]) => [file.split('.')[0], JSON.parse(content).name]),
  );
  for (const [file, content] of pages) {
    const { panel } = JSON.parse(content);
    assert.equal(panel, names[file.split('.')[0]], file);
    assert.ok(panel.length < 25, `${file}: Shopify wants block names under 25 characters`);
  }
});

test('stays within the limits of Shopify', () => {
  assert.ok(Buffer.byteLength(embed) < 100_000);
  assert.ok(locales.length <= 100);
  for (const [file, content] of locales) assert.ok(Buffer.byteLength(content) < 15_000, file);
});

test('no address of the app contains a word that Shopify forbids in domains', () => {
  const addresses = read('shopify.app.toml').match(/https:\/\/[^"]+/g);
  assert.ok(addresses.length >= 3);
  for (const address of addresses) {
    assert.doesNotMatch(new URL(address).hostname, /shopif|example/i, address);
  }
});

test('loads only from servers that the app declares', () => {
  const [, sources] = read('shopify.app.toml').match(/^allowed_sources = (\[.*\])$/m);
  for (const [, src] of template.matchAll(/<script src="([^"]+)"/g)) {
    assert.ok(JSON.parse(sources).includes(new URL(src).origin), src);
  }
});

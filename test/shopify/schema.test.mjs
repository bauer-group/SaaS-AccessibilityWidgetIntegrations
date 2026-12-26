/**
 * Checks what `shopify theme check` does not report: a block or section without
 * presets is valid but never offered in the theme editor.
 */
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';

const read = (path) =>
  readFileSync(new URL(`../../packages/shop/shopify/${path}`, import.meta.url), 'utf8');
const schemaOf = (path) => JSON.parse(read(path).match(/{% schema %}([\s\S]*){% endschema %}/)[1]);

for (const path of ['blocks/accessibility-widget.liquid', 'sections/accessibility-widget.liquid']) {
  test(`${path} can be added in the theme editor`, () => {
    const schema = schemaOf(path);
    assert.ok(schema.presets.length > 0);
    assert.ok(schema.name.length <= 25, 'Shopify caps schema names at 25 characters');
  });
}

for (const file of ['en.default.schema.json', 'de.schema.json']) {
  test(`${file} has every label of the block`, () => {
    const locale = JSON.parse(read(`locales-to-merge/${file}`));
    assert.deepEqual(Object.keys(locale), ['accessibility_widget'], 'must not clash with a theme');
    const keys = JSON.stringify(schemaOf('blocks/accessibility-widget.liquid')).match(
      /(?<="t:)[^"]+/g,
    );
    for (const key of keys) {
      const label = key.split('.').reduce((node, part) => node?.[part], locale);
      assert.equal(typeof label, 'string', key);
    }
  });
}

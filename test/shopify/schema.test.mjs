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

for (const path of [
  'blocks/accessibility-widget.liquid',
  'blocks-de/accessibility-widget.liquid',
  'sections/accessibility-widget.liquid',
]) {
  test(`${path} can be added in the theme editor`, () => {
    const schema = schemaOf(path);
    assert.ok(schema.presets.length > 0);
    assert.ok(schema.name.length <= 25, 'Shopify caps schema names at 25 characters');
  });
}

test('the German block differs from the English one only in its labels', () => {
  const [en, de] = ['blocks', 'blocks-de'].map((dir) => `${dir}/accessibility-widget.liquid`);
  const withoutLabels = (path) => read(path).replace(/^\s*"(?:label|info|content)": ".*\n/gm, '');
  assert.equal(withoutLabels(de), withoutLabels(en));

  const german = schemaOf(de).settings;
  schemaOf(en).settings.forEach(({ id, info, content }, i) => {
    for (const text of [info, content].filter(Boolean)) {
      // A `t:` key would need labels in the locale files of the theme.
      assert.ok(!text.startsWith('t:') && !JSON.stringify(german[i]).includes('"t:'), id);
    }
    if (info) assert.notEqual(german[i].info, info, `${id} has no German help`);
  });
});

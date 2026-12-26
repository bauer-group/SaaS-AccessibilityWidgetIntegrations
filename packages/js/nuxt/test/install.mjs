/**
 * Prepares a small Nuxt app that installs the plugin exactly as the README says, and
 * checks that Nuxt registers the plugin, and only the plugin: it treats every file
 * directly in plugins/ and every plugins/<folder>/index.ts as one.
 */
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { cpSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const pkg = join(dirname(fileURLToPath(import.meta.url)), '..');
const app = join(pkg, 'test', '.app');
const plugin = join(app, 'app', 'plugins', 'accessibility-widget');

rmSync(app, { recursive: true, force: true });
mkdirSync(plugin, { recursive: true });
cpSync(join(pkg, 'src', 'plugin.client.ts'), join(plugin, 'index.ts'));
cpSync(join(pkg, 'src', 'widget-config.generated.ts'), join(plugin, 'widget-config.generated.ts'));
writeFileSync(join(app, 'app', 'app.vue'), '<template><main>Test</main></template>\n');
writeFileSync(
  join(app, 'nuxt.config.ts'),
  "export default defineNuxtConfig({ compatibilityDate: '2026-01-01', telemetry: false });\n",
);

const nuxt = join(
  dirname(createRequire(import.meta.url).resolve('nuxt/package.json')),
  'bin',
  'nuxt.mjs',
);
execFileSync(process.execPath, [nuxt, 'prepare', app], { stdio: ['ignore', 'ignore', 'inherit'] });

const registered = readFileSync(join(app, '.nuxt', 'types', 'plugins.d.ts'), 'utf8').match(
  /plugins\/accessibility-widget\/[\w.-]+/g,
);
assert.deepEqual([...new Set(registered)], ['plugins/accessibility-widget/index']);

process.stdout.write('nuxt prepare: exactly one plugin registered\n');

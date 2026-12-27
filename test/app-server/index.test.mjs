/** Starts the server as the container does. */
import assert from 'node:assert/strict';
import { spawn } from 'node:child_process';
import { once } from 'node:events';
import { connect } from 'node:net';
import { test } from 'node:test';
import { fileURLToPath } from 'node:url';

const script = fileURLToPath(
  new URL('../../services/app-server/server/index.mjs', import.meta.url),
);
const credentials = { SHOPIFY_API_KEY: 'id', SHOPIFY_API_SECRET: 'secret' };

async function start(t, port, ...args) {
  const env = { ...process.env, ...credentials, PORT: String(port) };
  const child = spawn(process.execPath, [script, ...args], { env });
  t.after(() => child.kill('SIGKILL'));
  await once(child.stdout, 'data');
  return { child, status: async (path) => (await fetch(`http://localhost:${port}${path}`)).status };
}

test('serves the Shopify app under its own path only', async (t) => {
  const { status } = await start(t, 38101);
  assert.deepEqual(await Promise.all(['/health', '/shopify', '/'].map(status)), [200, 200, 404]);
});

test('serves it at the root as well for `shopify app dev`', async (t) => {
  const { status } = await start(t, 38102, '/shopify');
  assert.deepEqual(await Promise.all(['/', '/shopify/privacy'].map(status)), [200, 200]);
});

// Windows ends a process without a signal.
const skip = process.platform === 'win32';
test('stops on SIGTERM although a proxy holds a connection open', { skip }, async (t) => {
  const { child } = await start(t, 38103);
  const socket = connect(38103, 'localhost').on('error', () => {});
  await once(socket, 'connect');
  child.kill('SIGTERM');
  const [code] = await once(child, 'exit');
  assert.equal(code, 0);
});

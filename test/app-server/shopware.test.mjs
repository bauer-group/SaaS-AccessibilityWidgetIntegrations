/** Plays a Shopware shop: signs and checks as AppRegistrationService of Shopware 6.7 does. */
import assert from 'node:assert/strict';
import { createHmac } from 'node:crypto';
import { createServer } from 'node:http';
import { after, before, beforeEach, test } from 'node:test';
import { createHandler } from '../../services/app-server/server/app.mjs';
import { shopwareRoutes } from '../../services/app-server/server/shopware/app.mjs';

const secret = 'app-secret';
const shopId = 'sqX6cqHi6hbj';
const shopUrl = 'https://shop.example';
const sign = (key, data) => createHmac('sha256', key).update(data).digest('hex');
let base;
let server;
let saved;
let fails;

before(async () => {
  const hubspot = {
    save: async (data) => (fails ? Promise.reject(new Error('down')) : saved.push(data)),
    remove: async (id) => saved.push(id),
  };
  const routes = shopwareRoutes({ secret, publicUrl: 'https://app.example', hubspot });
  server = createServer(createHandler({ '/shopware': routes }));
  await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
  base = `http://127.0.0.1:${server.address().port}/shopware`;
});
after(() => server.close());
beforeEach(() => {
  saved = [];
  fails = false;
});

async function register(current, { key = secret, url = shopUrl } = {}) {
  const query = `shop-id=${shopId}&shop-url=${encodeURIComponent(url)}&timestamp=1592398983`;
  const headers = { 'shopware-app-signature': sign(key, query), 'sw-version': '6.7.12.0' };
  if (current) headers['shopware-shop-signature'] = sign(current, query);
  const response = await fetch(`${base}/register?${query}`, { headers });
  return { status: response.status, ...(await response.json()) };
}

function post(path, body, key, headers = {}) {
  const text = JSON.stringify(body);
  const signature = { 'shopware-shop-signature': sign(key, text) };
  return fetch(base + path, { method: 'POST', body: text, headers: { ...signature, ...headers } });
}

test('registers a shop, also again, and never repeats the secret in use', async () => {
  const first = await register();
  assert.equal(first.status, 200);
  assert.equal(first.proof, sign(secret, `${shopId}${shopUrl}BAUERGROUPAccessibilityWidgetApp`));
  assert.equal(first.confirmation_url, 'https://app.example/shopware/confirm');
  const second = await register(first.secret);
  assert.notEqual(second.secret, first.secret);
  const third = await register(second.secret, { url: 'https://new.example' });
  assert.notEqual(third.secret, second.secret);

  const body = { apiKey: 'a', secretKey: 'b', timestamp: '1', shopUrl, shopId };
  for (const { secret: key } of [first, second]) {
    assert.equal((await post('/confirm', body, key)).status, 204);
  }
});

test('refuses foreign signatures', async () => {
  assert.equal((await register(undefined, { key: 'other' })).status, 401);
  assert.equal((await register('other')).status, 401);
  assert.equal((await fetch(`${base}/register?shop-id=1`)).status, 401);
  assert.equal((await post('/confirm', { shopId }, 'other')).status, 401);
  assert.equal((await post('/webhooks', { source: { shopId } }, 'other')).status, 401);
  assert.equal((await post('/webhooks', {}, 'other')).status, 401);
  assert.equal((await fetch(`${base}/webhooks`, { method: 'POST', body: '{}' })).status, 401);
});

const webhook = async (event, source = {}) => {
  const { secret: key } = await register();
  const body = {
    data: { payload: [], event },
    source: { url: shopUrl, appVersion: '4.1.0', shopId, ...source },
  };
  return (await post('/webhooks', body, key, { 'sw-version': '6.7.12.0' })).status;
};

test('stores address and versions of the shop, nothing else', async () => {
  for (const event of ['app.installed', 'app.updated', 'app.activated']) {
    assert.equal(await webhook(event), 204);
  }
  assert.equal(saved.length, 3);
  assert.deepEqual(saved[0], {
    id: `shopware-app:${shopId}`,
    platform: 'shopware-app',
    url: `${shopUrl}/`,
    version: '4.1.0',
    platformVersion: '6.7.12.0',
  });
});

test('deletes the record when the app is deleted and ignores other events', async () => {
  assert.equal(await webhook('app.deactivated'), 204);
  assert.deepEqual(saved, []);
  assert.equal(await webhook('app.deleted'), 204);
  assert.deepEqual(saved, [`shopware-app:${shopId}`]);
});

test('asks Shopware to send again if HubSpot fails, but registers anyway', async () => {
  fails = true;
  assert.equal(await webhook('app.installed'), 503);
  assert.equal((await register()).status, 200);
  fails = false;
  assert.equal(await webhook('app.installed', { url: 'ftp://x' }), 400);
});

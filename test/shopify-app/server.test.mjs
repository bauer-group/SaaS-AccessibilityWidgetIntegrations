/** Runs the server of the Shopify app and checks what the App Store review checks, too. */
import assert from 'node:assert/strict';
import { createHmac } from 'node:crypto';
import { createServer } from 'node:http';
import { after, before, test } from 'node:test';
import { createHandler } from '../../packages/shop/shopify-app/server/app.mjs';

const apiKey = 'client-id-123';
const secret = 'test-secret';
const shop = 'example-shop.myshopify.com';
const logs = [];
let base;
let server;

before(async () => {
  server = createServer(createHandler({ apiKey, secret, log: (...entry) => logs.push(entry) }));
  await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
  base = `http://127.0.0.1:${server.address().port}`;
});
after(() => server.close());

const encode = (data) => Buffer.from(JSON.stringify(data)).toString('base64url');
const now = Math.floor(Date.now() / 1000);

function token(claims = {}, { header = { alg: 'HS256', typ: 'JWT' }, key = secret } = {}) {
  const payload = {
    iss: `https://${shop}/admin`,
    dest: `https://${shop}`,
    aud: apiKey,
    exp: now + 60,
    nbf: now,
    ...claims,
  };
  const data = `${encode(header)}.${encode(payload)}`;
  return `${data}.${createHmac('sha256', key).update(data).digest('base64url')}`;
}

const setup = (value) =>
  fetch(`${base}/api/setup`, value ? { headers: { Authorization: `Bearer ${value}` } } : {});

test('a valid ID token gets the link that switches the panel on', async () => {
  const response = await setup(token());
  assert.equal(response.status, 200);
  assert.deepEqual(await response.json(), {
    embed: 'accessibility-panel',
    editorUrl: `https://${shop}/admin/themes/current/editor?context=apps&template=index&activateAppId=${apiKey}/accessibility-panel`,
  });
});

const rejected = {
  'no token': undefined,
  'a foreign signature': token({}, { key: 'other' }),
  'an unsigned token': `${encode({ alg: 'none' })}.${encode({ aud: apiKey })}.x`,
  'another algorithm': token({}, { header: { alg: 'HS512' } }),
  'padded parts': `${token()}=`,
  'an expired token': token({ exp: now - 60 }),
  'a token from the future': token({ nbf: now + 60 }),
  'a token without expiry': token({ exp: undefined }),
  'a token for another app': token({ aud: 'other' }),
  'a foreign host': token({ dest: 'https://evil.example', iss: 'https://evil.example/admin' }),
  'an issuer of another shop': token({ iss: 'https://other.myshopify.com/admin' }),
};
for (const [name, value] of Object.entries(rejected)) {
  test(`rejects ${name}`, async () => assert.equal((await setup(value)).status, 401));
}

test('only the admin of the shop may frame the page', async () => {
  const response = await fetch(`${base}/?shop=${shop}&locale=de-DE`);
  assert.equal(
    response.headers.get('content-security-policy'),
    `frame-ancestors https://${shop} https://admin.shopify.com;`,
  );
  const html = await response.text();
  assert.match(html, /<html lang="de" /);
  assert.ok(html.indexOf('app-bridge.js') < html.indexOf('polaris-2.js'));
});

for (const query of ['', '?shop=evil.example', '?shop=a.myshopify.com%20https://evil.example']) {
  test(`nobody may frame the page for "${query}"`, async () => {
    const response = await fetch(`${base}/${query}`);
    assert.equal(response.headers.get('content-security-policy'), "frame-ancestors 'none';");
  });
}

test('the page follows the language of the Shopify admin', async () => {
  for (const [locale, attributes] of Object.entries({
    'de-DE': 'lang="de" dir="ltr"',
    'pt-BR': 'lang="pt-BR" dir="ltr"',
    pt: 'lang="pt-PT" dir="ltr"',
    'zh-TW': 'lang="zh-TW" dir="ltr"',
    ar: 'lang="ar" dir="rtl"',
    nb: 'lang="en" dir="ltr"',
    constructor: 'lang="en" dir="ltr"',
  })) {
    for (const path of [`?shop=${shop}&`, '?', 'privacy?']) {
      const html = await (await fetch(`${base}/${path}locale=${locale}`)).text();
      assert.ok(html.includes(`<html ${attributes}>`), `${path}${locale}`);
      assert.doesNotMatch(html, /undefined|\{\w+\}/);
    }
  }
});

test('the privacy notice is public', async () => {
  for (const [locale, title] of [
    ['de', 'Datenschutz'],
    ['en', 'Privacy'],
  ]) {
    const response = await fetch(`${base}/privacy?locale=${locale}`);
    assert.equal(response.headers.get('content-security-policy'), "frame-ancestors 'none';");
    assert.match(await response.text(), new RegExp(`<h1>${title}</h1>`));
  }
});

function webhook(body, signature = createHmac('sha256', secret).update(body).digest('base64')) {
  return fetch(`${base}/webhooks`, {
    method: 'POST',
    body,
    headers: {
      'Content-Type': 'application/json',
      'X-Shopify-Topic': 'customers/redact',
      ...(signature && { 'X-Shopify-Hmac-Sha256': signature }),
    },
  });
}

test('confirms signed privacy webhooks without logging customer data', async () => {
  const response = await webhook('{"customer":{"email":"john@example.com"}}');
  assert.equal(response.status, 200);
  assert.ok(!JSON.stringify(logs).includes('john'));
});

test('answers 401 to webhooks that are not from Shopify', async () => {
  assert.equal((await webhook('{}', null)).status, 401);
  assert.equal((await webhook('{}', 'wrong')).status, 401);
  assert.equal((await webhook('[]')).status, 401);
  assert.equal((await webhook(' {}')).status, 401);
});

test('link checkers that ask with HEAD get the same answer as with GET', async () => {
  for (const path of ['/', `/?shop=${shop}`, '/privacy', '/health', '/api/setup', '/webhooks']) {
    const [head, get] = await Promise.all(
      ['HEAD', 'GET'].map((method) => fetch(base + path, { method })),
    );
    assert.equal(head.status, get.status, path);
    assert.equal(head.headers.get('content-type'), get.headers.get('content-type'), path);
    assert.equal(await head.text(), '', path);
  }
});

test('unknown addresses are not found', async () => {
  for (const path of ['/server/index.mjs', '/constructor', '/webhooks']) {
    assert.equal((await fetch(base + path)).status, 404, path);
  }
});

test('does not start without the credentials', () => {
  assert.throws(() => createHandler({ apiKey, secret: '' }));
  assert.throws(() => createHandler({ apiKey: undefined, secret }));
});

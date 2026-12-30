/** Sends reports as the plugins do and checks what arrives at HubSpot. */
import assert from 'node:assert/strict';
import { createServer } from 'node:http';
import { test } from 'node:test';
import { INSTALLATION_TEXTS } from '../../config/installation-texts.mjs';
import { createHandler } from '../../services/app-server/server/app.mjs';
import { createHubSpot } from '../../services/app-server/server/hubspot.mjs';
import {
  CONSENT_TEXTS,
  clientOf,
  createLimit,
  createOrder,
  installationRoutes,
  mailboxOf,
} from '../../services/app-server/server/installations.mjs';

const id = '0b0e7a52-6f3f-4c39-9d4e-1a2b3c4d5e6f';
const report = {
  event: 'active',
  id,
  platform: 'wordpress',
  url: 'https://shop.example/blog/?token=secret#top',
  version: '4.1.0',
  platformVersion: '6.7.1',
  email: 'admin@shop.example',
  language: 'de',
  offers: false,
};

/** A HubSpot that remembers the calls; `answers` maps "METHOD path" to [status, body]. */
function fakeHubSpot(answers = {}) {
  const calls = [];
  const fetch = async (url, { method, body, headers }) => {
    const { host, pathname, search } = new URL(url);
    calls.push({ method, host, path: pathname, search, body: body && JSON.parse(body), headers });
    const [, answer] = Object.entries(answers).find(([key]) => {
      const [verb, end] = key.split(' ');
      return verb === method && pathname.endsWith(end);
    }) ?? [null, [200, { results: [{ id: '77', new: false }] }]];
    return new Response(answer[1] === undefined ? null : JSON.stringify(answer[1]), {
      status: answer[0],
    });
  };
  return { calls, fetch };
}

const notAsked = [200, { results: [] }];
const company = (properties = {}) => [200, { id: '77', properties }];

async function start(t, answers, { form = true, ...options } = {}) {
  const logs = [];
  const log = (...entry) => logs.push(entry);
  const { calls, fetch: fakeFetch } = fakeHubSpot(answers);
  const hubspot = createHubSpot({
    token: 'token-1',
    ...(form && { portalId: '1', formId: 'form', subscriptionId: '9' }),
    fetch: fakeFetch,
  });
  const routes = installationRoutes({ hubspot, log, ...options });
  const server = createServer(createHandler({ '/installations': routes }, log));
  await new Promise((resolve) => server.listen(0, '127.0.0.1', resolve));
  t.after(() => server.close());
  const url = `http://127.0.0.1:${server.address().port}/installations`;
  const post = async (body, headers) =>
    (await fetch(url, { method: 'POST', body: JSON.stringify(body), headers })).status;
  return { calls, logs, post, hubspot, url };
}

test('stores an installation as a company, without a contact', async (t) => {
  const { calls, logs, post } = await start(t, {
    'POST /upsert': [200, { results: [{ id: '77', new: true }] }],
  });
  assert.equal(await post(report), 204);
  assert.deepEqual(
    calls.map(({ method, path }) => `${method} ${path}`),
    ['POST /crm/objects/2026-09/companies/batch/upsert', 'PATCH /crm/objects/2026-09/companies/77'],
  );
  const [input] = calls[0].body.inputs;
  assert.equal(input.idProperty, 'accessibility_id');
  assert.equal(input.id, id);
  const { accessibility_reported_at: reportedAt, ...properties } = input.properties;
  assert.ok(Date.now() - Date.parse(reportedAt) < 60_000);
  assert.deepEqual(properties, {
    accessibility_id: id,
    website: 'https://shop.example/blog/',
    accessibility_platform: 'wordpress',
    accessibility_version: '4.1.0',
    accessibility_platform_version: '6.7.1',
    accessibility_email: 'admin@shop.example',
    accessibility_language: 'de',
  });
  assert.deepEqual(calls[1].body.properties, { name: 'shop.example', domain: 'shop.example' });
  assert.equal(calls[0].headers.Authorization, 'Bearer token-1');
  assert.doesNotMatch(JSON.stringify(logs), /shop\.example|0b0e7a52/);
});

test('a later report leaves the name of the company alone', async (t) => {
  const { calls, post } = await start(t);
  assert.equal(await post(report), 204);
  assert.equal(calls.length, 1);
});

test('offers go through the form, with the text that the administrator saw', async (t) => {
  const { calls, post } = await start(t, { 'POST /search': notAsked });
  assert.equal(await post({ ...report, offers: true }), 204);
  assert.deepEqual(calls.at(-1).body.properties, { accessibility_offers: report.email });
  const form = calls.at(-2);
  assert.equal(
    `${form.host}${form.path}`,
    'api.hsforms.com/submissions/v3/integration/secure/submit/1/form',
  );
  assert.deepEqual(form.body.fields, [{ objectTypeId: '0-1', name: 'email', value: report.email }]);
  const { consent } = form.body.legalConsentOptions;
  assert.equal(consent.communications[0].subscriptionTypeId, 9);
  assert.equal(consent.communications[0].text, INSTALLATION_TEXTS.offers.de);
  assert.deepEqual(CONSENT_TEXTS, INSTALLATION_TEXTS.offers);
});

test('a refused address for offers does not stop the notices, a missing form neither', async (t) => {
  const refused = await start(t, {
    'POST /search': notAsked,
    'POST /form': [400, { errorType: 'BLOCKED_EMAIL' }],
  });
  assert.equal(await refused.post({ ...report, offers: true }), 204);
  assert.deepEqual(refused.calls.at(-1).body.properties, { accessibility_offers: report.email });
  const without = await start(t, {}, { form: false });
  assert.equal(await without.post({ ...report, offers: true }), 204);
  assert.equal(without.logs[0][0], 'error');
});

test('removing empties our fields and deletes the company', async (t) => {
  const { calls, post } = await start(t, { [`GET /${id}`]: company(), 'DELETE /77': [204] });
  assert.equal(await post({ event: 'removed', id }), 204);
  assert.deepEqual(
    calls.map(({ method }) => method),
    ['GET', 'PATCH', 'DELETE'],
  );
  assert.equal(calls[1].body.properties.accessibility_email, '');
  // Until the company is gone, a second try must find it.
  assert.ok(!('accessibility_id' in calls[1].body.properties));
});

test('a deletion that HubSpot refuses is not reported as done', async (t) => {
  const { post } = await start(t, { [`GET /${id}`]: company(), 'DELETE /77': [500, {}] });
  assert.equal(await post({ event: 'removed', id }), 503);
});

for (const [name, properties] of Object.entries({
  contacts: { num_associated_contacts: '1' },
  deals: { num_associated_deals: '2' },
  'a merged record': { hs_merged_object_ids: '5;6' },
  'one contact, although offers were requested': {
    accessibility_offers: 'a@b.example',
    num_associated_contacts: '1',
  },
})) {
  test(`removing keeps a company with ${name}`, async (t) => {
    const { calls, post } = await start(t, { [`GET /${id}`]: company(properties) });
    assert.equal(await post({ event: 'removed', id }), 204);
    assert.deepEqual(
      calls.map(({ method }) => method),
      ['GET', 'PATCH'],
    );
    const { website, accessibility_id, accessibility_email } = calls[1].body.properties;
    assert.deepEqual([website, accessibility_id, accessibility_email], ['', '', '']);
  });
}

test('a report that the end of the notices has overtaken is not stored', async (t) => {
  const { calls, post } = await start(t, { [`GET /${id}`]: [404, {}] });
  assert.equal(await post({ event: 'removed', id }), 204);
  assert.equal(await post(report), 409);
  assert.equal(calls.length, 1);
  assert.equal(await post({ ...report, id: id.replace(/^./, '9') }), 204);
});

test('after a failed deletion, the same installation can agree again', async (t) => {
  const { post } = await start(t, { [`GET /${id}`]: [500, {}] });
  assert.equal(await post({ event: 'removed', id }), 503);
  assert.equal(await post(report), 204);
});

test('messages of one installation wait for each other, also after a failure', async () => {
  const order = createOrder(1000);
  const steps = [];
  const step = (name, fails) => async () => {
    steps.push(`${name} starts`);
    await new Promise((resolve) => setTimeout(resolve, 20));
    steps.push(`${name} ends`);
    if (fails) throw new Error(name);
  };
  const first = order.active('a', step('report', true));
  await new Promise(setImmediate);
  const results = await Promise.allSettled([
    first,
    order.removed('a', step('end')),
    order.active('b', step('other')),
    order.active('a', step('late')),
  ]);
  assert.deepEqual(
    results.map(({ status, value }) => value ?? status),
    ['rejected', 'fulfilled', true, false],
  );
  assert.deepEqual(
    steps.filter((name) => !name.startsWith('other')),
    ['report starts', 'report ends', 'end starts', 'end ends'],
  );
});

test('nobody is asked to confirm offers after the end of the notices', async () => {
  const order = createOrder(1000);
  const steps = [];
  let end;
  const isInTime = await order.active(
    'a',
    async () => {
      steps.push('save');
      end = order.removed('a', async () => steps.push('remove'));
    },
    async () => steps.push('offers'),
  );
  await end;
  assert.equal(isInTime, false);
  assert.deepEqual(steps, ['save', 'remove']);
});

test('a failed end does not take back another one', async () => {
  const order = createOrder(1000);
  const failed = order.removed('a', async () => {
    throw new Error('HubSpot');
  });
  const done = order.removed('a', async () => {});
  await assert.rejects(failed);
  await done;
  assert.equal(await order.active('a', assert.fail), false);
});

test('removing something unknown is fine', async (t) => {
  const { calls, post } = await start(t, { [`GET /${id}`]: [404, {}] });
  assert.equal(await post({ event: 'removed', id }), 204);
  assert.equal(calls.length, 1);
});

test('takes every address and version that the plugins can send', async (t) => {
  const { post } = await start(t);
  for (const email of ["o'brien@shop.example", 'info@müller.example', 'a+b@shop.co.uk']) {
    assert.equal(await post({ ...report, email }), 204, email);
  }
  for (const version of ['4.1.0', '4.1.0-rc.1+5', 'dev-main', 'dev-feature/x', 'UNKNOWN']) {
    assert.equal(await post({ ...report, version }), 204, version);
  }
});

test('refuses everything that is not a proper report', async (t) => {
  const { calls, post, url } = await start(t);
  const wrong = [
    null,
    [],
    'text',
    { ...report, id: '1' },
    { ...report, event: 'other' },
    { ...report, platform: 'shopware-app' },
    { ...report, url: 'javascript:alert(1)' },
    { ...report, url: 'https://user:secret@shop.example/' },
    { ...report, url: `https://shop.example/${'a'.repeat(255)}` },
    { ...report, version: '<script>' },
    { ...report, version: '=1+1' },
    { ...report, platformVersion: 6 },
    { ...report, email: 'a@b.de,c@d.de' },
    { ...report, email: undefined },
    { ...report, email: 'admin@localhost' },
    { ...report, email: '@shop.example' },
    { ...report, email: 'a@b@shop.example' },
    { ...report, email: 'ａdmin@shop.example' },
    { ...report, language: 'german' },
    { ...report, language: ['de'] },
    { ...report, offers: 'yes' },
  ];
  for (const body of wrong) assert.equal(await post(body), 400, JSON.stringify(body));
  const large = await fetch(url, { method: 'POST', body: 'x'.repeat(1024 * 1024 + 1) });
  assert.equal(large.status, 413);
  assert.equal(calls.length, 0);
});

test('asks to try later if HubSpot fails, and logs no data', async (t) => {
  for (const status of [207, 401, 429, 500]) {
    const { logs, post } = await start(t, {
      'POST /upsert': [status, { errors: [{ category: 'X', message: report.email }] }],
    });
    assert.equal(await post(report), 503);
    assert.doesNotMatch(JSON.stringify(logs), /shop\.example/);
  }
});

test('one client can send only a few reports', async (t) => {
  const { post } = await start(t, {}, { limit: 2 });
  const from = (address) => ({ 'X-Forwarded-For': `1.1.1.1, ${address}` });
  assert.equal(await post(report, from('2.2.2.2')), 204);
  assert.equal(await post(report, from('2.2.2.2')), 204);
  assert.equal(await post(report, from('2.2.2.2')), 429);
  assert.equal(await post(report, from('3.3.3.3')), 204);
});

test('nobody can fill a mailbox with requests to confirm', async (t) => {
  const forms = (calls) => calls.filter(({ path }) => path.endsWith('/form')).length;
  const asked = await start(t, { 'POST /search': [200, { results: [{ id: '5' }] }] });
  assert.equal(await asked.post({ ...report, offers: true }), 204);
  assert.equal(forms(asked.calls), 0);

  const { calls, post } = await start(t, { 'POST /search': notAsked });
  const send = (number, email) =>
    post({ ...report, id: id.replace(/^./, String(number)), email, offers: true });
  assert.equal(await send(1, 'admin@shop.example'), 204);
  assert.equal(await send(2, 'Admin+x@shop.example'), 204);
  assert.equal(forms(calls), 1);
  for (const number of [3, 4, 5, 6]) {
    assert.equal(await send(number, `admin@shop${number}.example`), 204);
  }
  assert.equal(await send(7, 'admin@shop7.example'), 429);
  assert.equal(forms(calls), 5);
});

test('other spellings of one address count as the same', async (t) => {
  const { calls, post } = await start(t, { 'POST /search': notAsked });
  const spellings = [
    'a@m%C3%BCller.example',
    'a@müller.example',
    'a@MÜLLER.example',
    'a@xn--mller-kva.example',
    'a@ｍüller｡example',
  ];
  for (const [index, email] of spellings.entries()) {
    const other = id.replace(/^./, String(index + 1));
    assert.equal(await post({ ...report, id: other, email, offers: true }), 204, email);
  }
  const forms = calls.filter(({ path }) => path.endsWith('/form'));
  assert.deepEqual(
    forms.map(({ body }) => body.fields[0].value),
    ['a@xn--mller-kva.example'],
  );
});

test('knows the addresses that reach the same mailbox', async (t) => {
  for (const [email, mailbox] of [
    ['Admin+x+y@shop.example', 'admin@shop.example'],
    ['a.d.min@shop.example', 'a.d.min@shop.example'],
    ['V.ic.tim+1@GMAIL.com', 'victim@gmail.com'],
    ['victim@googlemail.com', 'victim@gmail.com'],
    ['+tag@shop.example', '+tag@shop.example'],
  ]) {
    assert.equal(mailboxOf(email), mailbox);
  }
  const { calls, post } = await start(t, { 'POST /search': notAsked, [`GET /${id}`]: company() });
  const forms = () => calls.filter(({ path }) => path.endsWith('/form'));
  assert.equal(await post({ ...report, email: 'v.ictim+1@gmail.com', offers: true }), 204);
  // The e-mail goes to the address as it was entered, and HubSpot keeps the common name.
  assert.equal(forms()[0].body.fields[0].value, 'v.ictim+1@gmail.com');
  assert.deepEqual(calls.at(-1).body.properties, { accessibility_offers: 'victim@gmail.com' });
  assert.equal(
    calls.find(({ path }) => path.endsWith('/search')).body.filterGroups[0].filters[0].value,
    'victim@gmail.com',
  );

  // An end deletes the record in HubSpot, but does not allow a second e-mail.
  assert.equal(await post({ event: 'removed', id }), 204);
  const other = id.replace(/^./, '1');
  assert.equal(await post({ ...report, id: other, email: 'vic.tim@gmail.com', offers: true }), 204);
  assert.equal(forms().length, 1);
});

test('the log never has the ID, whatever fails in HubSpot', async (t) => {
  const failing = {
    upsert: { 'POST /upsert': [500, {}] },
    search: { 'POST /search': [500, {}] },
    form: { 'POST /search': notAsked, 'POST /form': [500, {}] },
    mark: { 'POST /search': notAsked, [`PATCH /${id}`]: [500, {}] },
    read: { [`GET /${id}`]: [500, {}] },
    empty: { [`GET /${id}`]: company(), 'PATCH /77': [500, {}] },
    delete: { [`GET /${id}`]: company(), 'DELETE /77': [500, {}] },
  };
  for (const [step, answers] of Object.entries(failing)) {
    const { logs, post } = await start(t, answers);
    const isEnd = ['read', 'empty', 'delete'].includes(step);
    const message = isEnd ? { event: 'removed', id } : { ...report, offers: true };
    assert.equal(await post(message), 503, step);
    assert.ok(logs.length, step);
    assert.doesNotMatch(JSON.stringify(logs), /0b0e7a52|shop\.example/, step);
  }
});

test('a wish for offers that HubSpot missed is asked again', async (t) => {
  const answers = { 'POST /search': notAsked, 'POST /form': [500, {}] };
  const { calls, post } = await start(t, answers);
  assert.equal(await post({ ...report, offers: true }), 503);
  answers['POST /form'] = [200, {}];
  assert.equal(await post({ ...report, offers: true }), 204);
  assert.deepEqual(calls.at(-1).body.properties, { accessibility_offers: report.email });
});

test('counts the client that our proxy names, and only believes its header', () => {
  const socket = { remoteAddress: '10.0.0.1' };
  const headers = { 'cf-connecting-ip': '9.9.9.9', 'x-forwarded-for': '1.1.1.1, 2.2.2.2' };
  assert.equal(clientOf({ headers, socket }), '2.2.2.2');
  assert.equal(clientOf({ headers, socket }, 'cf-connecting-ip'), '9.9.9.9');
  assert.equal(clientOf({ headers: {}, socket }), '10.0.0.1');
  const network = (address) => clientOf({ headers: { 'x-forwarded-for': address }, socket });
  assert.equal(network('2001:db8:1:2:3:4:5:6'), '2001:db8:1:2');
  assert.equal(network('2001:db8:1:2::9'), '2001:db8:1:2');
  assert.equal(network('2001:db8::9'), '2001:db8:0:0');
  assert.equal(network('::ffff:1.2.3.4'), '::ffff:1.2.3.4');
});

test('a flood of clients does not lock out the others', () => {
  const isAllowed = createLimit(2);
  for (let client = 0; client < 10_050; client++) assert.ok(isAllowed(client));
  assert.ok(isAllowed(10_049));
  assert.ok(!isAllowed(10_049));
  assert.ok(isAllowed('new'));
});

test('creates the missing fields once', async () => {
  const { calls, fetch: fakeFetch } = fakeHubSpot({
    'GET /accessibility_id': [404, {}],
    'GET /accessibility_reported_at': [404, {}],
    'POST /groups': [409, {}],
  });
  await createHubSpot({ token: 'x', fetch: fakeFetch }).prepare();
  const created = calls.filter(({ method }) => method === 'POST').map(({ body }) => body);
  assert.deepEqual(
    created.map(({ name, type, hasUniqueValue }) => [name, type, hasUniqueValue]),
    [
      ['accessibility_widget', undefined, undefined],
      ['accessibility_id', 'string', true],
      ['accessibility_reported_at', 'datetime', undefined],
    ],
  );
  const ready = fakeHubSpot();
  await createHubSpot({ token: 'x', fetch: ready.fetch }).prepare();
  assert.ok(ready.calls.every(({ method }) => method === 'GET'));
});

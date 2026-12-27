/** Runs the script of the app's page against a stubbed App Bridge and checks what the merchant sees. */
import assert from 'node:assert/strict';
import { test } from 'node:test';
import { setTimeout as wait } from 'node:timers/promises';
import { Window } from 'happy-dom';
import { EMBED_HANDLE, homePage } from '../../services/app-server/server/shopify/pages.mjs';

const editorUrl = 'https://demo.myshopify.com/admin/themes/current/editor';

test('shows the setup steps only while the panel is switched off', async () => {
  const { document } = new Window();
  document.documentElement.innerHTML = homePage('client-id', 'en').replace(
    /<script.*?<\/script>/g,
    '',
  );
  const visible = () =>
    ['loading', 'error', 'active', 'inactive', 'setup'].filter(
      (id) => !document.getElementById(id).hidden,
    );
  assert.deepEqual(visible(), ['loading']);

  let extensions;
  const window = {
    shopify: { idToken: async () => 'token', app: { extensions: async () => extensions() } },
  };
  Object.assign(globalThis, {
    window,
    document,
    fetch: async () => Response.json({ embed: EMBED_HANDLE, editorUrl }),
  });
  const embedIs = (status) => () => [
    { type: 'theme_app_extension', activations: [{ handle: EMBED_HANDLE, status }] },
  ];

  extensions = embedIs('available');
  await import('../../services/app-server/server/shopify/client.mjs');
  await wait(50);
  assert.deepEqual(visible(), ['inactive', 'setup']);

  /** The merchant returns from the theme editor. */
  const comeBack = async () => {
    document.dispatchEvent(new document.defaultView.Event('visibilitychange'));
    await wait(50);
  };
  extensions = embedIs('active');
  await comeBack();
  assert.deepEqual(visible(), ['active']);
  assert.equal(document.querySelector('#active [data-editor]').href, editorUrl);

  extensions = () => Promise.reject(new Error('no connection'));
  await comeBack();
  assert.deepEqual(visible(), ['error']);
});

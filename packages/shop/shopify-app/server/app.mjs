/** Request handler of the app. It keeps no state and stores nothing. */
import { readFileSync } from 'node:fs';
import { EMBED_HANDLE, homePage, languageOf, outsidePage, privacyPage } from './pages.mjs';
import { isShop, isWebhook, shopOfToken } from './shopify.mjs';

const MAX_BODY = 1024 * 1024;
const CLIENT = readFileSync(new URL('./client.mjs', import.meta.url));

async function readBody(request) {
  const chunks = [];
  let size = 0;
  for await (const chunk of request) {
    size += chunk.length;
    if (size > MAX_BODY) return null;
    chunks.push(chunk);
  }
  return Buffer.concat(chunks);
}

function send(response, status, type, body = '', headers = {}) {
  response.writeHead(status, {
    'Content-Type': `${type}; charset=utf-8`,
    'X-Content-Type-Options': 'nosniff',
    'Referrer-Policy': 'no-referrer',
    ...headers,
  });
  response.end(body);
}

/** Only the admin of the shop may frame the page; Shopify checks this during the review. */
const sendHtml = (response, body, frameAncestors = "'none'") =>
  send(response, 200, 'text/html', body, {
    'Cache-Control': 'no-store',
    'Content-Security-Policy': `frame-ancestors ${frameAncestors};`,
  });

const sendJson = (response, status, data) =>
  send(response, status, 'application/json', JSON.stringify(data), { 'Cache-Control': 'no-store' });

export function createHandler({ apiKey, secret, log = () => {} }) {
  if (!apiKey || !secret) throw new Error('SHOPIFY_API_KEY and SHOPIFY_API_SECRET must be set');

  function home(url, response) {
    const shop = url.searchParams.get('shop');
    const lang = languageOf(url.searchParams.get('locale'));
    if (!isShop(shop)) return sendHtml(response, outsidePage(lang));
    sendHtml(response, homePage(apiKey, lang), `https://${shop} https://admin.shopify.com`);
  }

  function setup(request, response) {
    const token = request.headers.authorization?.replace(/^Bearer /, '');
    const shop = shopOfToken(token, { apiKey, secret });
    if (!shop) return sendJson(response, 401, { error: 'invalid token' });
    const embed = `${encodeURIComponent(apiKey)}/${EMBED_HANDLE}`;
    sendJson(response, 200, {
      embed: EMBED_HANDLE,
      editorUrl: `https://${shop}/admin/themes/current/editor?context=apps&template=index&activateAppId=${embed}`,
    });
  }

  /** The mandatory privacy webhooks. The app stores no data, so confirming them is all there is to do. */
  async function webhook(request, response) {
    const body = await readBody(request);
    if (!body) return send(response, 413, 'text/plain');
    if (!isWebhook(secret, body, request.headers['x-shopify-hmac-sha256'])) {
      log('warn', 'webhook rejected');
      return send(response, 401, 'text/plain');
    }
    log('info', 'webhook confirmed', { topic: String(request.headers['x-shopify-topic']) });
    send(response, 200, 'text/plain');
  }

  const routes = {
    'GET /': (request, response, url) => home(url, response),
    'GET /api/setup': setup,
    'GET /client.mjs': (request, response) =>
      send(response, 200, 'text/javascript', CLIENT, { 'Cache-Control': 'no-cache' }),
    'GET /health': (request, response) => send(response, 200, 'text/plain', 'ok'),
    'GET /privacy': (request, response, url) =>
      sendHtml(response, privacyPage(languageOf(url.searchParams.get('locale')))),
    'POST /webhooks': webhook,
  };

  return async (request, response) => {
    try {
      const url = URL.parse(request.url, 'http://localhost');
      // Node leaves the body out of answers to HEAD by itself.
      const method = request.method === 'HEAD' ? 'GET' : request.method;
      const key = `${method} ${url?.pathname}`;
      if (!Object.hasOwn(routes, key)) return send(response, 404, 'text/plain', 'Not found');
      await routes[key](request, response, url);
    } catch (error) {
      log('error', 'request failed', { error: error.stack });
      if (response.headersSent) response.destroy();
      else send(response, 500, 'text/plain');
    }
  };
}

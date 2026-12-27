/** The Shopify app: its page in the admin, the privacy notice and the mandatory webhooks. Stores nothing. */
import { readFileSync } from 'node:fs';
import { readBody, send, sendJson } from '../http.mjs';
import { EMBED_HANDLE, homePage, languageOf, outsidePage, privacyPage } from './pages.mjs';
import { isShop, isWebhook, shopOfToken } from './signatures.mjs';

const CLIENT = readFileSync(new URL('./client.mjs', import.meta.url));

/** Only the admin of the shop may frame the page; Shopify checks this during the review. */
const sendHtml = (response, body, frameAncestors = "'none'") =>
  send(response, 200, 'text/html', body, {
    'Cache-Control': 'no-store',
    'Content-Security-Policy': `frame-ancestors ${frameAncestors};`,
  });

export function shopifyRoutes({ apiKey, secret, log = () => {} }) {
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

  return {
    'GET /': (request, response, url) => home(url, response),
    'GET /api/setup': setup,
    'GET /client.mjs': (request, response) =>
      send(response, 200, 'text/javascript', CLIENT, { 'Cache-Control': 'no-cache' }),
    'GET /privacy': (request, response, url) =>
      sendHtml(response, privacyPage(languageOf(url.searchParams.get('locale')))),
    'POST /webhooks': webhook,
  };
}

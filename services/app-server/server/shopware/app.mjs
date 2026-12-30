/**
 * The Shopware app. Shopware registers it during the installation and stops the installation if
 * this server does not answer. It asks for no permissions, so the keys for the shop's API that
 * come with the confirmation are of no use and are not kept.
 *
 * Shopware wants a secret per shop, and a different one with each new registration. The server has
 * no memory, so it derives two secrets from the app's secret and the ID of the shop and hands them
 * out in turn. Whoever got hold of one could only change the entry of that shop in our list: its ID
 * is random, and no secret gives access to the shop itself.
 */
import { createHmac } from 'node:crypto';
import { readBody, send, sendJson } from '../http.mjs';
import { isVersion, siteUrl } from '../installations.mjs';
import { matches, parseObject } from '../signatures.mjs';

const APP_NAME = 'BAUERGROUPAccessibilityWidgetApp';
const SHOP_ID = /^[\w-]{1,64}$/;
const SAVE = ['app.installed', 'app.updated', 'app.activated'];

const sign = (secret, data) => createHmac('sha256', secret).update(data).digest('hex');

export function shopwareRoutes({ secret, publicUrl, hubspot, log = () => {} }) {
  if (!secret || !publicUrl) throw new Error('SHOPWARE_APP_SECRET and PUBLIC_URL must be set');

  const secretsOf = (shopId) => [0, 1].map((turn) => sign(secret, `shop:${turn}:${shopId}`));
  const signer = (shopId, data, signature) =>
    typeof signature === 'string' && SHOP_ID.test(shopId)
      ? secretsOf(shopId).findIndex((key) => matches(key, data, 'hex', signature))
      : -1;

  function register(request, response, url) {
    const query = request.url.slice(request.url.indexOf('?') + 1);
    const signature = request.headers['shopware-app-signature'];
    const shopId = url.searchParams.get('shop-id');
    const shopUrl = url.searchParams.get('shop-url');
    const isValid =
      typeof signature === 'string' &&
      matches(secret, query, 'hex', signature) &&
      SHOP_ID.test(shopId) &&
      siteUrl(shopUrl);
    if (!isValid) return sendJson(response, 401, { error: 'invalid signature' });

    const shopSignature = request.headers['shopware-shop-signature'];
    const current = signer(shopId, query, shopSignature);
    if (shopSignature !== undefined && current === -1) {
      return sendJson(response, 401, { error: 'invalid shop signature' });
    }
    sendJson(response, 200, {
      proof: sign(secret, shopId + shopUrl + APP_NAME),
      secret: secretsOf(shopId)[current === 0 ? 1 : 0],
      confirmation_url: `${publicUrl}/shopware/confirm`,
    });
  }

  /** The body as an object if the shop that it names has signed it, otherwise null. */
  async function signedBody(request, shopIdOf) {
    const body = await readBody(request);
    const data = body && parseObject(body.toString('utf8'));
    const signature = request.headers['shopware-shop-signature'];
    return data && signer(shopIdOf(data), body, signature) !== -1 ? data : null;
  }

  async function confirm(request, response) {
    const data = await signedBody(request, (body) => body.shopId);
    if (!data) return send(response, 401, 'text/plain');
    send(response, 204, 'text/plain');
  }

  async function webhook(request, response) {
    const data = await signedBody(request, (body) => body.source?.shopId);
    if (!data) {
      log('warn', 'webhook rejected');
      return send(response, 401, 'text/plain');
    }
    const { shopId, url, appVersion } = data.source;
    const event = data.data?.event;
    const id = `shopware-app:${shopId}`;
    try {
      if (event === 'app.deleted') await hubspot?.remove(id);
      else if (SAVE.includes(event)) {
        const platformVersion = request.headers['sw-version'];
        const site = siteUrl(url);
        if (!site || !isVersion(appVersion) || !isVersion(platformVersion)) {
          return send(response, 400, 'text/plain');
        }
        const version = appVersion;
        await hubspot?.save({ id, platform: 'shopware-app', url: site, version, platformVersion });
      }
    } catch (error) {
      // Shopware sends it again.
      log('error', 'webhook not stored', { error: error.message });
      return send(response, 503, 'text/plain');
    }
    log('info', 'webhook confirmed', { event });
    send(response, 204, 'text/plain');
  }

  return { 'GET /register': register, 'POST /confirm': confirm, 'POST /webhooks': webhook };
}

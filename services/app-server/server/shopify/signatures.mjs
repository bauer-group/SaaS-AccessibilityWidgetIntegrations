/** Checks that a request comes from Shopify. Both checks use the app's client secret. */
import { createHmac, timingSafeEqual } from 'node:crypto';

const SHOP = /^[a-z0-9][a-z0-9-]*\.myshopify\.com$/;
const COMPACT_JWT = /^[\w-]+\.[\w-]+\.[\w-]+$/;
/** Tolerated difference between Shopify's clock and ours, in seconds. */
const LEEWAY = 10;

export const isShop = (value) => typeof value === 'string' && SHOP.test(value);

function matches(secret, data, encoding, signature) {
  const expected = Buffer.from(createHmac('sha256', secret).update(data).digest(encoding));
  const actual = Buffer.from(signature);
  return expected.length === actual.length && timingSafeEqual(expected, actual);
}

function parseObject(text) {
  try {
    const value = JSON.parse(text);
    return value && typeof value === 'object' && !Array.isArray(value) ? value : null;
  } catch {
    return null;
  }
}

/** A webhook counts only with a valid signature over the raw body and a JSON object in it. */
export function isWebhook(secret, rawBody, signature) {
  return (
    typeof signature === 'string' &&
    matches(secret, rawBody, 'base64', signature) &&
    rawBody.toString('utf8').startsWith('{') &&
    parseObject(rawBody.toString('utf8')) !== null
  );
}

/** The shop an ID token from App Bridge was issued for, or null if the token is not valid. */
export function shopOfToken(token, { apiKey, secret, now = Date.now() / 1000 }) {
  if (typeof token !== 'string' || !COMPACT_JWT.test(token)) return null;
  const [header, payload, signature] = token.split('.');
  const decode = (part) => parseObject(Buffer.from(part, 'base64url').toString('utf8'));

  if (decode(header)?.alg !== 'HS256') return null;
  if (!matches(secret, `${header}.${payload}`, 'base64url', signature)) return null;

  const { aud, dest, iss, exp, nbf } = decode(payload) ?? {};
  const shop = typeof dest === 'string' ? dest.replace(/^https:\/\//, '') : '';
  const isValid =
    aud === apiKey &&
    isShop(shop) &&
    dest === `https://${shop}` &&
    iss === `${dest}/admin` &&
    exp > now - LEEWAY &&
    nbf < now + LEEWAY;
  return isValid ? shop : null;
}

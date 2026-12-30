/** What the checks of all platforms have in common. */
import { createHmac, timingSafeEqual } from 'node:crypto';

export function matches(secret, data, encoding, signature) {
  const expected = Buffer.from(createHmac('sha256', secret).update(data).digest(encoding));
  const actual = Buffer.from(signature);
  return expected.length === actual.length && timingSafeEqual(expected, actual);
}

export function parseObject(text) {
  try {
    const value = JSON.parse(text);
    return value && typeof value === 'object' && !Array.isArray(value) ? value : null;
  } catch {
    return null;
  }
}

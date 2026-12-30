/**
 * Takes the reports of the extensions whose administrator agreed to receive security notices.
 * The address is public, so everything is checked, and one client can send only a few reports.
 */
import { createHash, randomBytes } from 'node:crypto';
import { isIPv6 } from 'node:net';
import { domainToASCII } from 'node:url';
import { readBody, send } from './http.mjs';

const PLATFORMS = ['wordpress', 'typo3', 'drupal', 'shopware', 'magento'];
const UUID = /^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i;
/** Also the name of a branch, such as dev-main: that is what Composer reports for a checkout. */
const VERSION = /^[0-9A-Za-z][0-9A-Za-z._/+-]{0,39}$/;
const EMAIL = /^[!#-'*+\-./0-9=?A-Z^-~]{1,64}@[a-z0-9-]+(\.[a-z0-9-]+)+$/;
const HOUR = 60 * 60 * 1000;
/** Web hosts run many sites behind one address. */
const REPORTS_PER_HOUR = 30;
/** Anyone can report a strange address, so nobody may use us to fill mailboxes. */
const CONFIRMATIONS_PER_HOUR = 100;
const CONFIRMATIONS_PER_CLIENT = 5;
/** An end of the notices deletes what HubSpot knows about it, so this copy remembers it as well. */
const SAME_MAILBOX = 30 * 24 * HOUR;
const MOST_CLIENTS = 10_000;
/** How long a report can still arrive after the end of the notices has overtaken it. */
const LATE = 10 * 60 * 1000;

/** The text the administrator agreed to; the same as `offers` in config/installation-texts.mjs. */
export const CONSENT_TEXTS = {
  en: 'Please also send me product updates and offers from BAUER GROUP for SaaS, software and IT services by e-mail. Voluntary, and I can unsubscribe at any time.',
  de: 'Bitte senden Sie mir auch Produkt-Updates und Angebote der BAUER GROUP zu SaaS, Software und IT-Services per E-Mail. Freiwillig und jederzeit abbestellbar.',
};

/** The address without anything that could be secret or personal, or null. */
export function siteUrl(value) {
  const url = typeof value === 'string' && value.length <= 255 ? URL.parse(value) : null;
  if (!url || !/^https?:$/.test(url.protocol) || url.username || url.password) return null;
  return url.origin + url.pathname;
}

/** The address with its domain in the one form that all spellings share, or null. */
export function emailAddress(value) {
  if (typeof value !== 'string' || value.length > 254) return null;
  const at = value.lastIndexOf('@');
  const email = `${value.slice(0, at)}@${domainToASCII(value.slice(at + 1))}`;
  return EMAIL.test(email) ? email : null;
}

/** One name for all addresses that reach the same mailbox: name+anything@, and dots at Gmail. */
export function mailboxOf(email) {
  const [name, domain] = email.toLowerCase().split('@');
  const base = name.replace(/(?<=.)\+.*/, '');
  return /^(gmail|googlemail)\.com$/.test(domain)
    ? `${base.replaceAll('.', '')}@gmail.com`
    : `${base}@${domain}`;
}

export const isVersion = (value) => typeof value === 'string' && VERSION.test(value);

/** The checked report, or null. */
export function parseReport(text) {
  let data;
  try {
    data = JSON.parse(text);
  } catch {
    return null;
  }
  if (typeof data?.id !== 'string' || !UUID.test(data.id)) return null;
  const id = data.id.toLowerCase();
  if (data.event === 'removed') return { event: 'removed', id };

  const { event, platform, version, platformVersion, language, offers } = data;
  const url = siteUrl(data.url);
  const email = emailAddress(data.email);
  const isValid =
    event === 'active' &&
    PLATFORMS.includes(platform) &&
    url &&
    isVersion(version) &&
    isVersion(platformVersion) &&
    email &&
    typeof language === 'string' &&
    /^[a-z]{2}$/.test(language) &&
    typeof offers === 'boolean';
  return isValid
    ? { event, id, platform, url, version, platformVersion, email, language, offers }
    : null;
}

/** Counts per client in the memory of this copy, for one period. */
export function createLimit(max, period = HOUR) {
  let counts = new Map();
  let start = Date.now();
  const isAllowed = (client) => {
    if (Date.now() - start > period) {
      counts = new Map();
      start = Date.now();
    }
    const count = (counts.get(client) ?? 0) + 1;
    counts.delete(client);
    counts.set(client, count);
    // A flood of clients must neither fill the memory nor lock out the others.
    if (counts.size > MOST_CLIENTS) counts.delete(counts.keys().next().value);
    return count <= max;
  };
  isAllowed.forget = (client) => counts.delete(client);
  return isAllowed;
}

/**
 * The last entry is the one that our proxy added; the client can invent all others, and any other
 * header. One line of IPv6 has 2^64 addresses, so the network counts.
 */
export function clientOf({ headers, socket }, header = 'x-forwarded-for') {
  const address = headers[header]?.split(',').at(-1).trim() || socket.remoteAddress;
  if (!isIPv6(address) || address.startsWith('::ffff:')) return address;
  const [start, end] = address.split('::');
  const left = start.split(':').filter(Boolean);
  const right = end?.split(':').filter(Boolean) ?? [];
  const zeros = Array(Math.max(0, 8 - left.length - right.length)).fill('0');
  return [...left, ...zeros, ...right].slice(0, 4).join(':');
}

/**
 * Handles the messages of one installation one after the other. An extension waits only 5 s for us,
 * so the end of the notices can come while we still store the report, or even before the report.
 * The memory of this copy: with several copies, a small gap stays.
 */
export function createOrder(period = LATE) {
  const running = new Map();
  /** ID → its last end. An object, so that a failed end takes back only itself. */
  const ended = new Map();
  const isEnded = (id) => Date.now() - ended.get(id)?.at < period;

  async function inOrder(id, action) {
    const previous = running.get(id);
    const current = (async () => {
      await previous?.catch(() => {});
      return action();
    })();
    running.set(id, current);
    try {
      return await current;
    } finally {
      if (running.get(id) === current) running.delete(id);
    }
  }

  return {
    /** Runs the steps until the notices end. False if they have ended, so this report is late. */
    active: (id, ...steps) =>
      inOrder(id, async () => {
        for (const step of steps) {
          if (isEnded(id)) return false;
          await step();
        }
        return true;
      }),
    async removed(id, action) {
      const end = { at: Date.now() };
      ended.delete(id);
      ended.set(id, end);
      if (ended.size > MOST_CLIENTS) ended.delete(ended.keys().next().value);
      try {
        await inOrder(id, action);
      } catch (error) {
        // The extension keeps the ID and can agree again with it.
        if (ended.get(id) === end) ended.delete(id);
        throw error;
      }
    },
  };
}

export function installationRoutes({
  hubspot,
  log = () => {},
  limit = REPORTS_PER_HOUR,
  clientHeader,
}) {
  const order = createOrder();
  const isAllowed = createLimit(limit);
  const isFirstForAddress = createLimit(1, SAME_MAILBOX);
  // Only a hash, so that no address stays in the memory. Nobody can compute it without the salt.
  const salt = randomBytes(32);
  const mayAskMore = createLimit(CONFIRMATIONS_PER_CLIENT);
  const isWithinTotal = createLimit(CONFIRMATIONS_PER_HOUR);

  async function report(request, response) {
    const client = clientOf(request, clientHeader);
    if (!isAllowed(client)) return send(response, 429, 'text/plain');
    const body = await readBody(request);
    if (!body) return send(response, 413, 'text/plain');
    const data = parseReport(body.toString('utf8'));
    if (!data) return send(response, 400, 'text/plain');

    try {
      if (data.event === 'removed') await order.removed(data.id, () => hubspot.remove(data.id));
      else {
        let isAsked = true;
        const isInTime = await order.active(
          data.id,
          () => hubspot.save(data),
          async () => {
            if (data.offers) isAsked = await offers(data, client);
          },
        );
        if (!isInTime) return send(response, 409, 'text/plain');
        if (!isAsked) return send(response, 429, 'text/plain');
      }
    } catch (error) {
      log('error', 'report not stored', { error: error.message });
      return send(response, 503, 'text/plain');
    }
    log('info', 'report stored', { event: data.event, platform: data.platform });
    send(response, 204, 'text/plain');
  }

  /** False if the extension has to try again later. */
  async function offers({ id, email, url, language }, client) {
    if (!hubspot.requestOffers) {
      log('error', 'offers requested, but no form is set up');
      return true;
    }
    const mailbox = mailboxOf(email);
    const key = createHash('sha256').update(salt).update(mailbox).digest('base64');
    if (!isFirstForAddress(key)) return true;
    if (!mayAskMore(client) || !isWithinTotal('all')) {
      isFirstForAddress.forget(key);
      log('warn', 'too many requests for offers');
      return false;
    }
    const consentText = CONSENT_TEXTS[language] ?? CONSENT_TEXTS.en;
    try {
      await hubspot.requestOffers({ id, email: email.toLowerCase(), mailbox, url, consentText });
    } catch (error) {
      if (error.status !== 400) {
        isFirstForAddress.forget(key);
        throw error;
      }
      log('warn', 'offers refused', { error: error.message });
    }
    return true;
  }

  return { 'POST /': report };
}

/**
 * The only place where installations are stored. Every installation is a company in HubSpot; the
 * address for security notices is a field of it, so it never becomes a marketing contact.
 * Who agrees to offers goes through a form instead: only there HubSpot sends the e-mail in which
 * the person confirms the consent (double opt-in).
 */
const API = 'https://api.hubapi.com';
const FORMS = 'https://api.hsforms.com/submissions/v3/integration/secure/submit';
const COMPANIES = '/crm/objects/2026-09/companies';
const PROPERTIES = '/crm/properties/2026-09/companies';
const GROUP = 'accessibility_widget';
const ID = 'accessibility_id';
const TIMEOUT = 8_000;

/** Our field → label in HubSpot. */
const FIELDS = {
  [ID]: 'Accessibility: installation ID',
  accessibility_platform: 'Accessibility: system',
  accessibility_version: 'Accessibility: version of the extension',
  accessibility_platform_version: 'Accessibility: version of the system',
  accessibility_email: 'Accessibility: e-mail for notices',
  accessibility_language: 'Accessibility: language',
  accessibility_reported_at: 'Accessibility: last report',
  accessibility_offers: 'Accessibility: asked to confirm offers',
};

export class HubSpotError extends Error {
  constructor(status, path, category) {
    // Never the whole answer: it can repeat the data that was sent.
    super(`HubSpot answered ${status} to ${path}${category ? ` (${category})` : ''}`);
    this.status = status;
    this.category = category;
  }
}

export function createHubSpot({
  token,
  portalId,
  formId,
  subscriptionId,
  fetch = globalThis.fetch,
}) {
  if (!token) throw new Error('HUBSPOT_ACCESS_TOKEN must be set');
  const hasForm = Boolean(portalId && formId && subscriptionId);

  async function call(method, url, body, path = url) {
    const response = await fetch(url.startsWith('/') ? API + url : url, {
      method,
      headers: {
        Authorization: `Bearer ${token}`,
        ...(body && { 'Content-Type': 'application/json' }),
      },
      body: body && JSON.stringify(body),
      signal: AbortSignal.timeout(TIMEOUT),
    });
    const data = await response.json().catch(() => null);
    // 207: the batch was accepted, but an entry in it failed.
    if (!response.ok || response.status === 207) {
      const error = data?.errors?.[0] ?? data;
      throw new HubSpotError(response.status, path, error?.category ?? error?.errorType);
    }
    return data;
  }

  const orNull = (status) => (error) => {
    if (error.status === status) return null;
    throw error;
  };

  /** Creates our fields in a new account. Copies of the server can start at the same time. */
  async function prepare() {
    const missing = [];
    for (const name of Object.keys(FIELDS)) {
      if (!(await call('GET', `${PROPERTIES}/${name}`).catch(orNull(404)))) missing.push(name);
    }
    if (!missing.length) return;
    await call('POST', `${PROPERTIES}/groups`, {
      name: GROUP,
      label: 'Accessibility Widget',
    }).catch(orNull(409));
    for (const name of missing) {
      const isDate = name === 'accessibility_reported_at';
      await call('POST', PROPERTIES, {
        groupName: GROUP,
        name,
        label: FIELDS[name],
        type: isDate ? 'datetime' : 'string',
        fieldType: isDate ? 'date' : 'text',
        ...(name === ID && { hasUniqueValue: true }),
      }).catch(orNull(409));
    }
  }

  async function save({ id, platform, url, version, platformVersion, email = '', language = '' }) {
    const { results } = await call('POST', `${COMPANIES}/batch/upsert`, {
      inputs: [
        {
          idProperty: ID,
          id,
          properties: {
            [ID]: id,
            website: url,
            accessibility_platform: platform,
            accessibility_version: version,
            accessibility_platform_version: platformVersion,
            accessibility_email: email,
            accessibility_language: language,
            accessibility_reported_at: new Date().toISOString(),
          },
        },
      ],
    });
    // Only at the first time: later the name belongs to whoever works with the record in HubSpot.
    if (results[0].new) {
      const { hostname } = new URL(url);
      const isDomain = /\.[a-z][a-z0-9-]+$/i.test(hostname);
      await call('PATCH', `${COMPANIES}/${results[0].id}`, {
        properties: { name: hostname, ...(isDomain && { domain: hostname }) },
      });
    }
  }

  async function remove(id) {
    const params = new URLSearchParams({
      idProperty: ID,
      properties: 'num_associated_contacts,num_associated_deals,hs_merged_object_ids',
    });
    const path = `${COMPANIES}/${encodeURIComponent(id)}?${params}`;
    const company = await call('GET', path, undefined, COMPANIES).catch(orNull(404));
    if (!company) return;
    const { num_associated_contacts, num_associated_deals, hs_merged_object_ids } =
      company.properties;
    // The record of a customer, or merged with one: it holds more than the installation. Also if the
    // only contact may come from our own form: a number does not tell whose contact it is.
    const isShared =
      Number(num_associated_contacts) || Number(num_associated_deals) || hs_merged_object_ids;
    // HubSpot can restore a deleted record for some time, so our fields are emptied before. The ID
    // stays until the record is gone: without it, a second try would find nothing to delete.
    const fields = ['website', ...Object.keys(FIELDS)].filter((name) => isShared || name !== ID);
    await call('PATCH', `${COMPANIES}/${company.id}`, {
      properties: Object.fromEntries(fields.map((name) => [name, ''])),
    });
    if (!isShared) await call('DELETE', `${COMPANIES}/${company.id}`);
  }

  /** HubSpot asks the person to confirm; only then the subscription counts. Asks a mailbox only once,
   *  whichever installation names it. */
  async function requestOffers({ id, email, mailbox, url, consentText }) {
    const filter = { propertyName: 'accessibility_offers', operator: 'EQ', value: mailbox };
    const asked = await call('POST', `${COMPANIES}/search`, {
      filterGroups: [{ filters: [filter] }],
      limit: 1,
    });
    if (asked.results.length) return;
    // 400: HubSpot refuses this address for good, so trying again would not help either.
    let refusal = null;
    await call(
      'POST',
      `${FORMS}/${portalId}/${formId}`,
      {
        fields: [{ objectTypeId: '0-1', name: 'email', value: email }],
        context: { pageUri: url, pageName: 'Accessibility Widget' },
        legalConsentOptions: {
          consent: {
            consentToProcess: true,
            text: consentText,
            communications: [
              { value: true, subscriptionTypeId: Number(subscriptionId), text: consentText },
            ],
          },
        },
      },
      'form',
    ).catch((error) => {
      if (error.status !== 400) throw error;
      refusal = error;
    });
    const company = `${COMPANIES}/${encodeURIComponent(id)}?idProperty=${ID}`;
    // The last argument keeps the ID out of the log.
    await call('PATCH', company, { properties: { accessibility_offers: mailbox } }, COMPANIES);
    if (refusal) throw refusal;
  }

  return { prepare, save, remove, requestOffers: hasForm ? requestOffers : null };
}

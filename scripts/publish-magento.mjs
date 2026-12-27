#!/usr/bin/env node
/**
 * Submits a release to the Adobe Commerce Marketplace, where every version is reviewed.
 *
 *   node scripts/publish-magento.mjs <version> <zip>
 *
 * Needs MAGENTO_EQP_APP_ID and MAGENTO_EQP_APP_SECRET. The first version is submitted by hand;
 * texts, pictures, user guide and prices of an update are copied from the version that is live.
 * The Marketplace is the memory: the script can run as often as it likes. While a version is in
 * review, a newer one waits, and a rejected version keeps failing until a newer one replaces it.
 *
 * API: https://developer.adobe.com/commerce/marketplace/guides/eqp/v1/packages
 */
import { openAsBlob, appendFileSync } from 'node:fs';
import { basename } from 'node:path';
import { fileURLToPath } from 'node:url';
import { setTimeout as sleep } from 'node:timers/promises';
import { STORES, compareVersions, hasChanged, releaseNotes } from './store-release.mjs';

const API = 'https://commercedeveloper-api.adobe.com/rest/v1';
const SKU = 'bauer-group/accessibility-widget-magento';
const SCAN_TRIES = 60;
/** Adobe allows 10,000 characters. */
const MAX_NOTES = 80;

const COPIED_FIELDS = [
  'type',
  'platform',
  'version_compatibility',
  'name',
  'long_description',
  'categories',
  'license_type',
  'custom_license_name',
  'custom_license_url',
  'pricing_model',
  'prices',
  'support_tiers',
  'shared_packages',
  'stability',
  'browsers',
  'browser_os_compatibility',
  'external_services',
  'marketing_options',
  'technical_options',
];

async function request(path, options = {}) {
  const response = await fetch(`${API}/${path}`, {
    signal: AbortSignal.timeout(300_000),
    ...options,
  });
  const body = await response.text();
  if (!response.ok) throw new Error(`Adobe answered HTTP ${response.status} to ${path}: ${body}`);
  return JSON.parse(body);
}

async function login({ id, secret }) {
  const { ust } = await request('app/session/token', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      Authorization: `Basic ${Buffer.from(`${id}:${secret}`).toString('base64')}`,
    },
    body: JSON.stringify({ grant_type: 'session', expires_in: 3600 }),
  });
  return { Authorization: `Bearer ${ust}` };
}

const has =
  (...states) =>
  ({ eqp_status: { technical, marketing } }) =>
    states.includes(technical) || states.includes(marketing);
const isRejected = has('rejected');
const isStopped = has('rejected', 'recalled');
const overall = (entry) => entry.eqp_status.overall;
const isInReview = (entry) =>
  overall(entry) === 'approved' || (overall(entry) === 'in_progress' && !isStopped(entry));

const escapeHtml = (text) =>
  text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

const fileRef = ({ file_upload_id }) => ({ file_upload_id });

/** Fields that the API returns empty are refused when they are sent back. */
const isFilled = (value) => value != null && value !== '' && !(value.length === 0);

export function buildSubmission({ live, draft, version, fileId, notes }) {
  const isPatch = live.version.split('.', 2).join() === version.split('.', 2).join();
  const { icon_image: icon, gallery_images: gallery, video_urls: videos } = live.media_artifacts;
  return {
    ...Object.fromEntries(
      COPIED_FIELDS.map((field) => [field, live[field]]).filter(([, value]) => isFilled(value)),
    ),
    ...(draft && { submission_id: draft.submission_id }),
    sku: SKU,
    version,
    release_notes: `<ul>${notes.map((note) => `<li>${escapeHtml(note)}</li>`).join('')}</ul>`,
    artifact: { file_upload_id: fileId },
    documentation_artifacts: Object.fromEntries(
      Object.entries(live.documentation_artifacts)
        .filter(([, file]) => file?.file_upload_id)
        .map(([kind, file]) => [kind, fileRef(file)]),
    ),
    media_artifacts: {
      icon_image: fileRef(icon),
      gallery_images: gallery.map(fileRef),
      video_urls: videos ?? [],
    },
    // Asks for the short review; Adobe checks itself whether the changes are small enough.
    process_as_patch: isPatch ? 'yes' : 'no',
    launch_on_approval: true,
    action: { technical: 'submit', marketing: 'submit' },
  };
}

async function upload(zip, headers, pause) {
  const form = new FormData();
  form.append('file[]', await openAsBlob(zip, { type: 'application/zip' }), basename(zip));
  const [{ file_upload_id: fileId }] = await request('files/uploads', {
    method: 'POST',
    headers,
    body: form,
  });
  for (let i = 0; i < SCAN_TRIES; i++) {
    const { malware_status: status } = await request(`files/uploads/${fileId}`, { headers });
    if (status === 'pass') return fileId;
    if (status === 'fail') throw new Error('The malware scan of Adobe rejected the ZIP.');
    await sleep(pause);
  }
  throw new Error('The malware scan of Adobe did not finish in time.');
}

/** Returns what happened; throws if a person has to act. */
export async function publish({ version, zip, credentials, cwd, pause = 10_000 }) {
  const headers = await login(credentials);
  const all = await request(`products/packages/skus/${encodeURIComponent(SKU)}?limit=-1`, {
    headers,
  });
  const entries = all
    .filter((entry) => entry.sku === SKU && !overall(entry).startsWith('canceled'))
    .sort((a, b) => compareVersions(b.version, a.version));
  const draft = entries.find((entry) => overall(entry) === 'draft' && entry.version === version);
  // Other drafts do not count: nobody has submitted them.
  const submitted = entries.filter((entry) => overall(entry) !== 'draft');
  const live = submitted.find((entry) => overall(entry) === 'released_to_store');
  if (!live) throw new Error(`${SKU} is not in the store yet. Submit the first version by hand.`);

  const [latest] = submitted;
  const failIfRejected = async () => {
    if (!isRejected(latest)) return;
    const report = await request(`products/packages/${latest.submission_id}/status`, { headers });
    const failed = report.filter(({ status }) => status !== 'pass');
    throw new Error(
      `Adobe rejected ${latest.version}, see the test report in the Developer Portal: ` +
        failed.map(({ name, status }) => `${name} (${status})`).join(', '),
    );
  };

  if (compareVersions(latest.version, version) >= 0) {
    await failIfRejected();
    return `${latest.version} is the newest version, status ${overall(latest)}`;
  }
  if (!hasChanged(STORES.magento, `v${latest.version}`, `v${version}`, cwd)) {
    await failIfRejected();
    return `skipped ${version}, the module has not changed since ${latest.version}`;
  }
  const inReview = submitted.find(isInReview);
  if (inReview) return `${version} waits, ${inReview.version} is still in review`;

  const notes = releaseNotes(STORES.magento, `v${live.version}`, `v${version}`, cwd);
  const fileId = await upload(zip, headers, pause);
  const [result] = await request('products/packages', {
    method: draft ? 'PUT' : 'POST',
    headers: { ...headers, 'Content-Type': 'application/json' },
    body: JSON.stringify([
      buildSubmission({ live, draft, version, fileId, notes: notes.slice(-MAX_NOTES) }),
    ]),
  });
  // The answer for the whole batch is always HTTP 200, the result stands in the entry.
  if (result.code !== 200) {
    throw new Error(`Adobe refused the submission: ${result.code} ${result.message}`);
  }
  return `submitted ${version}, submission ${result.submission_id}`;
}

if (process.argv[1] === fileURLToPath(import.meta.url)) {
  const [version, zip] = process.argv.slice(2);
  const {
    MAGENTO_EQP_APP_ID: id,
    MAGENTO_EQP_APP_SECRET: secret,
    GITHUB_STEP_SUMMARY,
  } = process.env;
  try {
    if (!version || !zip)
      throw new Error('Usage: node scripts/publish-magento.mjs <version> <zip>');
    if (!id || !secret) throw new Error('MAGENTO_EQP_APP_ID or MAGENTO_EQP_APP_SECRET is missing.');
    const message = `magento: ${await publish({ version, zip, credentials: { id, secret } })}`;
    console.log(message);
    if (GITHUB_STEP_SUMMARY) appendFileSync(GITHUB_STEP_SUMMARY, `${message}\n`);
  } catch (error) {
    console.error(`::error title=Magento Marketplace::${error.message.replace(/\s+/g, ' ')}`);
    process.exitCode = 1;
  }
}

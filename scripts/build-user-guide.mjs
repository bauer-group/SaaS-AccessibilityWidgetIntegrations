#!/usr/bin/env node
/**
 * Print the user guide for the Magento Marketplace as a PDF.
 *
 *   node scripts/build-user-guide.mjs
 *
 * Uses an installed Chrome, Chromium or Edge; set CHROME_PATH for any other place.
 * Output: dist-artifacts/magento-user-guide.pdf
 */
import { spawnSync } from 'node:child_process';
import { existsSync, mkdirSync, mkdtempSync, rmSync, statSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { fileURLToPath, pathToFileURL } from 'node:url';
import { delimiter, dirname, isAbsolute, join } from 'node:path';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..');
const SOURCE = join(ROOT, 'packages/shop/magento/listing/user-guide.html');
const OUT = join(ROOT, 'dist-artifacts/magento-user-guide.pdf');
/** The Marketplace accepts no larger document. */
const MAX_BYTES = 5 * 1024 * 1024;

const windowsApps = [process.env.PROGRAMFILES, process.env['PROGRAMFILES(X86)']].filter(Boolean);
const CANDIDATES = [
  process.env.CHROME_PATH,
  'google-chrome',
  'chromium',
  'chromium-browser',
  'microsoft-edge',
  '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
  '/Applications/Microsoft Edge.app/Contents/MacOS/Microsoft Edge',
  ...windowsApps.map((dir) => join(dir, 'Google/Chrome/Application/chrome.exe')),
  ...windowsApps.map((dir) => join(dir, 'Microsoft/Edge/Application/msedge.exe')),
].filter(Boolean);

const onPath = (name) => process.env.PATH.split(delimiter).map((dir) => join(dir, name));
const browser = CANDIDATES.flatMap((c) => (isAbsolute(c) ? [c] : onPath(c))).find(existsSync);
if (!browser) {
  console.error('No Chrome, Chromium or Edge found. Set CHROME_PATH.');
  process.exit(1);
}

mkdirSync(dirname(OUT), { recursive: true });
rmSync(OUT, { force: true });
// A profile of its own: a browser that is already open would take over the job and return at once.
const profile = mkdtempSync(join(tmpdir(), 'user-guide-'));
const { status, stderr, error } = spawnSync(
  browser,
  [
    '--headless',
    '--disable-gpu',
    // The sandbox needs rights that containers and some CI runners do not give; the page is our own.
    '--no-sandbox',
    '--no-first-run',
    `--user-data-dir=${profile}`,
    '--no-pdf-header-footer',
    `--print-to-pdf=${OUT}`,
    pathToFileURL(SOURCE).href,
  ],
  { encoding: 'utf8', timeout: 60_000 },
);
rmSync(profile, { recursive: true, force: true, maxRetries: 10, retryDelay: 200 });

if (!existsSync(OUT)) {
  console.error(`${browser} wrote no PDF (exit code ${status}).`, error ?? '', stderr);
  process.exit(1);
}
const { size } = statSync(OUT);
if (size > MAX_BYTES) {
  console.error(`The PDF has ${size} bytes, the Marketplace allows ${MAX_BYTES}.`);
  process.exit(1);
}
console.log(`Built ${OUT} (${Math.round(size / 1024)} KB)`);

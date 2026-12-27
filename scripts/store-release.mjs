#!/usr/bin/env node
/**
 * Decides whether a release goes to a store.
 *
 *   node scripts/store-release.mjs <store> <version>   in release-artifacts.yml
 *   node scripts/store-release.mjs --check-changelogs  in CI, before a release
 *
 * All integrations share one version, so most releases leave a given plugin unchanged. Sending
 * those would offer site owners an empty update and start a new review in some stores. The
 * comparison uses the newest version in the store, not the previous release: an upload that
 * failed is caught up by the next one.
 *
 * Writes `publish` and `previous` to GITHUB_OUTPUT and the release notes to store-notes.txt.
 */
import { execFileSync } from 'node:child_process';
import { appendFileSync, readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..');
const RELEASE = /^\d+\.\d+\.\d+$/;
const TIMEOUT = 30_000;

/** Never waits for a password: a project that does not exist answers with a login prompt. */
const git = (args, cwd = ROOT) =>
  execFileSync('git', args, {
    cwd,
    encoding: 'utf8',
    timeout: TIMEOUT,
    maxBuffer: 64 * 1024 * 1024,
    env: { ...process.env, GIT_TERMINAL_PROMPT: '0' },
  });

async function get(url, { missing } = {}) {
  const response = await fetch(url, { signal: AbortSignal.timeout(TIMEOUT) });
  if (response.status === 404 && missing !== undefined) return missing;
  if (!response.ok) throw new Error(`${url} answered HTTP ${response.status}`);
  return response.text();
}

/** Shopware takes both languages. */
const SHOPWARE_CHANGELOGS = ['CHANGELOG_en-GB.md', 'CHANGELOG_de-DE.md'].map((file) => [
  file,
  (version) => `## ${version}`,
]);

/**
 * path       — the plugin's folder
 * exclude    — parts of it that do not reach the site owner
 * ignore     — lines that every release rewrites
 * changelogs — [file, heading of a version]: files the store shows to site owners
 * published  — versions in the store; stores without a public list use the previous release
 */
export const STORES = {
  wordpress: {
    path: 'packages/cms/wordpress/bauergroup-accessibility-widget',
    ignore: '^( \\* Version:|define\\(.BAUERGROUP_ACCESSIBILITY_WIDGET_VERSION|Stable tag:)',
    changelogs: [['readme.txt', (version) => `= ${version} =`]],
    published: async () =>
      parseSvnTags(
        await get('https://plugins.svn.wordpress.org/bauergroup-accessibility-widget/tags/'),
      ),
  },
  typo3: {
    path: 'packages/cms/typo3/bauergroup_accessibility',
    ignore: "^ *'version' => ",
    // The first version may come from CI as well, so an unknown extension is no error.
    published: async () =>
      parseTerVersions(
        await get(
          'https://extensions.typo3.org/api/v1/extension/bauergroup_accessibility/versions',
          {
            missing: '[]',
          },
        ),
      ),
  },
  drupal: {
    path: 'packages/cms/drupal/bauergroup_accessibility_widget',
    // Releases up to 3.4.0 still had this line.
    ignore: '^version:',
    published: async () =>
      git([
        '-c',
        'credential.helper=',
        'ls-remote',
        '--tags',
        '--refs',
        'https://git.drupalcode.org/project/bauergroup_accessibility_widget.git',
      ])
        .split('\n')
        .map((line) => line.split('refs/tags/')[1]),
  },
  shopware: {
    path: 'packages/shop/shopware/BAUERGROUPAccessibilityWidget',
    exclude: ['.config', 'store'],
    changelogs: SHOPWARE_CHANGELOGS,
  },
  'shopware-app': {
    path: 'packages/shop/shopware-app/BAUERGROUPAccessibilityWidgetApp',
    exclude: ['.config'],
    ignore: '^ *<version>',
    changelogs: SHOPWARE_CHANGELOGS,
  },
  magento: {
    path: 'packages/shop/magento/BAUERGROUP_AccessibilityWidget',
    ignore: 'setup_version=',
  },
};

export const parseSvnTags = (html) => [...html.matchAll(/href="([^"/]+)\/"/g)].map((m) => m[1]);

/** The API nests the list once more than its description says. */
export const parseTerVersions = (json) =>
  JSON.parse(json)
    .flat()
    .map(({ number }) => number);

export const compareVersions = (a, b) => {
  const [x, y] = [a, b].map((version) => version.split('.').map(Number));
  return x[0] - y[0] || x[1] - y[1] || x[2] - y[2];
};

export const newest = (versions) =>
  versions
    .filter((version) => RELEASE.test(version ?? ''))
    .sort(compareVersions)
    .at(-1);

export function hasChanged({ path, exclude = [], ignore }, from, to, cwd) {
  const args = ['diff', ...(ignore ? [`-I${ignore}`] : []), from, to, '--', path];
  return git([...args, ...exclude.map((part) => `:(exclude)${path}/${part}`)], cwd).trim() !== '';
}

/** What changed for site owners: the subjects of the commits that touched the plugin. */
export function releaseNotes({ path }, from, to, cwd) {
  const range = from ? `${from}..${to}` : to;
  const subjects = git(['log', '--reverse', '--no-merges', '--format=%s', range, '--', path], cwd)
    .split('\n')
    .map((subject) => subject.match(/^(?:feat|fix|perf)(?:\([^)]*\))?!?: (.)(.*)$/))
    .filter(Boolean)
    .map(([, first, rest]) => first.toUpperCase() + rest);
  return subjects.length ? subjects : ['Maintenance release'];
}

export function decide({ store, version, published, cwd }) {
  const previous = newest(published);
  const tag = (v) => `v${v}`;
  const skip = (reason) => ({ publish: false, previous, reason });
  if (previous === version) return skip(`${version} is already in the store`);
  if (previous && compareVersions(previous, version) > 0) {
    return skip(`the store already has the newer version ${previous}`);
  }
  if (previous && !hasChanged(STORES[store], tag(previous), tag(version), cwd)) {
    return skip(`the plugin has not changed since ${previous}`);
  }
  return {
    publish: true,
    previous,
    reason: `publishing ${version}, the store has ${previous ?? 'no version yet'}`,
    notes: releaseNotes(STORES[store], previous && tag(previous), tag(version), cwd),
  };
}

const tags = (cwd) =>
  git(['tag', '--list', 'v*'], cwd)
    .split('\n')
    .map((tag) => tag.slice(1));

/** Files that a store shows, whose plugin changed, but which say nothing about it. */
export function missingChangelogs(cwd = ROOT) {
  const latest = newest(tags(cwd));
  if (!latest) throw new Error('No release tag found; CI needs fetch-depth: 0.');
  return Object.values(STORES)
    .filter(({ changelogs }) => changelogs)
    .filter((store) => hasChanged(store, `v${latest}`, 'HEAD', cwd))
    .flatMap(({ path, changelogs }) =>
      changelogs
        .filter(([file, heading]) => {
          const lines = readFileSync(join(cwd, path, file), 'utf8').split('\n');
          return !lines.includes(heading('Unreleased'));
        })
        .map(([file, heading]) => `${path}/${file}: add "${heading('Unreleased')}"`),
    );
}

async function main([command, version]) {
  if (command === '--check-changelogs') {
    const missing = missingChangelogs();
    if (missing.length) {
      console.error('The plugin changed since the last release, but its changelog has no entry:');
      for (const line of missing) console.error(`  ${line}`);
      process.exitCode = 1;
    } else {
      console.log('Changelogs of the stores are complete ✓');
    }
    return;
  }

  const store = STORES[command];
  if (!store || !RELEASE.test(version ?? '')) {
    console.error(
      `Usage: node scripts/store-release.mjs <${Object.keys(STORES).join('|')}> <x.y.z>`,
    );
    process.exitCode = 1;
    return;
  }
  const published = store.published
    ? await store.published()
    : tags().filter((tag) => RELEASE.test(tag) && compareVersions(tag, version) < 0);
  const { publish, previous, reason, notes } = decide({ store: command, version, published });

  const { GITHUB_OUTPUT, GITHUB_STEP_SUMMARY } = process.env;
  if (GITHUB_OUTPUT)
    appendFileSync(GITHUB_OUTPUT, `publish=${publish}\nprevious=${previous ?? ''}\n`);
  if (GITHUB_STEP_SUMMARY) appendFileSync(GITHUB_STEP_SUMMARY, `${command}: ${reason}\n`);
  if (notes) writeFileSync('store-notes.txt', notes.map((note) => `- ${note}\n`).join(''));
  console.log(`${command}: ${reason}`);
}

if (process.argv[1] === fileURLToPath(import.meta.url)) await main(process.argv.slice(2));

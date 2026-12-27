import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join } from 'node:path';
import { after, before, test } from 'node:test';
import {
  STORES,
  decide,
  missingChangelogs,
  newest,
  parseSvnTags,
  parseTerVersions,
} from '../../scripts/store-release.mjs';

let repo;
const git = (...args) => execFileSync('git', args, { cwd: repo, encoding: 'utf8' });

function commit(subject, files, tag) {
  for (const [file, content] of Object.entries(files)) {
    mkdirSync(dirname(join(repo, file)), { recursive: true });
    writeFileSync(join(repo, file), content);
  }
  git('add', '.');
  git('commit', '--quiet', '--message', subject);
  if (tag) git('tag', tag);
}

const typo3 = (version, code) => ({
  [`${STORES.typo3.path}/ext_emconf.php`]: `<?php\n$EM_CONF = [\n    'version' => '${version}',\n];\n`,
  [`${STORES.typo3.path}/code.php`]: code,
});
const shopware = (code, changelog) => ({
  [`${STORES.shopware.path}/code.php`]: code,
  [`${STORES.shopware.path}/CHANGELOG_en-GB.md`]: changelog,
  [`${STORES.shopware.path}/CHANGELOG_de-DE.md`]: changelog,
});

before(() => {
  repo = mkdtempSync(join(tmpdir(), 'store-release-'));
  git('init', '--quiet');
  git('config', 'user.name', 'Test');
  git('config', 'user.email', 'test@example.com');
  git('config', 'core.autocrlf', 'false');
  git('config', 'commit.gpgsign', 'false');
  git('config', 'tag.gpgsign', 'false');
  commit('feat: added everything', { ...typo3('1.0.0', 'a'), ...shopware('a', '') }, 'v1.0.0');
  commit('feat(typo3): added a setting', typo3('1.0.0', 'b'));
  commit('docs(typo3): explained the setting', typo3('1.0.0', 'c'));
  commit('chore(release): 1.1.0', typo3('1.1.0', 'c'), 'v1.1.0');
  commit('chore(release): 1.2.0', typo3('1.2.0', 'c'), 'v1.2.0');
});
after(() => rmSync(repo, { recursive: true, force: true }));

const typo3Release = (version, published) =>
  decide({ store: 'typo3', version, published, cwd: repo });

test('a release that changes the plugin is published with its notes', () => {
  const result = typo3Release('1.1.0', ['1.0.0']);
  assert.equal(result.publish, true);
  assert.deepEqual(result.notes, ['Added a setting']);
});

test('a new version number alone is no reason to publish', () => {
  assert.equal(typo3Release('1.2.0', ['1.1.0']).publish, false);
});

test('the next release catches up an upload that failed', () => {
  assert.equal(typo3Release('1.2.0', ['1.0.0']).publish, true);
});

test('a version is never published twice, and an old one never replaces a newer one', () => {
  assert.equal(typo3Release('1.2.0', ['1.2.0']).publish, false);
  assert.equal(typo3Release('1.0.0', ['1.2.0']).publish, false);
});

test('the first version is published', () => {
  assert.equal(typo3Release('1.2.0', []).publish, true);
});

test('store texts and pictures inside the plugin folder are no change of the plugin', () => {
  commit(
    'docs(shopware): added texts',
    { [`${STORES.shopware.path}/store/en.html`]: 'x' },
    'v1.3.0',
  );
  const result = decide({ store: 'shopware', version: '1.3.0', published: ['1.2.0'], cwd: repo });
  assert.equal(result.publish, false);
});

test('a changed plugin needs an entry in the changelogs of its store', () => {
  assert.deepEqual(missingChangelogs(repo), []);
  commit('fix(shopware): fixed a bug', shopware('b', '## 1.0.0\n'));
  assert.equal(missingChangelogs(repo).length, 2);
  commit('docs(shopware): described it', shopware('b', '## Unreleased\n\n- Fixed\n\n## 1.0.0\n'));
  assert.deepEqual(missingChangelogs(repo), []);
});

test('the version lists of the stores are understood', () => {
  assert.deepEqual(
    parseSvnTags('<li><a href="../">..</a></li><li><a href="3.5.0/">3.5.0/</a></li>'),
    ['..', '3.5.0'],
  );
  assert.deepEqual(parseTerVersions('[[{"number":"3.5.0"},{"number":"3.10.0"}]]'), [
    '3.5.0',
    '3.10.0',
  ]);
  assert.deepEqual(parseTerVersions('[]'), []);
  assert.equal(newest(['..', '3.9.0', '3.10.0', '4.0.0-rc.1', undefined]), '3.10.0');
});

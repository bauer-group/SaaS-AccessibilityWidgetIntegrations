import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { after, afterEach, before, test } from 'node:test';
import { publish } from '../../scripts/publish-magento.mjs';
import { STORES } from '../../scripts/store-release.mjs';

const SKU = 'bauer-group/accessibility-widget-magento';
const realFetch = globalThis.fetch;
let repo;
let zip;

before(() => {
  repo = mkdtempSync(join(tmpdir(), 'publish-magento-'));
  const git = (...args) => execFileSync('git', args, { cwd: repo });
  const module = join(repo, STORES.magento.path);
  const release = (subject, code, version) => {
    mkdirSync(module, { recursive: true });
    writeFileSync(join(module, 'code.php'), code);
    writeFileSync(join(module, 'module.xml'), `<module\n  setup_version="${version}"\n/>\n`);
    git('add', '.');
    git('commit', '--quiet', '--message', subject);
    git('tag', `v${version}`);
  };
  git('init', '--quiet');
  git('config', 'user.name', 'Test');
  git('config', 'user.email', 'test@example.com');
  git('config', 'core.autocrlf', 'false');
  git('config', 'commit.gpgsign', 'false');
  git('config', 'tag.gpgsign', 'false');
  release('feat(magento): added the module', 'a', '1.0.0');
  release('chore(release): 1.1.0', 'a', '1.1.0');
  release('fix(magento): fixed <b> & more', 'b', '1.1.1');
  release('feat(magento): added a setting', 'c', '1.2.0');
  zip = join(repo, 'module.zip');
  writeFileSync(zip, 'zip');
});
after(() => rmSync(repo, { recursive: true, force: true }));
afterEach(() => {
  globalThis.fetch = realFetch;
});

const entry = (version, overall, status = 'approved') => ({
  sku: SKU,
  version,
  submission_id: `id-${version}`,
  eqp_status: { overall, technical: status, marketing: status },
  type: 'extension',
  name: 'Accessibility Widget',
  prices: [],
  documentation_artifacts: { user: { file_upload_id: 'pdf', filename: 'guide.pdf' } },
  media_artifacts: {
    icon_image: { file_upload_id: 'icon', url: 'x' },
    gallery_images: [{ file_upload_id: 'shot', url: 'x' }],
  },
});

/** Plays the Marketplace and records what was submitted. */
function marketplace(packages, { scan = ['in-progress', 'pass'], code = 200 } = {}) {
  const sent = [];
  globalThis.fetch = async (url, { method = 'GET', body } = {}) => {
    const path = url.split('/rest/v1/')[1];
    const answer = () => {
      if (path === 'app/session/token') return { ust: 'token' };
      if (path.startsWith('products/packages/skus/')) return packages;
      if (path.endsWith('/status')) return [{ name: 'Code Sniffer', status: 'fail' }];
      if (path === 'files/uploads') return [{ file_upload_id: 'new-zip' }];
      if (path.startsWith('files/uploads/')) return { malware_status: scan.shift() };
      sent.push({ method, ...JSON.parse(body)[0] });
      return [{ code, message: 'message', submission_id: 'new' }];
    };
    return new Response(JSON.stringify(answer()));
  };
  return sent;
}
const run = (version) =>
  publish({ version, zip, credentials: { id: 'a', secret: 'b' }, cwd: repo, pause: 0 });

test('submits a changed module with the texts and files of the live version', async () => {
  const sent = marketplace([entry('1.1.0', 'released_to_store')]);
  assert.match(await run('1.1.1'), /^submitted 1\.1\.1/);
  const [submission] = sent;
  assert.equal(submission.method, 'POST');
  assert.equal(submission.name, 'Accessibility Widget');
  assert.equal(submission.process_as_patch, 'yes');
  assert.equal(submission.release_notes, '<ul><li>Fixed &lt;b&gt; &amp; more</li></ul>');
  assert.deepEqual(submission.artifact, { file_upload_id: 'new-zip' });
  assert.deepEqual(submission.documentation_artifacts, { user: { file_upload_id: 'pdf' } });
  assert.deepEqual(submission.media_artifacts.gallery_images, [{ file_upload_id: 'shot' }]);
  assert.equal('prices' in submission, false);
});

test('a new minor version asks for the full review and names all changes since the live one', async () => {
  const sent = marketplace([entry('1.0.0', 'released_to_store')]);
  await run('1.2.0');
  assert.equal(sent[0].process_as_patch, 'no');
  assert.match(sent[0].release_notes, /Fixed .*Added a setting/);
});

test('sends nothing when there is nothing to do', async () => {
  const live = entry('1.0.0', 'released_to_store');
  for (const [packages, version, message] of [
    [[live], '1.1.0', /has not changed/],
    [[live], '1.0.0', /is the newest version/],
    [[entry('1.1.1', 'in_progress', 'in_progress'), live], '1.1.1', /is the newest version/],
    [[entry('1.1.1', 'in_progress', 'in_progress'), live], '1.2.0', /waits/],
  ]) {
    const sent = marketplace(packages);
    assert.match(await run(version), message);
    assert.equal(sent.length, 0);
  }
});

test('continues a draft of the same version and ignores other drafts', async () => {
  const live = entry('1.0.0', 'released_to_store');
  const sent = marketplace([entry('9.0.0', 'draft'), entry('1.1.1', 'draft'), live]);
  await run('1.1.1');
  assert.equal(sent[0].method, 'PUT');
  assert.equal(sent[0].submission_id, 'id-1.1.1');
});

test('a rejected version fails until a newer one replaces it', async () => {
  const packages = () => [
    entry('1.1.1', 'in_progress', 'rejected'),
    entry('1.0.0', 'released_to_store'),
  ];
  marketplace(packages());
  await assert.rejects(run('1.1.1'), /rejected 1\.1\.1.*Code Sniffer \(fail\)/);
  const sent = marketplace(packages());
  await run('1.2.0');
  assert.equal(sent.length, 1);
});

test('fails when a person has to act', async () => {
  const live = [entry('1.1.0', 'released_to_store')];
  marketplace([]);
  await assert.rejects(run('1.1.1'), /by hand/);
  marketplace(live, { scan: ['fail'] });
  await assert.rejects(run('1.1.1'), /malware/);
  marketplace(live, { code: 1208 });
  await assert.rejects(run('1.1.1'), /refused the submission: 1208/);
  globalThis.fetch = async () => new Response('{"message":"wrong key"}', { status: 401 });
  await assert.rejects(run('1.1.1'), /HTTP 401.*wrong key/);
});

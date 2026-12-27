#!/usr/bin/env node
/**
 * Build versioned ZIP artifacts for the CMS/shop plugins.
 *
 *   node scripts/package-plugins.mjs [version]
 *
 * Uses `git archive` so each ZIP has the structure that its store requires (most
 * want one root folder with a fixed name) and contains exactly the committed files
 * — no node_modules, no build cruft — except for the changes listed
 * under `rewrite`. Output lands in dist-artifacts/.
 *
 * The version defaults to the root package.json version (which semantic-release
 * has bumped at the released tag); pass an explicit version to override.
 *
 * These artifacts are attached to the GitHub Release for the review-gated stores
 * (Shopify, Shopware Store, Magento Marketplace, TYPO3 TER) whose final
 * submission is manual, and serve as `dist` of the static Composer repository.
 */
import { execFileSync } from 'node:child_process';
import { mkdirSync, readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..');
const OUT = join(ROOT, 'dist-artifacts');
const SEMVER = /^\d+\.\d+\.\d+(?:-[0-9A-Za-z.-]+)?(?:\+[0-9A-Za-z.-]+)?$/;

const version =
  process.argv[2] ?? JSON.parse(readFileSync(join(ROOT, 'package.json'), 'utf8')).version;

if (!SEMVER.test(version)) {
  console.error(`Invalid version: ${version}`);
  process.exit(1);
}

/** Shopware reads the version from composer.json; without it, every ZIP counts as 1.0.0, so the
 *  Administration never offers an update and never runs the plugin's update(). The Magento
 *  Marketplace rejects a ZIP without it. */
const withVersion = (manifest) => {
  const { name, ...rest } = JSON.parse(manifest);
  return `${JSON.stringify({ name, version, ...rest }, null, 2)}\n`;
};

/** Drupal.org adds the version itself, so the repository has none. Without it, the ZIP from GitHub
 *  has no version on the Extend page of Drupal. */
const withInfoVersion = (yml) => `${yml}version: '${version}'\n`;

/** The review of WordPress.org rejects this header; the ZIP from GitHub needs it until the slug
 *  is ours, see the comment below it. */
const withoutUpdateUri = (php) =>
  php.replace(/^ \* Update URI:.*\n \*\/\n\n(\/\/.*\n)+\n/m, ' */\n\n');

const WP_SLUG = 'bauergroup-accessibility-widget';
/** WordPress.org accepts no hidden files and reads readme.txt instead of README.md. */
const WP_EXCLUDE = ['README.md'];

/**
 * src     — path of the plugin within the repo
 * folder  — required root folder name inside the ZIP; empty: the files lie at its top
 * out     — path of the ZIP in dist-artifacts/; only those at its top go to the release page
 * exclude — files left out
 * rewrite — [file, change]: a file whose content differs from the repo
 */
const PLUGINS = [
  {
    src: `packages/cms/wordpress/${WP_SLUG}`,
    folder: WP_SLUG,
    out: `wordpress-accessibility-widget-${version}`,
    exclude: WP_EXCLUDE,
  },
  {
    src: `packages/cms/wordpress/${WP_SLUG}`,
    folder: WP_SLUG,
    out: `wordpress-org/${WP_SLUG}`,
    exclude: WP_EXCLUDE,
    rewrite: [`${WP_SLUG}.php`, withoutUpdateUri],
  },
  {
    src: 'packages/cms/typo3/bauergroup_accessibility',
    folder: 'bauergroup_accessibility',
    out: `typo3-accessibility-widget-${version}`,
  },
  {
    // TER and the Extension Manager of TYPO3 want the files at the top and read the extension key
    // from this file name. The ZIP above stays the `dist` of the Composer repository.
    src: 'packages/cms/typo3/bauergroup_accessibility',
    folder: '',
    out: `bauergroup_accessibility_${version}`,
  },
  {
    src: 'packages/cms/drupal/bauergroup_accessibility_widget',
    folder: 'bauergroup_accessibility_widget',
    out: `drupal-accessibility-widget-${version}`,
    rewrite: ['bauergroup_accessibility_widget.info.yml', withInfoVersion],
  },
  {
    src: 'packages/shop/shopify',
    folder: 'accessibility-widget',
    out: `shopify-accessibility-widget-${version}`,
  },
  {
    src: 'packages/shop/shopware/BAUERGROUPAccessibilityWidget',
    folder: 'BAUERGROUPAccessibilityWidget',
    out: `shopware-accessibility-widget-${version}`,
    // Material for the listing; the store rejects files that the plugin does not use.
    exclude: ['.config', 'store'],
    rewrite: ['composer.json', withVersion],
  },
  {
    src: 'packages/shop/shopware-app/BAUERGROUPAccessibilityWidgetApp',
    folder: 'BAUERGROUPAccessibilityWidgetApp',
    out: `shopware-cloud-accessibility-widget-${version}`,
    exclude: ['.config'],
  },
  {
    src: 'packages/shop/magento/BAUERGROUP_AccessibilityWidget',
    folder: 'BAUERGROUP_AccessibilityWidget',
    out: `magento-accessibility-widget-${version}`,
    rewrite: ['composer.json', withVersion],
  },
];

mkdirSync(join(OUT, 'wordpress-org'), { recursive: true });

const built = [];
for (const { src, folder, out, exclude = [], rewrite } of PLUGINS) {
  const zip = join(OUT, `${out}.zip`);
  // No shell: args are passed literally, so the version can never inject.
  // HEAD:<src> archives that subtree; --prefix nests it under the required folder.
  // The subtree has no .gitattributes: without autocrlf=false, Windows would write CRLF.
  const prefix = folder && `${folder}/`;
  const args = ['-c', 'core.autocrlf=false', 'archive', '--format=zip', `--prefix=${prefix}`];
  args.push('-o', zip);
  const omit = [...exclude];
  if (rewrite) {
    const [file, change] = rewrite;
    const content = execFileSync('git', ['show', `HEAD:${src}/${file}`], {
      cwd: ROOT,
      encoding: 'utf8',
    });
    args.push(`--add-virtual-file=${prefix}${file}:${change(content)}`);
    omit.push(file);
  }
  args.push(`HEAD:${src}`, ...omit.map((file) => `:(exclude)${file}`));
  execFileSync('git', args, { cwd: ROOT, stdio: 'inherit' });
  built.push(zip);
}

console.log(`\nBuilt ${built.length} plugin artifacts (version ${version}):`);
for (const f of built) console.log(`  ${f}`);

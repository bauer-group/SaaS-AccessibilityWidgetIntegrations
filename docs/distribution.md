# Distribution

How the integrations are versioned and shipped. One release publishes a **single
locked version** to every channel.

## Versioning model

- `semantic-release` (on push to `main`) computes the next version from Conventional
  Commits and the last git tag.
- During `prepare`, `@semantic-release/exec` runs `scripts/sync-version.mjs <version>`,
  which writes that one version into **every** manifest and plugin header (npm
  packages + WordPress, TYPO3, Shopware app, Shopify). Composer manifests stay version-less
  on purpose — `build-composer-repo.mjs` injects the version per git tag. Drupal, Magento and
  the Shopware plugin get theirs from `package-plugins.mjs`, only in the ZIP.
- All of those files are committed in the release commit and the `vX.Y.Z` tag.
- `release-artifacts.yml` builds the ZIPs only when the Release run published a new
  release; `workflow_dispatch` with a tag rebuilds them for an existing one.
- CI guards consistency with `pnpm sync-version:check` (fails on drift).

## Channels at a glance

| Channel                | What                                | Automation                                                                                          |
| ---------------------- | ----------------------------------- | --------------------------------------------------------------------------------------------------- |
| npm                    | 7 JS wrappers                       | `release.yml` → `publish-npm` (OIDC), every release                                                 |
| GitHub Packages        | 7 JS wrappers (mirror)              | `release.yml` → `publish-github`                                                                    |
| Composer (static repo) | TYPO3, Shopware, Magento (Composer) | `pages.yml` builds `site/composer/packages.json`, every release                                     |
| Stores                 | plugins, Shopify app, Shopware app  | `release-artifacts.yml`, each store switched on by a variable, see [the guides](./stores/README.md) |
| GitHub Release ZIPs    | all CMS/shop plugins                | `release-artifacts.yml`, every release                                                              |

## Directory & downloads (GitHub Pages)

The public directory site at
<https://accessibility-integration.widget.professional-hosting.com> lists all
integrations and offers the latest plugin versions for **manual download**.

- Source lives in [`site/`](../site/) — a dependency-free static page (HTML/CSS/JS).
- Deployed by [`pages.yml`](../.github/workflows/pages.yml) via GitHub Actions
  (Pages `build_type: workflow`); `site/CNAME` carries the custom domain.
- The page fetches `releases/latest` from the GitHub API **in the browser**, so it
  always shows the current version and links the matching CMS/shop ZIP assets — a
  new release needs **no redeploy**. The page only redeploys when `site/**` changes.
- Framework wrappers link to npm; CMS/shop plugins link to the release ZIP built by
  `package-plugins.mjs`.

## npm (OIDC Trusted Publishing)

Ongoing releases publish **tokenless via OIDC**. A package must exist on npm before
a Trusted Publisher can be configured, so there is a one-time bootstrap:

1. **Bootstrap (local, once).** Run `npm login` (completes 2FA in the browser),
   then from the repo root:
   ```bash
   pnpm publish:bootstrap            # first-publishes all 7 wrappers
   # pnpm publish:bootstrap -- --package react   # or just one
   ```
2. **Configure a Trusted Publisher** on npmjs.com for **each** package:
   - Repository: `bauer-group/SaaS-AccessibilityWidgetIntegrations`
   - Workflow: `release.yml`
3. Ongoing releases then publish automatically via OIDC (`id-token: write`) — no
   token, no further local publishing.

`nextjs` depends on `accessibility-widget-react` via `workspace:^`; the publish job
pins it to the released version (`npm pkg set`) before publishing.

Each package is published with a provenance statement (`--provenance`), which npm
accepts because this repository is public. A failed publish does not fail the release
run (the plugin ZIPs and the Composer repository still go out); the job **Report
publish results** lists both registries in the run summary and raises an error
annotation.

## Composer (static repository — no Packagist, no monorepo split)

Public **packagist.org reads `composer.json` only from a repository root** (one repo =
one package) and can't resolve subdirectories, so the three subdirectory packages
(TYPO3, Shopware, Magento) can't be published there without splitting the monorepo
into per-package repos. Instead we serve a **static Composer repository** from the
Pages site and reuse the GitHub Release ZIPs as `dist`:

- `scripts/build-composer-repo.mjs` generates `site/composer/packages.json` from the
  three `composer.json` manifests + the git tags (`>= 2.0.0`), pointing each version's
  `dist` at the release ZIP that `package-plugins.mjs` already builds. Composer
  flattens the single root folder on extract, so those ZIPs work unchanged.
- The [`pages.yml`](../.github/workflows/pages.yml) build job runs it on every deploy
  (incl. `workflow_run` after each Release), so a new release publishes automatically —
  no commit, no extra service, no third party.

**Consumers** add one repository entry, then `composer require` resolves from the tag:

```json
{
  "repositories": [
    {
      "type": "composer",
      "url": "https://accessibility-integration.widget.professional-hosting.com/composer"
    }
  ]
}
```

```bash
composer require bauer-group/accessibility-widget-magento   # or -typo3 / -shopware6
```

Keep the `version` field **absent** from every `composer.json` — the generator injects
it per tag (`composer validate` runs with `--no-check-publish`, so version-less is fine).
`package-plugins.mjs` writes it into the Shopware and Magento ZIPs: Shopware compares that
version to offer an update and to run the plugin's migrations, and the Magento Marketplace
rejects a ZIP without it.

## Stores

How each integration gets into its store, how updates reach it, and all secrets, variables and
deadlines: **[docs/stores](./stores/README.md)**.

npm OIDC and the GitHub Packages mirror need no secrets (OIDC / `GITHUB_TOKEN`).

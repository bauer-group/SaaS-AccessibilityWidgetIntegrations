# Distribution

How the integrations are versioned and shipped. One release publishes a **single
locked version** to every channel.

## Versioning model

- `semantic-release` (on push to `main`) computes the next version from Conventional
  Commits and the last git tag.
- During `prepare`, `@semantic-release/exec` runs `scripts/sync-version.mjs <version>`,
  which writes that one version into **every** manifest and plugin header (npm
  packages + WordPress, TYPO3, Drupal, Magento, Shopify). Composer manifests stay
  version-less on purpose — `build-composer-repo.mjs` injects the version per git tag.
- All of those files are committed in the release commit and the `vX.Y.Z` tag.
- `release-artifacts.yml` builds the ZIPs only when the Release run published a new
  release; `workflow_dispatch` with a tag rebuilds them for an existing one.
- CI guards consistency with `pnpm sync-version:check` (fails on drift).

## Channels at a glance

| Channel                                          | What                                | Automation                                                      |
| ------------------------------------------------ | ----------------------------------- | --------------------------------------------------------------- |
| npm                                              | 7 JS wrappers                       | `release.yml` → `publish-npm` (OIDC), every release             |
| GitHub Packages                                  | 7 JS wrappers (mirror)              | `release.yml` → `publish-github`                                |
| Composer (static repo)                           | TYPO3, Shopware, Magento (Composer) | `pages.yml` builds `site/composer/packages.json`, every release |
| WordPress.org                                    | WordPress plugin                    | `release-artifacts.yml`, gated `vars.PUBLISH_WORDPRESS_ORG`     |
| Drupal.org                                       | Drupal module                       | `release-artifacts.yml`, gated; release published by hand       |
| Shopify App Store                                | app embed (server: Coolify)         | `release-artifacts.yml`, gated `vars.PUBLISH_SHOPIFY_APP`       |
| GitHub Release ZIPs                              | all 6 CMS/shop plugins              | `release-artifacts.yml`, every release                          |
| Shopware Store / Magento Marketplace / TYPO3 TER | plugins                             | not listed yet, see [the plan](#listing-in-the-stores)          |

## Directory & downloads (GitHub Pages)

The public directory site at
<https://accessibility-integration.widget.professional-hosting.com> lists all 13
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
`package-plugins.mjs` writes it into the Shopware ZIP, because Shopware compares that
version to offer an update and to run the plugin's migrations.

## WordPress.org

The plugin's slug is `bauer-group-accessibility-widget`: WordPress.org derives it from the
plugin name, and `accessibility-widget` belongs to another vendor there.

1. Create the WordPress.org account `bauergroup`, the name under `Contributors` in
   `readme.txt` (user names there allow only a-z and 0-9, so no hyphen). Sign in and submit the ZIP at
   https://wordpress.org/plugins/developers/add/. Build it with
   `node scripts/package-plugins.mjs`: `dist-artifacts/wordpress-org/` holds the version for
   the review, without the `Update URI` header. Do not submit the ZIP from the GitHub Release.
2. After approval, remove the `Update URI` header, its comment and the check in
   `test/php/run.php`. Until then the header protects every site that installed the ZIP
   from GitHub: whoever gets the slug first could otherwise offer their code as an update.
   Then add secrets `WPORG_SVN_USERNAME` / `WPORG_SVN_PASSWORD` and set
   the repo variable `PUBLISH_WORDPRESS_ORG=true`.
3. Each release then deploys via SVN (`10up/action-wordpress-plugin-deploy`), reading
   the stable tag from `readme.txt`. It uploads the content of the ZIP for WordPress.org.
4. Sites that installed a ZIP from GitHub with the `Update URI` header never get updates
   from WordPress.org. They have to install a version without the header by hand once; say
   so in the release notes of the first one.

Two [guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/)
the review will look at:

- **Guideline 8, scripts from a CDN:** allowed only for a service. The plugin embeds a
  service that BAUER GROUP hosts; `readme.txt` documents it under "External services".
- **Guideline 10, credits:** "Powered by" links in the plugin's code must be off by default.
  Services may brand their output if the service does it and not the plugin. Our link comes
  from the hosted widget, so it stays on. If the review objects, change the default of
  `hidePoweredBy` for WordPress.

## Drupal.org

The Drupal module is **GPL-2.0-or-later** (Drupal.org requires GPL-2.0+; the rest of
the repo is MIT).

1. Register a personal Drupal.org account for one named person (shared accounts may not
   commit) and accept the Git agreement. Create a **Module project**, type **Full project**,
   with the name `bg_accessibility_widget`.
2. Push the module folder as the root of the branch `{major}.x` and a tag without `v`. Do not copy
   the folder into a new repository: the automatic push of step 4 would no longer fit its history.

   ```bash
   sha=$(git subtree split --prefix=packages/cms/drupal/bg_accessibility_widget v3.3.0)
   git push <project's Git address> "$sha:refs/heads/3.x" "$sha:refs/tags/3.3.0"
   ```

3. On the project page choose **Add new release**, select the tag and save. Only then does
   Drupal.org build the package for `composer require drupal/bg_accessibility_widget`. Drupal.org
   has no way to automate this step.
4. The job in `release-artifacts.yml` can do step 2. Automation needs the approval of the
   Drupal.org infrastructure team first. Then set the variables `DRUPALORG_REPO` (host/path of the
   project's Git) and `PUBLISH_DRUPAL_ORG=true` and the secret `DRUPALORG_TOKEN`.

## Shopify App Store

The app lives in [`packages/shop/shopify-app`](../packages/shop/shopify-app/); its README lists the
one-time setup, and `LISTING.md` holds the texts and the test steps for the submission. It has two parts
that ship separately:

- **App embed** (what the store loads): Shopify hosts it. Each release publishes a new version with
  `shopify app deploy`. In the Dev Dashboard, open the app, go to **Settings** and choose **Manage** under
  "App CLI automation token". Add a service account with the permission **App development** for this
  app, save its token as the secret `SHOPIFY_SERVICE_ACCOUNT_TOKEN` and set the variable
  `PUBLISH_SHOPIFY_APP=true`. The token expires after at most 180 days: create a new one before
  that and update the secret, or the release cannot publish the embed.
- **Server** (the page in the Shopify admin and the privacy webhooks): Coolify builds
  `docker-compose.coolify.yml` on every push that changes the folder.

This is the only integration that needs a server of ours. All other plugins run on the customer's server.

## Listing in the stores

What is left to do per store, in the recommended order. The owner needs the accounts; the code is ready
unless a line says otherwise. Researched in December 2026.

| Store               | Cost              | Review                      | Ready                         |
| ------------------- | ----------------- | --------------------------- | ----------------------------- |
| WordPress.org       | free              | by hand, before the listing | yes, see above                |
| Shopify App Store   | one-time fee      | by hand, before the listing | yes, see above                |
| Shopware Store      | see your contract | automatic, then by hand     | yes                           |
| Drupal.org          | free              | none                        | yes, see above                |
| TYPO3 TER           | free              | automatic checks only       | open: licence, texts, archive |
| Magento Marketplace | free              | up to 90 business days      | open: code and user guide     |

### Shopware Store

1. In the Shopware account, create the extension `BAUERGROUPAccessibilityWidget` with the licence MIT.
   Neither can be changed later.
2. Fill in the texts (short text 150 to 185 characters), at least one screenshot of the shop and one of the
   administration (1920 × 1080 or larger), and name the external service: the script comes from
   `widgets.professional-hosting.com`, which sees the IP address of the visitors.
3. Check the ZIP from the GitHub Release with `shopware-cli extension validate <zip> --exclude-formatters`,
   upload it and request the review.

Every version for the store needs an entry for exactly that version in both `CHANGELOG_*.md` files. Uploads
can be automated later with `shopware-cli account producer extension upload`. Shops in the Shopware Cloud
cannot install plugins; they would need a separate app package.

### TYPO3 TER

1. Create an account on TYPO3.org and register the key `accessibility_widget`. Do this before anyone
   publishes the package on Packagist, because a key that was there first cannot be claimed.
2. Decide on the licence: the TYPO3 documentation asks for GPL-2.0-or-later, the extension is MIT.
3. Set the state in `ext_emconf.php` from `alpha` to `stable` and write its texts in English.
4. Publish with `typo3/tailor` (`tailor ter:publish <version> accessibility_widget --path=…`). The web form
   rejects the ZIP from the GitHub Release, because its files are inside a folder.

Recommended before that: support for TYPO3 14.

### Magento Marketplace

Four changes are needed before the first submission:

- the version in the `composer.json` of the ZIP
- no `final` class in `Model/ConfigBuilder.php`
- no `require` in `ViewModel/Loader.php`
- a PHP constraint that matches the supported Magento versions

The store also asks for a user guide in English as a PDF, a company account with PayPal address and tax form,
and the public trader details. Have the terms checked first: they forbid copyleft code in extensions, and
the widget that the module loads is AGPL-3.0-only or commercial.

## Required secrets / variables

| Name                                       | Type     | Used by                     |
| ------------------------------------------ | -------- | --------------------------- |
| `WPORG_SVN_USERNAME`, `WPORG_SVN_PASSWORD` | secret   | WordPress.org deploy        |
| `PUBLISH_WORDPRESS_ORG`                    | variable | enable WordPress.org deploy |
| `DRUPALORG_TOKEN`                          | secret   | Drupal.org push             |
| `DRUPALORG_REPO`                           | variable | Drupal.org push             |
| `PUBLISH_DRUPAL_ORG`                       | variable | enable Drupal.org push      |
| `SHOPIFY_SERVICE_ACCOUNT_TOKEN`            | secret   | Shopify app deploy          |
| `PUBLISH_SHOPIFY_APP`                      | variable | enable Shopify app deploy   |

npm OIDC and the GitHub Packages mirror need no secrets (OIDC / `GITHUB_TOKEN`).

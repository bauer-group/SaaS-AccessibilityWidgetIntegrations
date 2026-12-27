# Stores

<a id="english"></a>

> How our integrations get into the stores, and what a person still has to do afterwards.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

| Store                               | Our name there                    | Cost              | Review                                | Updates                                     |
| ----------------------------------- | --------------------------------- | ----------------- | ------------------------------------- | ------------------------------------------- |
| [WordPress.org](./wordpress.md)     | `bauergroup-accessibility-widget` | free              | by a person, once                     | automatic                                   |
| [TYPO3 TER](./typo3.md)             | `bauergroup_accessibility`        | free              | automatic checks                      | automatic                                   |
| [Shopware Store](./shopware.md)     | `BAUERGROUPAccessibilityWidget`   | see your contract | automatic, then by a person           | automatic, look at the result               |
| [Shopify App Store](./shopify.md)   | `BAUER GROUP Accessibility`       | 19 USD once       | by a person, once                     | automatic                                   |
| [Drupal.org](./drupal.md)           | `bauergroup_accessibility_widget` | free              | none                                  | automatic, except for one click per release |
| [Magento Marketplace](./magento.md) | `BAUERGROUP_AccessibilityWidget`  | free              | every version, up to 90 business days | automatic                                   |

The names cannot be changed once a store has published them.

## How an update reaches the stores

1. A commit of the type `feat`, `fix` or `perf` lands on `main`. The release gets one version for all integrations.
2. The workflow **Release Artifacts** compares each plugin with the version in its store. A store gets only releases that change its plugin; otherwise customers would see updates without content.
3. The changed plugins are uploaded, with release notes made from the commits.

Each store is switched off until you set its variable in GitHub under **Settings → Secrets and variables → Actions**. List the first version by hand, then switch the store on.

**When a run turns red**, the log names the reason. Fix it, then choose **Re-run failed jobs**. To send an older release again, start **Release Artifacts** by hand and enter its tag.

## Changelogs

Shopware and WordPress show a changelog of their own. Write new entries under the heading "Unreleased"; the release replaces it with the version. The checks fail if a plugin changed and the entry is missing.

| Store     | File                                       | Heading          |
| --------- | ------------------------------------------ | ---------------- |
| Shopware  | `CHANGELOG_en-GB.md`, `CHANGELOG_de-DE.md` | `## Unreleased`  |
| WordPress | `readme.txt`                               | `= Unreleased =` |

## Secrets and variables

| Store     | Variable (value `true`)                          | Secrets                                                                | Valid for         |
| --------- | ------------------------------------------------ | ---------------------------------------------------------------------- | ----------------- |
| WordPress | `PUBLISH_WORDPRESS_ORG`                          | `WPORG_SVN_USERNAME`, `WPORG_SVN_PASSWORD`                             | no expiry         |
| TYPO3     | `PUBLISH_TYPO3_TER`                              | `TYPO3_API_TOKEN`                                                      | as chosen: 1 year |
| Shopware  | `PUBLISH_SHOPWARE_STORE`, `PUBLISH_SHOPWARE_APP` | `SHOPWARE_CLI_ACCOUNT_CLIENT_ID`, `SHOPWARE_CLI_ACCOUNT_CLIENT_SECRET` | not documented    |
| Shopify   | `PUBLISH_SHOPIFY_APP`                            | `SHOPIFY_SERVICE_ACCOUNT_TOKEN`                                        | at most 180 days  |
| Drupal    | `PUBLISH_DRUPAL_ORG`                             | `DRUPALORG_TOKEN`                                                      | at most 1 year    |
| Magento   | `PUBLISH_MAGENTO_MARKETPLACE`                    | `MAGENTO_EQP_APP_ID`, `MAGENTO_EQP_APP_SECRET`                         | not documented    |

## Calendar

| When                 | What                                                                                           |
| -------------------- | ---------------------------------------------------------------------------------------------- |
| every 5 months       | New Shopify token                                                                              |
| once a year          | New tokens for TYPO3 and Drupal; Shopify API version in `shopify.app.toml`                     |
| within 11 months     | One update of the Magento module, or Adobe removes the listing                                 |
| new platform version | Test the plugin, then raise the supported version. Magento gives 30 days after a patch release |

The upload jobs were tested against copies of the interfaces, not against the real stores. Watch the first automatic upload to each store.

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Wie unsere Integrationen in die Stores kommen und was danach noch ein Mensch tun muss.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

| Store                                        | Unser Name dort                   | Kosten            | Prüfung                                | Updates                                    |
| -------------------------------------------- | --------------------------------- | ----------------- | -------------------------------------- | ------------------------------------------ |
| [WordPress.org](./wordpress.md#-deutsch)     | `bauergroup-accessibility-widget` | kostenlos         | einmal durch einen Menschen            | automatisch                                |
| [TYPO3 TER](./typo3.md#-deutsch)             | `bauergroup_accessibility`        | kostenlos         | automatisch                            | automatisch                                |
| [Shopware Store](./shopware.md#-deutsch)     | `BAUERGROUPAccessibilityWidget`   | siehe Ihr Vertrag | automatisch, dann durch einen Menschen | automatisch, Ergebnis ansehen              |
| [Shopify App Store](./shopify.md#-deutsch)   | `BAUER GROUP Accessibility`       | einmalig 19 USD   | einmal durch einen Menschen            | automatisch                                |
| [Drupal.org](./drupal.md#-deutsch)           | `bauergroup_accessibility_widget` | kostenlos         | keine                                  | automatisch bis auf einen Klick je Release |
| [Magento Marketplace](./magento.md#-deutsch) | `BAUERGROUP_AccessibilityWidget`  | kostenlos         | jede Version, bis 90 Werktage          | automatisch                                |

Die Namen lassen sich nicht mehr ändern, sobald ein Store sie veröffentlicht hat.

### So kommt ein Update in die Stores

1. Ein Commit vom Typ `feat`, `fix` oder `perf` landet auf `main`. Das Release bekommt eine gemeinsame Version für alle Integrationen.
2. Der Workflow **Release Artifacts** vergleicht jedes Plugin mit der Version in seinem Store. Ein Store bekommt nur Releases, die sein Plugin ändern; sonst sähen Kunden Updates ohne Inhalt.
3. Die geänderten Plugins werden hochgeladen, mit Versionshinweisen aus den Commits.

Jeder Store ist ausgeschaltet, bis Sie in GitHub unter **Settings → Secrets and variables → Actions** seine Variable setzen. Zuerst die erste Version von Hand einstellen, dann den Store einschalten.

**Wird ein Lauf rot,** steht der Grund im Protokoll. Beheben, dann **Re-run failed jobs** wählen. Um ein älteres Release noch einmal zu senden, **Release Artifacts** von Hand starten und den Tag eingeben.

### Änderungsprotokolle

Shopware und WordPress zeigen ein eigenes Änderungsprotokoll. Neue Einträge kommen unter die Überschrift „Unreleased“; das Release ersetzt sie durch die Version. Die Prüfungen schlagen fehl, wenn sich ein Plugin geändert hat und der Eintrag fehlt.

| Store     | Datei                                      | Überschrift      |
| --------- | ------------------------------------------ | ---------------- |
| Shopware  | `CHANGELOG_en-GB.md`, `CHANGELOG_de-DE.md` | `## Unreleased`  |
| WordPress | `readme.txt` (nur Englisch)                | `= Unreleased =` |

### Zugangsdaten und Variablen

| Store     | Variable (Wert `true`)                           | Secrets                                                                | Gültig              |
| --------- | ------------------------------------------------ | ---------------------------------------------------------------------- | ------------------- |
| WordPress | `PUBLISH_WORDPRESS_ORG`                          | `WPORG_SVN_USERNAME`, `WPORG_SVN_PASSWORD`                             | läuft nicht ab      |
| TYPO3     | `PUBLISH_TYPO3_TER`                              | `TYPO3_API_TOKEN`                                                      | wie gewählt: 1 Jahr |
| Shopware  | `PUBLISH_SHOPWARE_STORE`, `PUBLISH_SHOPWARE_APP` | `SHOPWARE_CLI_ACCOUNT_CLIENT_ID`, `SHOPWARE_CLI_ACCOUNT_CLIENT_SECRET` | nicht dokumentiert  |
| Shopify   | `PUBLISH_SHOPIFY_APP`                            | `SHOPIFY_SERVICE_ACCOUNT_TOKEN`                                        | höchstens 180 Tage  |
| Drupal    | `PUBLISH_DRUPAL_ORG`                             | `DRUPALORG_TOKEN`                                                      | höchstens 1 Jahr    |
| Magento   | `PUBLISH_MAGENTO_MARKETPLACE`                    | `MAGENTO_EQP_APP_ID`, `MAGENTO_EQP_APP_SECRET`                         | nicht dokumentiert  |

### Kalender

| Wann                       | Was                                                                                                       |
| -------------------------- | --------------------------------------------------------------------------------------------------------- |
| alle 5 Monate              | Neues Shopify-Token                                                                                       |
| einmal im Jahr             | Neue Tokens für TYPO3 und Drupal; API-Version von Shopify in `shopify.app.toml`                           |
| spätestens nach 11 Monaten | Ein Update des Magento-Moduls, sonst entfernt Adobe den Eintrag                                           |
| neue Plattform-Version     | Plugin testen, dann die unterstützte Version anheben. Magento lässt nach einem Patch-Release 30 Tage Zeit |

Die Upload-Jobs sind gegen Nachbauten der Schnittstellen getestet, nicht gegen die echten Stores. Beobachten Sie den ersten automatischen Upload in jeden Store.

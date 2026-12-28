# Adobe Commerce Marketplace (Magento)

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch) · [All stores](./README.md)

Module: `BAUERGROUP_AccessibilityWidget`, package `bauer-group/accessibility-widget-magento`. Texts, pictures and the user guide are in [`listing`](../../packages/shop/magento/listing/).

## Settle these points first

- **Licence:** the Development Terms (section 19) forbid copyleft code in extensions. The module is MIT and contains no code of the widget. BAUER GROUP holds the rights to the widget, has the right to relicense outside contributions through the CLA, and is therefore not bound to the AGPL when it provides the widget itself. If the reviewer asks, answer with this.
- **Fee:** the Master Terms (section 3) ask for 15 percent of the revenue from an external service that is offered with an extension. The extension and the service are free, so nothing is due. Check this again if we sell something with it.
- **Own terms and privacy policy** for the extension are required (section 7). The privacy policy is [online](https://accessibility-integration.widget.professional-hosting.com/datenschutz.html).

## First listing

1. **Account:** open a company account at <https://commercedeveloper.adobe.com>. The vendor name must be `bauer-group`, like the first part of the package name; it cannot be changed after the first sale.
2. **Profile:** address, PayPal address and tax form (both also for free extensions), support address, privacy policy, logo, and the trader details that the EU requires. The last ones are public.
3. **New extension:** title, platform **M2**, price 0. A normal account may offer it only for **Open Source**, not for Adobe Commerce.
4. **Technical submission:** the ZIP and the user guide (`magento-user-guide.pdf`) of the GitHub release, licence MIT, release notes.
5. **Marketing submission:** description, category, icon and pictures from the folder above.
6. Submit both. Adobe has up to 90 business days; no answer by then counts as a rejection.

## Switching on the automatic updates

1. In the portal, open **Marketplace Profile → Manage API Keys → Create API Access Key**.
2. Save the two values as the secrets `MAGENTO_EQP_APP_ID` and `MAGENTO_EQP_APP_SECRET`. The key can do everything in the account.
3. When the first version is live, set the variable `PUBLISH_MAGENTO_MARKETPLACE` to `true`.

The workflow **Magento Marketplace** runs after each release and once a day. It sends a new version only if the module changed and no other version is in review, and copies texts and pictures from the version that is live.

## Maintenance

- **Red run:** Adobe rejected a version. The run stays red every day until a corrected version is submitted. The report is in the portal.
- **New Magento version:** Adobe writes if its test fails. Then we have 30 days after a patch release and 60 days after a minor release. Otherwise the listing disappears from the search.
- **At least one update a year,** or Adobe removes the listing.
- **Changed texts or pictures:** enter them in the portal with the next version by hand; from then on they are copied.
- GitHub switches the daily run off after 60 days without activity in the repository. Switch it on again under **Actions**.

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch** · [Alle Stores](./README.md#-deutsch)

Modul: `BAUERGROUP_AccessibilityWidget`, Paket `bauer-group/accessibility-widget-magento`. Texte, Bilder und Benutzerhandbuch liegen in [`listing`](../../packages/shop/magento/listing/).

### Zuerst klären

- **Lizenz:** Die Development Terms (Abschnitt 19) verbieten Copyleft-Code in Erweiterungen. Das Modul ist MIT und enthält keinen Code des Widgets. BAUER GROUP hält die Rechte am Widget, darf fremde Beiträge dank CLA auch anders lizenzieren und ist deshalb nicht an die AGPL gebunden, wenn sie das Widget selbst bereitstellt. Bei einer Rückfrage so antworten.
- **Gebühr:** Die Master Terms (Abschnitt 3) verlangen 15 Prozent des Umsatzes mit einem externen Dienst, der mit einer Erweiterung angeboten wird. Erweiterung und Dienst sind kostenlos, also fällt nichts an. Neu prüfen, falls wir damit etwas verkaufen.
- **Eigene Nutzungsbedingungen und Datenschutzerklärung** für die Erweiterung sind Pflicht (Abschnitt 7). Die Datenschutzerklärung ist [online](https://accessibility-integration.widget.professional-hosting.com/datenschutz.html).

### Zum ersten Mal einstellen

1. **Konto:** unter <https://commercedeveloper.adobe.com> ein Firmenkonto eröffnen. Der Anbietername muss `bauer-group` lauten, wie der erste Teil des Paketnamens; nach dem ersten Verkauf ist er nicht mehr änderbar.
2. **Profil:** Anschrift, PayPal-Adresse und Steuerformular (beides auch für kostenlose Erweiterungen), Support-Adresse, Datenschutzerklärung, Logo und die Händlerangaben, die die EU verlangt. Letztere sind öffentlich.
3. **Neue Erweiterung:** Titel, Plattform **M2**, Preis 0. Ein normales Konto darf sie nur für **Open Source** anbieten, nicht für Adobe Commerce.
4. **Technische Einreichung:** das ZIP und das Benutzerhandbuch (`magento-user-guide.pdf`) vom GitHub-Release, Lizenz MIT, Versionshinweise.
5. **Marketing-Einreichung:** Beschreibung, Kategorie, Symbol und Bilder aus dem Ordner oben.
6. Beides einreichen. Adobe hat bis zu 90 Werktage; keine Antwort bis dahin gilt als Ablehnung.

### Automatische Updates einschalten

1. Im Portal **Marketplace Profile → Manage API Keys → Create API Access Key** öffnen.
2. Die beiden Werte als Secrets `MAGENTO_EQP_APP_ID` und `MAGENTO_EQP_APP_SECRET` speichern. Der Schlüssel darf im Konto alles.
3. Sobald die erste Version online ist, die Variable `PUBLISH_MAGENTO_MARKETPLACE` auf `true` setzen.

Der Workflow **Magento Marketplace** läuft nach jedem Release und einmal am Tag. Er sendet eine neue Version nur, wenn sich das Modul geändert hat und keine andere in Prüfung ist, und übernimmt Texte und Bilder von der veröffentlichten Version.

### Pflege

- **Roter Lauf:** Adobe hat eine Version abgelehnt. Der Lauf bleibt jeden Tag rot, bis eine korrigierte Version eingereicht ist. Der Bericht steht im Portal.
- **Neue Magento-Version:** Adobe schreibt, wenn der eigene Test fehlschlägt. Dann haben wir nach einem Patch-Release 30 Tage und nach einem Minor-Release 60 Tage Zeit. Sonst verschwindet der Eintrag aus der Suche.
- **Mindestens ein Update im Jahr,** sonst entfernt Adobe den Eintrag.
- **Geänderte Texte oder Bilder:** mit der nächsten Version von Hand im Portal eintragen; ab dann werden sie übernommen.
- GitHub schaltet den täglichen Lauf nach 60 Tagen ohne Aktivität im Repository ab. Unter **Actions** wieder einschalten.

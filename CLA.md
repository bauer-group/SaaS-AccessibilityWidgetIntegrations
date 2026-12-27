# Contributing & Licensing of Contributions

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

This repository contains the **integrations** for the BAUER GROUP Accessibility
Widget. They are permissively licensed (MIT; the Drupal module and the TYPO3 extension GPL-2.0-or-later).
Because there is **no dual-licensing** here, no copyright-assignment or relicensing
CLA is required — contributions follow the standard **inbound = outbound** model.

## Inbound = Outbound

By submitting a contribution (a pull request, patch, or any other code,
documentation, or material), you agree that your contribution is licensed under
the **same license as the file(s) you modify**:

- **MIT License** for everything in this repository, **except**
- **GNU GPL-2.0-or-later** for the Drupal module (`packages/cms/drupal/...`), as
  required by Drupal.org, and the TYPO3 extension (`packages/cms/typo3/...`), as
  requested by TYPO3.

You retain copyright to your contribution; you simply license it under the terms
above so the project can use, ship, and sublicense it.

> Note: This applies only to the integrations in **this** repository. The
> Accessibility Widget itself lives in a separate, dual-licensed repository with
> its own contribution terms.

## Developer Certificate of Origin

Please sign off your commits (`git commit -s`) to certify the
[Developer Certificate of Origin 1.1](https://developercertificate.org/): that you
wrote the contribution or have the right to submit it under the license above.

```text
Signed-off-by: Your Name <you@example.com>
```

A check on every pull request from a fork looks for this line in each commit. To add it
later:

```bash
git fetch https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations main
git rebase --signoff FETCH_HEAD
git push --force-with-lease
```

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

Dieses Repository enthält die **Integrationen** für das BAUER GROUP Accessibility
Widget. Sie sind permissiv lizenziert (MIT; das Drupal-Modul und die TYPO3-Extension GPL-2.0-or-later). Da
es hier **kein Dual-Licensing** gibt, ist kein Copyright-Assignment- oder
Relicensing-CLA nötig — Beiträge folgen dem Standardmodell **inbound = outbound**.

## Inbound = Outbound

Mit dem Einreichen eines Beitrags (Pull Request, Patch oder beliebigem anderen
Code, Dokumentation oder Material) stimmst du zu, dass dein Beitrag unter
**derselben Lizenz wie die von dir geänderte(n) Datei(en)** steht:

- **MIT-Lizenz** für alles in diesem Repository, **außer**
- **GNU GPL-2.0-or-later** für das Drupal-Modul (`packages/cms/drupal/...`), wie von
  Drupal.org gefordert, und die TYPO3-Extension (`packages/cms/typo3/...`), wie von
  TYPO3 gewünscht.

Du behältst das Urheberrecht an deinem Beitrag; du lizenzierst ihn lediglich unter
den obigen Bedingungen, damit das Projekt ihn nutzen, ausliefern und sublizenzieren
kann.

> Hinweis: Dies gilt nur für die Integrationen in **diesem** Repository. Das
> Accessibility Widget selbst liegt in einem separaten, dual-lizenzierten
> Repository mit eigenen Beitragsbedingungen.

## Developer Certificate of Origin

Bitte signiere deine Commits (`git commit -s`), um das
[Developer Certificate of Origin 1.1](https://developercertificate.org/) zu
bestätigen: dass du den Beitrag selbst verfasst hast oder berechtigt bist, ihn
unter der obigen Lizenz einzureichen.

```text
Signed-off-by: Dein Name <du@example.com>
```

Bei jedem Pull Request aus einem Fork prüft die CI, ob jeder Commit diese Zeile hat.
Nachträglich ergänzen:

```bash
git fetch https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations main
git rebase --signoff FETCH_HEAD
git push --force-with-lease
```

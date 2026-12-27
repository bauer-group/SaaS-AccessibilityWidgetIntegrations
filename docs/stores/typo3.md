# TYPO3 Extension Repository (TER)

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch) · [All stores](./README.md)

Extension key: `bauergroup_accessibility`. TYPO3 allows at most 30 characters, so it goes without "widget". TER reads title, description and supported versions from `composer.json` and `ext_emconf.php`.

## First listing

1. **Account:** create one on <https://typo3.org>. The security team writes to its address and expects an answer within 10 days, so a person must read it.
2. **Key:** register `bauergroup_accessibility` at <https://extensions.typo3.org/my-extensions>. Do this before the package goes to packagist.org: a key that was published there first cannot be claimed any more.
3. **Token:** create one at <https://extensions.typo3.org/my-access-tokens/create/> with the scopes `extension:read` and `extension:write`, limited to this key. Choose one year; the default of 7 days would stop the updates after a week. TER shows the token only once.
4. **GitHub:** save the token as the secret `TYPO3_API_TOKEN` and set the variable `PUBLISH_TYPO3_TER` to `true`.
5. **First version:** the next release publishes it. For the present release, start **Release Artifacts** by hand with its tag.
6. **Extension page:** enter repository, issues, manual (the README on GitHub) and the tags `Accessibility`, `a11y`, `WCAG`, `Barrierefreiheit`. Leave the Composer name empty while the package is not on packagist.org, because TER would show a command that fails.

With each upload we confirm that the extension is under the GPL. That is true for the extension; the widget it loads has its own licence and is not part of the archive.

## Maintenance

- **Per release:** nothing. TER checks the upload automatically.
- **Once a year:** new token, same steps, before the old one expires.
- **New TYPO3 version:** test, then extend the range in `composer.json` and `ext_emconf.php`. TER rejects extensions that support no maintained version.
- **Faulty version:** owners cannot delete one. Release a corrected one.

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch** · [Alle Stores](./README.md#-deutsch)

Extension Key: `bauergroup_accessibility`. TYPO3 erlaubt höchstens 30 Zeichen, deshalb ohne „widget“. Titel, Beschreibung und unterstützte Versionen liest TER aus `composer.json` und `ext_emconf.php`.

### Zum ersten Mal einstellen

1. **Konto:** eines auf <https://typo3.org> anlegen. Das Security-Team schreibt an dessen Adresse und erwartet innerhalb von 10 Tagen eine Antwort; ein Mensch muss sie also lesen.
2. **Key:** `bauergroup_accessibility` unter <https://extensions.typo3.org/my-extensions> registrieren. Und zwar, bevor das Paket auf packagist.org erscheint: Ein Key, der dort zuerst veröffentlicht wurde, lässt sich nicht mehr beanspruchen.
3. **Token:** eines unter <https://extensions.typo3.org/my-access-tokens/create/> mit den Rechten `extension:read` und `extension:write` anlegen, beschränkt auf diesen Key. Ein Jahr wählen; mit den voreingestellten 7 Tagen kämen nach einer Woche keine Updates mehr an. TER zeigt das Token nur einmal.
4. **GitHub:** das Token als Secret `TYPO3_API_TOKEN` speichern und die Variable `PUBLISH_TYPO3_TER` auf `true` setzen.
5. **Erste Version:** Das nächste Release veröffentlicht sie. Für das aktuelle Release **Release Artifacts** von Hand mit dessen Tag starten.
6. **Seite der Extension:** Repository, Issues, Handbuch (das README auf GitHub) und die Tags `Accessibility`, `a11y`, `WCAG`, `Barrierefreiheit` eintragen. Den Composer-Namen leer lassen, solange das Paket nicht auf packagist.org liegt, sonst zeigt TER einen Befehl, der fehlschlägt.

Mit jedem Upload bestätigen wir, dass die Extension unter der GPL steht. Für die Extension stimmt das; das geladene Widget hat eine eigene Lizenz und ist nicht im Archiv.

### Pflege

- **Je Release:** nichts. TER prüft den Upload automatisch.
- **Einmal im Jahr:** neues Token mit denselben Schritten, bevor das alte abläuft.
- **Neue TYPO3-Version:** testen, dann den Bereich in `composer.json` und `ext_emconf.php` erweitern. TER lehnt Extensions ab, die keine gepflegte Version unterstützen.
- **Fehlerhafte Version:** Löschen geht nicht. Eine korrigierte veröffentlichen.

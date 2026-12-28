# WordPress.org

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch) · [All stores](./README.md)

Slug: `bauergroup-accessibility-widget`. All texts come from the plugin itself, mostly from `readme.txt`; the pictures are in [`.wordpress-org`](../../packages/cms/wordpress/.wordpress-org/).

## First listing

1. **Account:** create the user `bauergroup` on WordPress.org with a company address that a person reads (no automatic replies). The name must match `Contributors` in `readme.txt`. Switch on two-factor login; it is mandatory.
2. **Build the ZIP** on the released commit: `node scripts/package-plugins.mjs`. Take `dist-artifacts/wordpress-org/bauergroup-accessibility-widget.zip`, not the ZIP of the GitHub release: that one has the header `Update URI`, which the review rejects.
3. **Submit** it at <https://wordpress.org/plugins/developers/add/>. Check that the page shows the slug above. It can be changed once before the review starts, and never after the approval.
4. **Answer the review** in the same e-mail thread. Likely questions:
   - _Script from a CDN:_ guideline 8 allows it for a hosted service. The section "External services" in `readme.txt` describes ours.
   - _"Powered by":_ the hosted service prints this line, not the plugin, and the settings can hide it. It stays on by default (decision of the owner), even if the store rejects the plugin for it. The plugin is then still available from GitHub.
   - _Other accessibility plugins:_ the first list in the description names the differences.

## Switching on the automatic updates

1. In the WordPress.org profile, create an SVN password (it is not the login password). Save it as the secret `WPORG_SVN_PASSWORD` and the user name as `WPORG_SVN_USERNAME`.
2. Set the variable `PUBLISH_WORDPRESS_ORG` to `true`.
3. Remove the header `Update URI`, the comment below it and its check in `test/php/run.php`, in a commit of the type `fix(wordpress)`. Its release uploads the first version, so do this last.
4. For the live preview, a committer opens **Advanced** on the plugin page and makes it public.

Sites with the ZIP from GitHub get no updates from WordPress.org. Their owners upload the new ZIP once and choose **Replace current with uploaded**. They must not delete the plugin first, because that deletes its settings. Say so in the release notes.

## Maintenance

- **Per release:** nothing. New versions are scanned and reach the sites after about 6 hours.
- **New WordPress version:** test, then raise `Tested up to` in `readme.txt` (`7.2`, not `7.2.1`).
- **Pictures:** change them only in `.wordpress-org`; the upload deletes everything else in the store. They go out with the next release that changes the plugin.
- Keep `readme.txt` below 10 KB: remove old changelog entries.

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch** · [Alle Stores](./README.md#-deutsch)

Slug: `bauergroup-accessibility-widget`. Alle Texte kommen aus dem Plugin selbst, vor allem aus `readme.txt`; die Bilder liegen in [`.wordpress-org`](../../packages/cms/wordpress/.wordpress-org/).

### Zum ersten Mal einstellen

1. **Konto:** auf WordPress.org den Benutzer `bauergroup` anlegen, mit einer Firmenadresse, die ein Mensch liest (keine automatischen Antworten). Der Name muss zu `Contributors` in `readme.txt` passen. Die Anmeldung in zwei Schritten einschalten; sie ist Pflicht.
2. **ZIP bauen** auf dem veröffentlichten Commit: `node scripts/package-plugins.mjs`. Nehmen Sie `dist-artifacts/wordpress-org/bauergroup-accessibility-widget.zip`, nicht das ZIP vom GitHub-Release: Das enthält die Kopfzeile `Update URI`, die die Prüfung ablehnt.
3. **Einreichen** unter <https://wordpress.org/plugins/developers/add/>. Prüfen, ob dort der Slug von oben steht. Er lässt sich einmal ändern, bevor die Prüfung beginnt, und nach der Freigabe nie mehr.
4. **Rückfragen** im selben E-Mail-Verlauf beantworten. Wahrscheinlich sind:
   - _Skript von einem CDN:_ Richtlinie 8 erlaubt das für einen gehosteten Dienst. Der Abschnitt „External services“ in `readme.txt` beschreibt unseren.
   - _„Powered by“:_ Die Zeile zeigt der gehostete Dienst an, nicht das Plugin, und die Einstellungen können sie ausblenden. Sie bleibt standardmäßig an (Entscheidung des Eigentümers), auch wenn der Store das Plugin deshalb ablehnt. Das Plugin gibt es dann weiter über GitHub.
   - _Andere Plugins für Barrierefreiheit:_ Die erste Liste der Beschreibung nennt die Unterschiede.

### Automatische Updates einschalten

1. Im Profil auf WordPress.org ein SVN-Passwort erzeugen (nicht das Anmeldepasswort). Als Secret `WPORG_SVN_PASSWORD` speichern, den Benutzernamen als `WPORG_SVN_USERNAME`.
2. Die Variable `PUBLISH_WORDPRESS_ORG` auf `true` setzen.
3. Die Kopfzeile `Update URI`, den Kommentar darunter und ihre Prüfung in `test/php/run.php` entfernen, in einem Commit vom Typ `fix(wordpress)`. Dessen Release lädt die erste Version hoch, darum kommt das zuletzt.
4. Für die Live-Vorschau öffnet ein Berechtigter auf der Plugin-Seite **Advanced** und macht sie öffentlich.

Websites mit dem ZIP von GitHub bekommen keine Updates von WordPress.org. Ihre Betreiber laden das neue ZIP einmal hoch und wählen **Aktuelle durch hochgeladene Version ersetzen**. Das Plugin vorher nicht löschen, denn dabei gehen die Einstellungen verloren. Das gehört in die Versionshinweise.

### Pflege

- **Je Release:** nichts. Neue Versionen werden geprüft und erreichen die Websites nach etwa 6 Stunden.
- **Neue WordPress-Version:** testen, dann `Tested up to` in `readme.txt` anheben (`7.2`, nicht `7.2.1`).
- **Bilder:** nur in `.wordpress-org` ändern; der Upload löscht im Store alles andere. Sie gehen mit dem nächsten Release hinaus, das das Plugin ändert.
- `readme.txt` unter 10 KB halten: alte Einträge im Änderungsprotokoll entfernen.

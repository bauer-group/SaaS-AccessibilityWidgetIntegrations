# Drupal.org

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch) · [All stores](./README.md)

Project name: `bauergroup_accessibility_widget`. Drupal.org has no review and no upload of files: we push the module to its Git server and publish a release there.

## First listing

1. **Account:** Drupal.org allows only personal accounts for this, no shared company account. Open the tab **DrupalCode access** in the profile, sign in at <https://git.drupalcode.org> and accept the terms.
2. **Project:** at <https://www.drupal.org/project/add> choose **Module project**, type **Full project**, short name `bauergroup_accessibility_widget`. The texts are in [`LISTING.md`](../../packages/cms/drupal/LISTING.md).
3. **Push the first version.** Do not copy the folder into a new repository, because the automatic push would not fit its history:

   ```bash
   sha=$(git subtree split --prefix=packages/cms/drupal/bauergroup_accessibility_widget v4.0.0)
   git push https://git.drupalcode.org/project/bauergroup_accessibility_widget.git \
     "$sha:refs/heads/4.x" "$sha:refs/tags/4.0.0"
   ```

4. **Publish:** on the project page choose **Add new release**, select the tag, save, choose the type, paste the notes, save.
5. **Security coverage:** ten days later you can apply for it. It cannot be undone, and it obliges us to fix reported gaps.

## Switching on the automatic updates

1. **Ask first:** the rules want automation to be approved. One short question at <https://git.drupalcode.org/project/infrastructure/-/issues> is the safe way: we push branch and tag of our own module from GitHub, a few times a month. Write it in your own words; unreviewed AI texts are closed there.
2. **Token:** in the project, **Settings → Access tokens → Add new token**, scope `write_repository`, role **Developer** (**Maintainer** if the push is refused), valid for one year.
3. **GitHub:** save it as the secret `DRUPALORG_TOKEN` and set the variable `PUBLISH_DRUPAL_ORG` to `true`.

## Maintenance

- **Per release that changes the module:** GitHub creates an issue "Publish release X on Drupal.org" with the steps and the finished notes. It takes a few minutes; Drupal.org offers no way to automate it. Until then no site gets the update.
- **Once a year:** new token. Drupal.org reminds you by e-mail.
- **After a new major version:** mark the new branch as supported under **Administer releases**.
- A published release is final. Correct mistakes with a new one.

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch** · [Alle Stores](./README.md#-deutsch)

Projektname: `bauergroup_accessibility_widget`. Drupal.org hat keine Prüfung und keinen Datei-Upload: Wir übertragen das Modul auf den Git-Server von Drupal.org und veröffentlichen dort ein Release.

### Zum ersten Mal einstellen

1. **Konto:** Drupal.org erlaubt dafür nur persönliche Konten, kein gemeinsames Firmenkonto. Im Profil den Reiter **DrupalCode access** öffnen, unter <https://git.drupalcode.org> anmelden und die Bedingungen annehmen.
2. **Projekt:** unter <https://www.drupal.org/project/add> **Module project** wählen, Typ **Full project**, Kurzname `bauergroup_accessibility_widget`. Die Texte stehen in [`LISTING.md`](../../packages/cms/drupal/LISTING.md).
3. **Erste Version übertragen.** Den Ordner nicht in ein neues Repository kopieren, sonst passt der automatische Upload nicht zu dessen Verlauf:

   ```bash
   sha=$(git subtree split --prefix=packages/cms/drupal/bauergroup_accessibility_widget v4.0.0)
   git push https://git.drupalcode.org/project/bauergroup_accessibility_widget.git \
     "$sha:refs/heads/4.x" "$sha:refs/tags/4.0.0"
   ```

4. **Veröffentlichen:** auf der Projektseite **Add new release** wählen, den Tag auswählen, speichern, den Typ wählen, die Hinweise einfügen, speichern.
5. **Sicherheitsbetreuung:** lässt sich nach zehn Tagen beantragen. Sie ist nicht rückgängig zu machen und verpflichtet uns, gemeldete Lücken zu schließen.

### Automatische Updates einschalten

1. **Vorher fragen:** Nach den Regeln muss Automatisierung genehmigt sein. Sicher ist eine kurze Frage unter <https://git.drupalcode.org/project/infrastructure/-/issues>: Wir übertragen Branch und Tag unseres eigenen Moduls von GitHub aus, einige Male im Monat. In eigenen Worten schreiben; ungeprüfte KI-Texte werden dort geschlossen.
2. **Token:** im Projekt **Settings → Access tokens → Add new token**, Recht `write_repository`, Rolle **Developer** (**Maintainer**, falls der Upload abgelehnt wird), gültig für ein Jahr.
3. **GitHub:** als Secret `DRUPALORG_TOKEN` speichern und die Variable `PUBLISH_DRUPAL_ORG` auf `true` setzen.

### Pflege

- **Je Release, das das Modul ändert:** GitHub legt ein Issue „Publish release X on Drupal.org“ mit den Schritten und den fertigen Hinweisen an. Das dauert wenige Minuten; automatisieren lässt es sich bei Drupal.org nicht. Bis dahin bekommt keine Website das Update.
- **Einmal im Jahr:** neues Token. Drupal.org erinnert per E-Mail.
- **Nach einer neuen Hauptversion:** den neuen Branch unter **Administer releases** als unterstützt markieren.
- Ein veröffentlichtes Release ist endgültig. Fehler mit einem neuen korrigieren.

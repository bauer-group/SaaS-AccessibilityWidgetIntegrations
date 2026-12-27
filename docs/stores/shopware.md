# Shopware Store

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch) · [All stores](./README.md)

There are two packages, because Shopware Cloud runs no plugins with PHP:

| Package                                  | For                    | Technical name                     |
| ---------------------------------------- | ---------------------- | ---------------------------------- |
| [Plugin](../../packages/shop/shopware/)  | shops on an own server | `BAUERGROUPAccessibilityWidget`    |
| [App](../../packages/shop/shopware-app/) | Shopware Cloud         | `BAUERGROUPAccessibilityWidgetApp` |

The app needs no server of ours. List the plugin first: whether the store takes both as two entries has to be asked there (**Extension Partner** support). If it does, repeat the steps below for the app.

## First listing

1. **Account:** in the [Shopware account](https://account.shopware.com), accept the Extension Partner contract and complete the manufacturer profile (logo, German and English text).
2. **Create the extension** `BAUERGROUPAccessibilityWidget` with the licence **MIT**. Neither can be changed later.
3. **Access for uploads:** under **Extension Partner → Development**, generate a client ID and a client secret. They are valid for all our extensions, so treat them like a password.
4. **Texts and pictures** are in the plugin folder, in `.config/shopware-extension.yml` and `store/`. Send them with [shopware-cli](https://developer.shopware.com/docs/products/tools/cli/) (on Windows in Docker or WSL), with both values of step 3 in the environment as `SHOPWARE_CLI_ACCOUNT_CLIENT_ID` and `SHOPWARE_CLI_ACCOUNT_CLIENT_SECRET`:

   ```bash
   shopware-cli account producer extension info push packages/shop/shopware/BAUERGROUPAccessibilityWidget
   ```

   Then complete in the account: category, price, availability.

5. **Test environment:** install the extension in the test shop of the partner account and set it up, because the testers start there.
6. **Upload the ZIP** of the GitHub release and request the review. An automatic check comes first, then a test by a person. After three failed tests Shopware can block an extension for up to 12 weeks, so read the findings carefully.
7. **Publish** the extension in the account after the approval.

Ask for legal advice on two points: does the address of the visitor, which `widgets.professional-hosting.com` sees, belong under "Subprocessor", and does loading the panel need the consent of the visitor?

## Switching on the automatic updates

Save the two values of step 3 as secrets of the same names and set the variable `PUBLISH_SHOPWARE_STORE` to `true`. For the app it is `PUBLISH_SHOPWARE_APP`.

## Maintenance

- **With each change of the plugin:** an entry under `## Unreleased` in `CHANGELOG_en-GB.md` and `CHANGELOG_de-DE.md`. Without it, Shopware rejects the version.
- **Per release:** if the run warns that the review is still running, look at the result in the account. Whether Shopware also tests updates by hand is not documented; watch the first one.
- **Texts and pictures:** change them in the repository. The next release sends them, and they are live at once.
- **New Shopware version:** test, then extend the range in `composer.json` and release.
- **Faulty version:** can be withdrawn in the account within 3 days.

Do not run `info pull`: it rewrites `composer.json` and writes logins of demo shops into the files in plain text.

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch** · [Alle Stores](./README.md#-deutsch)

Es gibt zwei Pakete, weil in der Shopware Cloud keine Plugins mit PHP laufen:

| Paket                                    | Für                      | Technischer Name                   |
| ---------------------------------------- | ------------------------ | ---------------------------------- |
| [Plugin](../../packages/shop/shopware/)  | Shops auf eigenem Server | `BAUERGROUPAccessibilityWidget`    |
| [App](../../packages/shop/shopware-app/) | Shopware Cloud           | `BAUERGROUPAccessibilityWidgetApp` |

Die App braucht keinen Server von uns. Zuerst das Plugin einstellen: Ob der Store beide als zwei Einträge annimmt, muss dort erfragt werden (Support für **Extension Partner**). Falls ja, die Schritte unten für die App wiederholen.

### Zum ersten Mal einstellen

1. **Konto:** im [Shopware-Account](https://account.shopware.com) den Extension-Partner-Vertrag annehmen und das Herstellerprofil ausfüllen (Logo, deutscher und englischer Text).
2. **Erweiterung anlegen:** `BAUERGROUPAccessibilityWidget` mit der Lizenz **MIT**. Beides lässt sich später nicht ändern.
3. **Zugang für Uploads:** unter **Extension Partner → Development** eine Client-ID und ein Client-Secret erzeugen. Sie gelten für alle unsere Erweiterungen, also wie ein Passwort behandeln.
4. **Texte und Bilder** liegen im Plugin-Ordner, in `.config/shopware-extension.yml` und `store/`. Mit [shopware-cli](https://developer.shopware.com/docs/products/tools/cli/) senden (unter Windows in Docker oder WSL), dabei die beiden Werte aus Schritt 3 als Umgebungsvariablen `SHOPWARE_CLI_ACCOUNT_CLIENT_ID` und `SHOPWARE_CLI_ACCOUNT_CLIENT_SECRET` setzen:

   ```bash
   shopware-cli account producer extension info push packages/shop/shopware/BAUERGROUPAccessibilityWidget
   ```

   Danach im Account ergänzen: Kategorie, Preis, Verfügbarkeit.

5. **Testumgebung:** die Erweiterung im Testshop des Partner-Accounts installieren und einrichten, denn dort beginnen die Prüfer.
6. **ZIP** vom GitHub-Release hochladen und die Prüfung anfordern. Zuerst läuft eine automatische Prüfung, dann testet ein Mensch. Nach drei fehlgeschlagenen Tests kann Shopware eine Erweiterung bis zu 12 Wochen sperren, also die Befunde genau lesen.
7. **Veröffentlichen:** nach der Freigabe die Erweiterung im Account veröffentlichen.

Zwei Punkte rechtlich klären: Gehört die IP-Adresse der Besucher, die `widgets.professional-hosting.com` sieht, unter „Unterauftragsverarbeiter“, und braucht das Laden des Panels die Einwilligung der Besucher?

### Automatische Updates einschalten

Die beiden Werte aus Schritt 3 als Secrets mit denselben Namen speichern und die Variable `PUBLISH_SHOPWARE_STORE` auf `true` setzen. Für die App heißt sie `PUBLISH_SHOPWARE_APP`.

### Pflege

- **Bei jeder Änderung am Plugin:** ein Eintrag unter `## Unreleased` in `CHANGELOG_en-GB.md` und `CHANGELOG_de-DE.md`. Ohne ihn lehnt Shopware die Version ab.
- **Je Release:** Meldet der Lauf, dass die Prüfung noch andauert, das Ergebnis im Account ansehen. Ob Shopware auch Updates von Hand testet, ist nicht dokumentiert; beobachten Sie das erste.
- **Texte und Bilder:** im Repository ändern. Das nächste Release sendet sie, und sie sind sofort online.
- **Neue Shopware-Version:** testen, dann den Bereich in `composer.json` erweitern und veröffentlichen.
- **Fehlerhafte Version:** lässt sich innerhalb von 3 Tagen im Account zurückziehen.

`info pull` nicht ausführen: Der Befehl schreibt `composer.json` um und legt Zugangsdaten von Demoshops im Klartext in den Dateien ab.

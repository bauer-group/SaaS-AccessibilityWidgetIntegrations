# Accessibility Widget — Shopify App

<a id="english"></a>

> The app for the Shopify App Store. Merchants install it, switch the panel on with one click and set it up in the theme editor. No code, no files.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

For the way without the app (paste one code, or theme files for developers) see [`packages/shop/shopify`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/packages/shop/shopify). A store should use only one of the two ways: remove the pasted code before you switch the app on.

## How it is built

| Part                                                                                                                       | Runs at    | Purpose                                                                                                     |
| -------------------------------------------------------------------------------------------------------------------------- | ---------- | ----------------------------------------------------------------------------------------------------------- |
| [`extensions/accessibility-panel`](./extensions/)                                                                          | Shopify    | The app embed: settings in the theme editor (in every language of the widget), loads the panel in the store |
| [`services/app-server`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/services/app-server) | our server | The page of the app in the Shopify admin, the privacy notice, the mandatory webhooks                        |
| [`shopify.app.toml`](./shopify.app.toml)                                                                                   | —          | Configuration of the app: addresses, webhooks, permissions (none)                                           |

The server has no dependencies and no database. If it is down, the panel keeps working in the stores.

The app embed and its English and German texts are generated from [`config/widget-config.mjs`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/config/widget-config.mjs) with `pnpm generate-config`; do not edit those by hand. The other languages are files of their own in `extensions/accessibility-panel/locales`, and the pages of the app have theirs in `services/app-server/server/shopify/locales`; the tests fail if a text is missing in one of them. The provider credit in the panel is off, because Shopify allows apps only a mark of 24 × 24 px in the store.

## Setting it up once

1. **Partner account:** sign in at <https://partners.shopify.com>. The App Store asks for a one-time registration fee. Complete the identity verification in the account; without it no new app can be submitted. In the settings of the account, enter an emergency developer contact with e-mail and phone number. Allow mail from `noreply@shopify.com`, because unanswered questions stop the review.
2. **Create the app:** in the Dev Dashboard, create the app `BAUER GROUP Accessibility`. Copy the client ID from the settings of the app into `client_id` in `shopify.app.toml` and commit it (it is public). Do not run `shopify app config link`: it overwrites the file with the settings of the empty app. The e-mail address for the API contact must not contain the word “Shopify”.
3. **DNS:** point `accessibility-app.widget.professional-hosting.com` to the server; with a Cloudflare Tunnel, Cloudflare sets the entry itself. Shopify does not allow its own name or “example” in the domain.
4. **Server:** set up the [app server](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/services/app-server#hosting) with Coolify, Traefik or a Cloudflare Tunnel. Enter `SHOPIFY_API_KEY` (client ID) and `SHOPIFY_API_SECRET` from the settings of the app. Check: <https://accessibility-app.widget.professional-hosting.com/health> answers `ok`.
5. **Ports and certificate:** Shopify scans the server with Nmap and asks about every unexpected open port. Only 80 and 443 may be open to everyone. Coolify opens 8000, 6001 and 6002 as well: close them once its dashboard runs on a domain of its own. Limit SSH (22) to known addresses, and give no database a public port. Use the firewall of the hosting provider. Check from another network: `nmap -Pn -p- accessibility-app.widget.professional-hosting.com`. The certificate must be valid; Shopify rejects self-signed ones. Behind a Cloudflare Tunnel our server has no open port at all; the scan then shows the ports of Cloudflare, so tell the reviewer that.
6. **Network policy:** required for every public app, even though this one never calls the Admin API. In the Dev Dashboard, open the app, go to **Settings** and choose **Create policy** on the card **IP allowlist**. Select **Block all external requests**, check that the app is listed under **Assigned apps**, set **Enforcement** to **Enforced** and save. Wait for **All changes applied**, which can take 30 minutes. A policy that is not enforced does not count. It is not part of `shopify.app.toml`, so no release changes it.
7. **Publish the app embed:** `npx @shopify/cli@5 app deploy --path packages/shop/shopify-app`.
8. **Try it:** install the app in a development store and go through the test steps in [`LISTING.md`](./LISTING.md). Check in the admin that the name of the app is not cut off in the side menu.
9. **Measure the speed:** the app may lower the Lighthouse performance score by at most 10 points. Use a development store with the theme Horizon and no other app. On **Online Store → Themes**, copy the link address of **View your store**; [PageSpeed Insights](https://pagespeed.web.dev/) can open this address despite the password. Test the home page, a product and a collection, mobile, several runs each, before and after switching the panel on. Weighted average: home 17 %, product 40 %, collection 43 %.
10. **Pictures and screencast:** most pictures are in [`listing`](./listing/). `LISTING.md` names the ones to make in the development store, and holds the shot list for the screencast that the review requires.
11. **App Store:** fill in the form with [`LISTING.md`](./LISTING.md), including its open fields. Opt out of protected customer data. Run the automated checks on the review page: the app can be submitted only when all of them pass. Only one new app can be in review at a time. Answer mails from the reviewers soon; if several rounds bring no result, Shopify pauses the submission.

After that, releases publish the app embed by themselves once the secret `SHOPIFY_SERVICE_ACCOUNT_TOKEN` and the variable `PUBLISH_SHOPIFY_APP=true` are set in GitHub, see [distribution](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/distribution.md#shopify-app-store). Coolify redeploys the server on every push that changes `services/app-server`.

## Development

```bash
npx @shopify/cli@5 app dev --path packages/shop/shopify-app   # with a development store
node --test "test/shopify-app/*.test.mjs"                     # from the root of the repository

# Shopify's security check. Needs no login, writes its results to the ignored folder .shopify
npx @shopify/cli@5 app security check --path packages/shop/shopify-app --skip-instructions --blocking high
```

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Die App für den Shopify App Store. Händler installieren sie, schalten das Panel mit einem Klick ein und stellen es im Theme-Editor ein. Kein Code, keine Dateien.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

Der Weg ohne App (einen Code einfügen oder Theme-Dateien für Entwickler) steht unter [`packages/shop/shopify`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/packages/shop/shopify). Ein Shop soll nur einen der beiden Wege nutzen: Entfernen Sie den eingefügten Code, bevor Sie die App einschalten.

### Aufbau

| Teil                                                                                                                       | Läuft bei    | Aufgabe                                                                                                  |
| -------------------------------------------------------------------------------------------------------------------------- | ------------ | -------------------------------------------------------------------------------------------------------- |
| [`extensions/accessibility-panel`](./extensions/)                                                                          | Shopify      | Die App-Einbettung: Einstellungen im Theme-Editor (in jeder Sprache des Widgets), lädt das Panel im Shop |
| [`services/app-server`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/services/app-server) | unser Server | Die Seite der App im Shopify-Adminbereich, der Datenschutzhinweis, die Pflicht-Webhooks                  |
| [`shopify.app.toml`](./shopify.app.toml)                                                                                   | —            | Konfiguration der App: Adressen, Webhooks, Berechtigungen (keine)                                        |

Der Server hat keine Abhängigkeiten und keine Datenbank. Fällt er aus, läuft das Panel in den Shops weiter.

Die App-Einbettung und ihre englischen und deutschen Texte werden aus [`config/widget-config.mjs`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/config/widget-config.mjs) mit `pnpm generate-config` erzeugt; nicht von Hand ändern. Die übrigen Sprachen liegen als eigene Dateien in `extensions/accessibility-panel/locales`, die der App-Seiten in `services/app-server/server/shopify/locales`; die Tests schlagen fehl, wenn irgendwo ein Text fehlt. Der Anbieterhinweis im Panel ist aus, weil Shopify Apps im Shop nur ein Zeichen von 24 × 24 px erlaubt.

### Einmalige Einrichtung

1. **Partner-Konto:** unter <https://partners.shopify.com> anmelden. Der App Store verlangt eine einmalige Registrierungsgebühr. Im Konto die Identitätsprüfung abschließen; ohne sie lässt sich keine neue App einreichen. In den Einstellungen des Kontos einen Notfallkontakt für Entwickler mit E-Mail und Telefonnummer eintragen. E-Mails von `noreply@shopify.com` zulassen, denn unbeantwortete Fragen halten die Prüfung an.
2. **App anlegen:** im Dev Dashboard die App `BAUER GROUP Accessibility` anlegen. Die Client-ID aus den Einstellungen der App in `shopify.app.toml` bei `client_id` eintragen und committen (sie ist öffentlich). `shopify app config link` nicht ausführen: Der Befehl überschreibt die Datei mit den Einstellungen der leeren App. Die E-Mail-Adresse für den API-Kontakt darf das Wort „Shopify“ nicht enthalten.
3. **DNS:** `accessibility-app.widget.professional-hosting.com` auf den Server zeigen lassen; bei einem Cloudflare Tunnel setzt Cloudflare den Eintrag selbst. Shopify erlaubt in der Domain weder den eigenen Namen noch „example“.
4. **Server:** den [App-Server](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/services/app-server#hosting) mit Coolify, Traefik oder einem Cloudflare Tunnel einrichten. `SHOPIFY_API_KEY` (Client-ID) und `SHOPIFY_API_SECRET` aus den Einstellungen der App eintragen. Kontrolle: <https://accessibility-app.widget.professional-hosting.com/health> antwortet mit `ok`.
5. **Ports und Zertifikat:** Shopify prüft den Server mit Nmap und fragt bei jedem unerwartet offenen Port nach. Nur 80 und 443 dürfen für alle offen sein. Coolify öffnet zusätzlich 8000, 6001 und 6002: Schließen Sie diese, sobald das Dashboard über eine eigene Domain läuft. SSH (22) auf bekannte Adressen begrenzen und keiner Datenbank einen öffentlichen Port geben. Am besten die Firewall des Hosters nutzen. Kontrolle aus einem anderen Netz: `nmap -Pn -p- accessibility-app.widget.professional-hosting.com`. Das Zertifikat muss gültig sein; selbst signierte lehnt Shopify ab. Hinter einem Cloudflare Tunnel hat unser Server gar keinen offenen Port; der Scan zeigt dann die Ports von Cloudflare, das bei Rückfragen so erklären.
6. **Netzwerkrichtlinie:** Pflicht für jede öffentliche App, auch wenn diese die Admin-API nie aufruft. Im Dev Dashboard die App öffnen, zu **Settings** gehen und auf der Karte **IP allowlist** **Create policy** wählen. **Block all external requests** auswählen, prüfen, ob die App unter **Assigned apps** steht, **Enforcement** auf **Enforced** setzen und speichern. Warten, bis **All changes applied** erscheint; das kann 30 Minuten dauern. Eine Richtlinie, die nicht auf **Enforced** steht, zählt nicht. Sie ist nicht Teil von `shopify.app.toml`, kein Release ändert sie also.
7. **App-Einbettung veröffentlichen:** `npx @shopify/cli@5 app deploy --path packages/shop/shopify-app`.
8. **Ausprobieren:** die App in einem Entwicklungsshop installieren und die Testschritte in [`LISTING.md`](./LISTING.md) durchgehen. Im Adminbereich prüfen, ob der Name der App im Seitenmenü nicht abgeschnitten ist.
9. **Geschwindigkeit messen:** Die App darf den Lighthouse-Wert für Leistung um höchstens 10 Punkte senken. Dazu einen Entwicklungsshop mit dem Theme Horizon und ohne andere Apps nutzen. Unter **Onlineshop → Themes** die Linkadresse von **Shop anzeigen** kopieren; [PageSpeed Insights](https://pagespeed.web.dev/) kann diese Adresse trotz Passwort öffnen. Startseite, ein Produkt und eine Kategorie mobil testen, jeweils mehrere Durchläufe, vor und nach dem Einschalten des Panels. Gewichteter Durchschnitt: Startseite 17 %, Produkt 40 %, Kategorie 43 %.
10. **Bilder und Bildschirmvideo:** Die meisten Bilder liegen in [`listing`](./listing/). `LISTING.md` nennt die, die im Entwicklungsshop aufzunehmen sind, und enthält den Ablauf für das Video, das die Prüfung verlangt.
11. **App Store:** das Formular mit [`LISTING.md`](./LISTING.md) ausfüllen, auch die dort noch offenen Felder. Bei geschützten Kundendaten angeben, dass die App keine nutzt. Die automatischen Prüfungen auf der Review-Seite starten: Einreichen geht erst, wenn alle bestanden sind. Es kann immer nur eine neue App in Prüfung sein. E-Mails der Prüfer bald beantworten; bringen mehrere Runden kein Ergebnis, setzt Shopify die Einreichung aus.

Danach veröffentlichen Releases die App-Einbettung von selbst, sobald in GitHub das Secret `SHOPIFY_SERVICE_ACCOUNT_TOKEN` und die Variable `PUBLISH_SHOPIFY_APP=true` gesetzt sind, siehe [Distribution](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/distribution.md#shopify-app-store). Coolify stellt den Server bei jedem Push neu bereit, der `services/app-server` ändert.

### Entwicklung

```bash
npx @shopify/cli@5 app dev --path packages/shop/shopify-app   # mit einem Entwicklungsshop
node --test "test/shopify-app/*.test.mjs"                     # im Hauptordner des Repositorys

# Sicherheitsprüfung von Shopify. Braucht keine Anmeldung, schreibt ihre Ergebnisse in den ignorierten Ordner .shopify
npx @shopify/cli@5 app security check --path packages/shop/shopify-app --skip-instructions --blocking high
```

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

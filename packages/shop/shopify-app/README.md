# Accessibility Widget — Shopify App

<a id="english"></a>

> The app for the Shopify App Store. Merchants install it, switch the panel on with one click and set it up in the theme editor. No code, no files.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

For the way without the app (paste one code, or theme files for developers) see [`packages/shop/shopify`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/packages/shop/shopify). A store should use only one of the two ways: remove the pasted code before you switch the app on.

## How it is built

| Part                                              | Runs at     | Purpose                                                                                                     |
| ------------------------------------------------- | ----------- | ----------------------------------------------------------------------------------------------------------- |
| [`extensions/accessibility-panel`](./extensions/) | Shopify     | The app embed: settings in the theme editor (in every language of the widget), loads the panel in the store |
| [`server`](./server/)                             | our Coolify | The page of the app in the Shopify admin, the privacy notice, the mandatory webhooks                        |
| [`shopify.app.toml`](./shopify.app.toml)          | —           | Configuration of the app: addresses, webhooks, permissions (none)                                           |

The server has no dependencies and no database. If it is down, the panel keeps working in the stores.

The app embed and its English and German texts are generated from [`config/widget-config.mjs`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/config/widget-config.mjs) with `pnpm generate-config`; do not edit those by hand. The other languages are files of their own in `extensions/accessibility-panel/locales`, and the pages of the app have theirs in `server/locales`; the tests fail if a text is missing in one of them. The provider credit in the panel is off, because Shopify allows apps only a mark of 24 × 24 px in the store.

## Setting it up once

1. **Partner account:** sign in at <https://partners.shopify.com>. The App Store asks for a one-time registration fee.
2. **Create the app:** in the Dev Dashboard, create the app `BAUER GROUP Accessibility`. Copy the client ID from the settings of the app into `client_id` in `shopify.app.toml` and commit it (it is public). Do not run `shopify app config link`: it overwrites the file with the settings of the empty app.
3. **DNS:** point `accessibility-shopify.widget.professional-hosting.com` to the Coolify server.
4. **Coolify:** new resource from this repository through the GitHub App of Coolify (added as “Public Repository”, Coolify does not deploy on push), build pack **Docker Compose**, base directory `/packages/shop/shopify-app`, compose file `/docker-compose.coolify.yml`, domain for port 3000 as above. Enter `SHOPIFY_API_KEY` (client ID) and `SHOPIFY_API_SECRET` from the settings of the app. Watch path: `packages/shop/shopify-app/**`. Check: <https://accessibility-shopify.widget.professional-hosting.com/health> answers `ok`.
5. **IP allowlist:** the app never calls the Admin API, so set the allowlist in the Dev Dashboard to block all addresses.
6. **Publish the app embed:** `npx @shopify/cli@5 app deploy --path packages/shop/shopify-app`.
7. **Try it:** install the app in a development store and go through the test steps in [`LISTING.md`](./LISTING.md).
8. **App Store:** submit the app with the texts from [`LISTING.md`](./LISTING.md).

After that, releases publish the app embed by themselves once the secret `SHOPIFY_SERVICE_ACCOUNT_TOKEN` and the variable `PUBLISH_SHOPIFY_APP=true` are set in GitHub, see [distribution](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/distribution.md#shopify-app-store). Coolify redeploys the server on every push that changes this folder.

## Development

```bash
npx @shopify/cli@5 app dev --path packages/shop/shopify-app   # with a development store
node --test "test/shopify-app/*.test.mjs"                     # from the root of the repository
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

| Teil                                              | Läuft bei     | Aufgabe                                                                                                  |
| ------------------------------------------------- | ------------- | -------------------------------------------------------------------------------------------------------- |
| [`extensions/accessibility-panel`](./extensions/) | Shopify       | Die App-Einbettung: Einstellungen im Theme-Editor (in jeder Sprache des Widgets), lädt das Panel im Shop |
| [`server`](./server/)                             | unser Coolify | Die Seite der App im Shopify-Adminbereich, der Datenschutzhinweis, die Pflicht-Webhooks                  |
| [`shopify.app.toml`](./shopify.app.toml)          | —             | Konfiguration der App: Adressen, Webhooks, Berechtigungen (keine)                                        |

Der Server hat keine Abhängigkeiten und keine Datenbank. Fällt er aus, läuft das Panel in den Shops weiter.

Die App-Einbettung und ihre englischen und deutschen Texte werden aus [`config/widget-config.mjs`](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/config/widget-config.mjs) mit `pnpm generate-config` erzeugt; nicht von Hand ändern. Die übrigen Sprachen liegen als eigene Dateien in `extensions/accessibility-panel/locales`, die der App-Seiten in `server/locales`; die Tests schlagen fehl, wenn irgendwo ein Text fehlt. Der Anbieterhinweis im Panel ist aus, weil Shopify Apps im Shop nur ein Zeichen von 24 × 24 px erlaubt.

### Einmalige Einrichtung

1. **Partner-Konto:** unter <https://partners.shopify.com> anmelden. Der App Store verlangt eine einmalige Registrierungsgebühr.
2. **App anlegen:** im Dev Dashboard die App `BAUER GROUP Accessibility` anlegen. Die Client-ID aus den Einstellungen der App in `shopify.app.toml` bei `client_id` eintragen und committen (sie ist öffentlich). `shopify app config link` nicht ausführen: Der Befehl überschreibt die Datei mit den Einstellungen der leeren App.
3. **DNS:** `accessibility-shopify.widget.professional-hosting.com` auf den Coolify-Server zeigen lassen.
4. **Coolify:** neue Ressource aus diesem Repository über die GitHub-App von Coolify (als „Public Repository“ stellt Coolify bei einem Push nicht neu bereit), Build Pack **Docker Compose**, Base Directory `/packages/shop/shopify-app`, Compose-Datei `/docker-compose.coolify.yml`, Domain für Port 3000 wie oben. `SHOPIFY_API_KEY` (Client-ID) und `SHOPIFY_API_SECRET` aus den Einstellungen der App eintragen. Watch Path: `packages/shop/shopify-app/**`. Kontrolle: <https://accessibility-shopify.widget.professional-hosting.com/health> antwortet mit `ok`.
5. **IP-Allowlist:** Die App ruft die Admin-API nie auf. Im Dev Dashboard daher alle Adressen sperren.
6. **App-Einbettung veröffentlichen:** `npx @shopify/cli@5 app deploy --path packages/shop/shopify-app`.
7. **Ausprobieren:** die App in einem Entwicklungsshop installieren und die Testschritte in [`LISTING.md`](./LISTING.md) durchgehen.
8. **App Store:** die App mit den Texten aus [`LISTING.md`](./LISTING.md) einreichen.

Danach veröffentlichen Releases die App-Einbettung von selbst, sobald in GitHub das Secret `SHOPIFY_SERVICE_ACCOUNT_TOKEN` und die Variable `PUBLISH_SHOPIFY_APP=true` gesetzt sind, siehe [Distribution](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/distribution.md#shopify-app-store). Coolify stellt den Server bei jedem Push neu bereit, der diesen Ordner ändert.

### Entwicklung

```bash
npx @shopify/cli@5 app dev --path packages/shop/shopify-app   # mit einem Entwicklungsshop
node --test "test/shopify-app/*.test.mjs"                     # im Hauptordner des Repositorys
```

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

# Accessibility Widget — App Server

<a id="english"></a>

> One small server for everything that needs an address of ours: the [Shopify app](../../packages/shop/shopify-app/), the [Shopware app](../../packages/shop/shopware-app/) and the reports of the plugins about their installation.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

| Address          | Purpose                                                                       |
| ---------------- | ----------------------------------------------------------------------------- |
| `/health`        | Health check, answers `ok`                                                    |
| `/shopify`       | Page of the app in the Shopify admin, `/shopify/privacy`, `/shopify/webhooks` |
| `/shopware`      | Registration of the Shopware app: `/register`, `/confirm`, `/webhooks`        |
| `/installations` | Reports of the plugins whose administrator agreed                             |

The server has no dependencies and no database; what has to be kept goes to HubSpot. That keeps it safe and lets any number of copies run side by side. If it is down, the panel keeps working in the shops, because it comes from the CDN. Only the Shopware app cannot be installed or updated meanwhile: Shopware insists on the registration.

Each part runs only if its values are set, so you can start with HubSpot and add the stores later.

## Who uses the extensions (HubSpot)

We want to inform people when a version has a bug or a security problem, or when there is an important update. Every installation we may know of becomes a **company** in HubSpot, with the address of the site, the system, both versions, the last report and, from the plugins, the e-mail address for the notices. The server creates these fields itself (they start with “Accessibility:”). To find everyone with a faulty version, filter the companies by “Accessibility: version of the extension”.

| Source                                                     | Who is recorded                                                                               |
| ---------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| Plugins for WordPress, TYPO3, Drupal, Shopware and Magento | only sites whose administrator agreed; the record goes when they stop it or delete the plugin |
| Shopware app                                               | every shop that installs it from the store: address and versions, no e-mail address           |
| Shopify app                                                | nobody here: Shopify itself lists the stores with their e-mail address in the Dev Dashboard   |

**The e-mail address of a company is only for notices about this extension (bugs, security problems, important updates), never for advertising.** Who also agreed to product updates and offers for SaaS, software and IT services comes in through a form, confirms by e-mail and is then a contact with a subscription. That contact stays when the notices end; the offers end through the link in the e-mails.

**When a record goes,** the server deletes the company. If it is linked to a contact or a deal, or was merged, it may be a customer: the company then stays with its name and domain, and only the reported data is emptied. HubSpot can link the contact from the form for offers by itself.

### Setting it up

1. **Key:** in HubSpot under **Development → Keys → Service keys**, create a key with the scopes `crm.objects.companies.read`, `crm.objects.companies.write`, `crm.schemas.companies.read`, `crm.schemas.companies.write` and `forms`. Enter it as `HUBSPOT_ACCESS_TOKEN`. HubSpot recommends a new one every six months.
2. **Offers:** create a subscription type such as “Product updates and offers” and a form with only the field “E-mail”, and switch on **double opt-in** in the settings of HubSpot. Enter the ID of the account, of the form and of the subscription type. Without these three values, the wish for offers is not kept, only a line in the log.
3. **Test:** agree on a test site and check that the company appears. Tick the offers as well and check that the e-mail for the confirmation arrives.

If the log says `fields in HubSpot not created`, a scope is missing.

## Hosting

Copy [`.env.example`](./.env.example) to `.env`, or enter the values in Coolify, and choose one file:

| File                             | For                              | Way in                                      | `APP_REPLICAS` |
| -------------------------------- | -------------------------------- | ------------------------------------------- | -------------- |
| `docker-compose.coolify.yml`     | Coolify                          | Proxy of Coolify, domain on port 3000       | —              |
| `docker-compose.traefik.yml`     | Docker with your own Traefik     | Traefik on ports 80 and 443, `APP_HOSTNAME` | any            |
| `docker-compose.cloudflare.yml`  | Coolify or Docker, no open ports | Cloudflare Tunnel, `TUNNEL_TOKEN`           | any, Coolify 1 |
| `docker-compose.development.yml` | Your own computer                | <http://localhost:3000>                     | —              |

```bash
docker compose -f docker-compose.traefik.yml up -d --build
```

**Coolify:** new resource from this repository through the GitHub App of Coolify (added as “Public Repository”, Coolify does not deploy on push), build pack **Docker Compose**, base directory `/services/app-server`, one of the first or third file above, watch path `services/app-server/**`.

**Cloudflare Tunnel:** in the Cloudflare dashboard, create a tunnel and give it the public hostname with the service `http://app-server:3000`. Put neither Cloudflare Access nor a bot challenge in front of it: the servers of the shop platforms cannot answer one, and their webhooks would be lost.

## Adding an integration

1. Create a folder next to [`server/shopify`](./server/shopify/) that returns its routes, such as `POST /webhooks`.
2. Mount it in [`server/index.mjs`](./server/index.mjs) under a path of its own, such as `/shopware`, only if its credentials are set.
3. Add its secrets to `.env.example` and to all four compose files, and tests to `test/app-server`.

Keep the addresses of a published app: the platforms have stored them.

## Development

```bash
docker compose -f docker-compose.development.yml up --build   # in this folder
node --test "test/app-server/*.test.mjs"                      # from the root of the repository
```

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Ein kleiner Server für alles, was eine Adresse von uns braucht: die [Shopify-App](../../packages/shop/shopify-app/), die [Shopware-App](../../packages/shop/shopware-app/) und die Meldungen der Plugins über ihre Installation.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

| Adresse          | Aufgabe                                                                        |
| ---------------- | ------------------------------------------------------------------------------ |
| `/health`        | Funktionsprüfung, antwortet mit `ok`                                           |
| `/shopify`       | Seite der App im Shopify-Adminbereich, `/shopify/privacy`, `/shopify/webhooks` |
| `/shopware`      | Registrierung der Shopware-App: `/register`, `/confirm`, `/webhooks`           |
| `/installations` | Meldungen der Plugins, deren Administrator zugestimmt hat                      |

Der Server hat keine Abhängigkeiten und keine Datenbank; was bleiben muss, geht an HubSpot. Das macht ihn sicher, und es können beliebig viele Kopien nebeneinander laufen. Fällt er aus, läuft das Panel in den Shops weiter, denn es kommt vom CDN. Nur die Shopware-App lässt sich dann nicht installieren oder aktualisieren: Shopware besteht auf der Registrierung.

Jeder Teil läuft nur, wenn seine Werte gesetzt sind. Man kann also mit HubSpot anfangen und die Stores später ergänzen.

### Wer die Erweiterungen nutzt (HubSpot)

Wir wollen informieren können, wenn eine Version einen Fehler oder ein Sicherheitsproblem hat oder ein wichtiges Update bereitsteht. Jede Installation, von der wir wissen dürfen, wird in HubSpot ein **Unternehmen**: mit Adresse der Website, System, beiden Versionen, letzter Meldung und bei den Plugins der E-Mail-Adresse für die Hinweise. Die Felder legt der Server selbst an (sie beginnen mit „Accessibility:“). Um alle mit einer fehlerhaften Version zu finden, die Unternehmen nach „Accessibility: version of the extension“ filtern.

| Quelle                                                     | Wer erfasst wird                                                                                                      |
| ---------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------- |
| Plugins für WordPress, TYPO3, Drupal, Shopware und Magento | nur Websites, deren Administrator zugestimmt hat; der Eintrag verschwindet, wenn er es beendet oder das Plugin löscht |
| Shopware-App                                               | jeder Shop, der sie aus dem Store installiert: Adresse und Versionen, keine E-Mail-Adresse                            |
| Shopify-App                                                | hier niemand: Shopify selbst zeigt die Shops mit E-Mail-Adresse im Dev Dashboard                                      |

**Die E-Mail-Adresse am Unternehmen ist nur für Hinweise zu dieser Erweiterung da (Fehler, Sicherheitsprobleme, wichtige Updates), nie für Werbung.** Wer auch Produkt-Updates und Angeboten zu SaaS, Software und IT-Services zugestimmt hat, kommt über ein Formular herein, bestätigt per E-Mail und ist dann ein Kontakt mit Abonnement. Dieser Kontakt bleibt, wenn die Hinweise enden; die Angebote enden über den Link in den E-Mails.

**Endet ein Eintrag,** löscht der Server das Unternehmen. Ist es mit einem Kontakt oder Deal verknüpft oder zusammengeführt, kann es ein Kunde sein: Dann bleibt es mit Name und Domain, und nur die gemeldeten Daten werden geleert. Den Kontakt aus dem Formular für Angebote kann HubSpot von selbst verknüpfen.

#### Einrichten

1. **Schlüssel:** in HubSpot unter **Development → Keys → Service keys** einen Schlüssel mit den Berechtigungen `crm.objects.companies.read`, `crm.objects.companies.write`, `crm.schemas.companies.read`, `crm.schemas.companies.write` und `forms` anlegen und als `HUBSPOT_ACCESS_TOKEN` eintragen. HubSpot empfiehlt alle sechs Monate einen neuen.
2. **Angebote:** einen Abonnementtyp, zum Beispiel „Produkt-Updates und Angebote“, und ein Formular nur mit dem Feld „E-Mail“ anlegen und in den Einstellungen von HubSpot das **Double-Opt-in** einschalten. Die IDs von Account, Formular und Abonnementtyp eintragen. Ohne diese drei Werte wird der Wunsch nach Angeboten nicht gespeichert, es steht nur eine Zeile im Protokoll.
3. **Testen:** auf einer Test-Website zustimmen und prüfen, ob das Unternehmen erscheint. Auch die Angebote ankreuzen und prüfen, ob die E-Mail zur Bestätigung ankommt.

Steht im Protokoll `fields in HubSpot not created`, fehlt eine Berechtigung.

### Hosting

[`.env.example`](./.env.example) nach `.env` kopieren oder die Werte in Coolify eintragen und eine Datei wählen:

| Datei                            | Für                                    | Zugang                                           | `APP_REPLICAS`      |
| -------------------------------- | -------------------------------------- | ------------------------------------------------ | ------------------- |
| `docker-compose.coolify.yml`     | Coolify                                | Proxy von Coolify, Domain auf Port 3000          | —                   |
| `docker-compose.traefik.yml`     | Docker mit eigenem Traefik             | Traefik auf den Ports 80 und 443, `APP_HOSTNAME` | beliebig            |
| `docker-compose.cloudflare.yml`  | Coolify oder Docker, kein offener Port | Cloudflare Tunnel, `TUNNEL_TOKEN`                | beliebig, Coolify 1 |
| `docker-compose.development.yml` | den eigenen Rechner                    | <http://localhost:3000>                          | —                   |

```bash
docker compose -f docker-compose.traefik.yml up -d --build
```

**Coolify:** neue Ressource aus diesem Repository über die GitHub-App von Coolify (als „Public Repository“ stellt Coolify bei einem Push nicht neu bereit), Build Pack **Docker Compose**, Base Directory `/services/app-server`, die erste oder dritte Datei von oben, Watch Path `services/app-server/**`.

**Cloudflare Tunnel:** im Cloudflare-Dashboard einen Tunnel anlegen und ihm den öffentlichen Hostnamen mit dem Dienst `http://app-server:3000` geben. Weder Cloudflare Access noch eine Bot-Abfrage davorschalten: Die Server der Shop-Plattformen können sie nicht beantworten, ihre Webhooks gingen verloren.

### Eine Integration ergänzen

1. Neben [`server/shopify`](./server/shopify/) einen Ordner anlegen, der seine Routen zurückgibt, zum Beispiel `POST /webhooks`.
2. In [`server/index.mjs`](./server/index.mjs) unter einem eigenen Pfad einhängen, zum Beispiel `/shopware`, und nur, wenn die Zugangsdaten gesetzt sind.
3. Die Zugangsdaten in `.env.example` und allen vier Compose-Dateien ergänzen, Tests in `test/app-server`.

Die Adressen einer veröffentlichten App bleiben, wie sie sind: Die Plattformen haben sie gespeichert.

### Entwicklung

```bash
docker compose -f docker-compose.development.yml up --build   # in diesem Ordner
node --test "test/app-server/*.test.mjs"                      # im Hauptordner des Repositorys
```

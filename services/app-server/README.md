# Accessibility Widget — App Server

<a id="english"></a>

> One small server for all shop platforms whose apps need an address of ours. At present: the [Shopify app](../../packages/shop/shopify-app/).

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

| Address    | Purpose                                                                       |
| ---------- | ----------------------------------------------------------------------------- |
| `/health`  | Health check, answers `ok`                                                    |
| `/shopify` | Page of the app in the Shopify admin, `/shopify/privacy`, `/shopify/webhooks` |

The server has no dependencies, no database and no memory of its own. That keeps it safe and lets any number of copies run side by side. If it is down, the panel keeps working in the shops, because it comes from the CDN.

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
2. Mount it in [`server/index.mjs`](./server/index.mjs) under a path of its own, such as `/shopware`.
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

> Ein kleiner Server für alle Shop-Plattformen, deren Apps eine Adresse von uns brauchen. Zurzeit: die [Shopify-App](../../packages/shop/shopify-app/).

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

| Adresse    | Aufgabe                                                                        |
| ---------- | ------------------------------------------------------------------------------ |
| `/health`  | Funktionsprüfung, antwortet mit `ok`                                           |
| `/shopify` | Seite der App im Shopify-Adminbereich, `/shopify/privacy`, `/shopify/webhooks` |

Der Server hat keine Abhängigkeiten, keine Datenbank und speichert nichts. Das macht ihn sicher, und es können beliebig viele Kopien nebeneinander laufen. Fällt er aus, läuft das Panel in den Shops weiter, denn es kommt vom CDN.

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
2. In [`server/index.mjs`](./server/index.mjs) unter einem eigenen Pfad einhängen, zum Beispiel `/shopware`.
3. Die Zugangsdaten in `.env.example` und allen vier Compose-Dateien ergänzen, Tests in `test/app-server`.

Die Adressen einer veröffentlichten App bleiben, wie sie sind: Die Plattformen haben sie gespeichert.

### Entwicklung

```bash
docker compose -f docker-compose.development.yml up --build   # in diesem Ordner
node --test "test/app-server/*.test.mjs"                      # im Hauptordner des Repositorys
```

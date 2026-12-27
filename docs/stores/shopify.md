# Shopify App Store

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch) · [All stores](./README.md)

This is the only store that needs a server of ours. The app has two parts:

| Part                                                                | Runs at    | Updated by                                     |
| ------------------------------------------------------------------- | ---------- | ---------------------------------------------- |
| [App embed](../../packages/shop/shopify-app/), what the shop loads  | Shopify    | each release, see below                        |
| [App server](../../services/app-server/), page in the Shopify admin | our server | Coolify, on every push that changes its folder |

## First listing

The [README of the app](../../packages/shop/shopify-app/README.md#setting-it-up-once) lists all steps in order, from the account to the submission. [`LISTING.md`](../../packages/shop/shopify-app/LISTING.md) holds the texts, the pictures and the script for the video.

In short: partner account (19 USD once, with an identity check), create the app, set up the server, publish the app embed, try it in a development store, make the missing pictures and the video, submit.

- Only one new app can be in review at a time.
- Answer the reviewers soon; unanswered questions stop the review.

## Switching on the automatic updates

1. In the Dev Dashboard, open the app, then **Settings → App CLI automation token → Manage**. Create a service account with the permission **App development** for this app.
2. Save its token as the secret `SHOPIFY_SERVICE_ACCOUNT_TOKEN` and set the variable `PUBLISH_SHOPIFY_APP` to `true`.

Updates need no new review, and shops get them without doing anything.

## Maintenance

- **At least every 180 days:** new token, or the releases cannot publish the app embed.
- **API version:** raise `api_version` in `shopify.app.toml` once a year. The present one, `2026-10`, works until October 2027.
- **New app version by hand:** `npx @shopify/cli@5 app deploy --path packages/shop/shopify-app`
- **Which shops use the app:** in the Partner Dashboard, also with the date and the reason of an uninstallation.
- **Data:** we may not store data of shoppers. The addresses of merchants come from Shopify and may be used for advertising only with their consent.

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch** · [Alle Stores](./README.md#-deutsch)

Dies ist der einzige Store, der einen Server von uns braucht. Die App besteht aus zwei Teilen:

| Teil                                                                    | Läuft bei    | Aktualisiert durch                             |
| ----------------------------------------------------------------------- | ------------ | ---------------------------------------------- |
| [App-Einbettung](../../packages/shop/shopify-app/), die der Shop lädt   | Shopify      | jedes Release, siehe unten                     |
| [App-Server](../../services/app-server/), Seite im Shopify-Adminbereich | unser Server | Coolify, bei jedem Push, der den Ordner ändert |

### Zum ersten Mal einstellen

Das [README der App](../../packages/shop/shopify-app/README.md#einmalige-einrichtung) nennt alle Schritte der Reihe nach, vom Konto bis zur Einreichung. [`LISTING.md`](../../packages/shop/shopify-app/LISTING.md) enthält die Texte, die Bilder und den Ablauf für das Video.

Kurz: Partner-Konto (einmalig 19 USD, mit Identitätsprüfung), App anlegen, Server einrichten, App-Einbettung veröffentlichen, in einem Entwicklungsshop ausprobieren, die fehlenden Bilder und das Video aufnehmen, einreichen.

- Es kann immer nur eine neue App in Prüfung sein.
- Den Prüfern bald antworten; unbeantwortete Fragen halten die Prüfung an.

### Automatische Updates einschalten

1. Im Dev Dashboard die App öffnen, dann **Settings → App CLI automation token → Manage**. Ein Dienstkonto mit der Berechtigung **App development** für diese App anlegen.
2. Dessen Token als Secret `SHOPIFY_SERVICE_ACCOUNT_TOKEN` speichern und die Variable `PUBLISH_SHOPIFY_APP` auf `true` setzen.

Updates brauchen keine neue Prüfung, und die Shops bekommen sie, ohne etwas zu tun.

### Pflege

- **Spätestens alle 180 Tage:** neues Token, sonst können die Releases die App-Einbettung nicht veröffentlichen.
- **API-Version:** `api_version` in `shopify.app.toml` einmal im Jahr anheben. Die jetzige, `2026-10`, funktioniert bis Oktober 2027.
- **Neue App-Version von Hand:** `npx @shopify/cli@5 app deploy --path packages/shop/shopify-app`
- **Welche Shops die App nutzen:** steht im Partner Dashboard, auch mit Datum und Grund einer Deinstallation.
- **Daten:** Daten der Shop-Kunden dürfen wir nicht speichern. Die Adressen der Händler kommen von Shopify und dürfen nur mit deren Einwilligung für Werbung genutzt werden.

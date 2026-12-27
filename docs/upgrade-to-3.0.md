# Upgrading to 3.0

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

Version 3.0 of all integrations loads widget 2.x from the CDN path `/v2/`. Versions up to 2.x stay on widget 1.x (`/v1/`) and get no new widget features.

## What visitors notice

- **Keyboard shortcut** (CMS and shop plugins): the default is now `alt+shift+k`, as in the npm packages. The old one, `ctrl+alt+a`, is a VoiceOver command on macOS.
- **Language:** if the widget supports neither the page language nor the browser language, it shows English instead of German. The new option `fallbackLocale` changes that, for example to `de`.

## Options

| Option                    | Change                                                                                                                                                         |
| ------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `cssPath`, `cssIntegrity` | Removed. The core contains the styles.                                                                                                                         |
| `respectReducedMotion`    | Removed. The widget always respects the visitor's setting.                                                                                                     |
| `fallbackLocale`          | New, default `en`.                                                                                                                                             |
| `textSizeMode`            | New, default `zoom`. `rem` helps when tooltips or menus appear in the wrong place with enlarged text.                                                          |
| `coreIntegrity`           | The hash of a 1.x core blocks the 2.x core. The plugins ignore a stored value while the asset base URL and the core URL are empty; remove it in your own code. |

The plugin settings now also offer four features (text spacing, align text left, saturation, hide images) and ten languages that the widget already had.

CSS of your own that styled the inside of the widget has no effect any more: the widget now lives in a shadow root.

## Content Security Policy

If your own policy names the CDN with a path such as `/accessibility-widget/v1/`, allow the whole host `https://widgets.professional-hosting.com` in `script-src` and `connect-src` instead. The core comes from a folder with the exact version number. More: [CSP in the widget docs](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/csp.md).

## Self-hosting

Replace all files. Version 3.0 does not work with the files of widget 1.x.

1. Take the loader, the core and the whole `i18n/` folder from **one** 2.x release and put them in one folder. There is no stylesheet any more.
2. If the integration has a `coreIntegrity`, update it from `integrity.json` of the same release, or remove it.
3. If the asset base URL or the core URL points to widget 1.x on the CDN (`/v1` or a version such as `/1.7.0`), empty the field.

More: [self-hosting in the widget docs](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md).

## JavaScript packages (npm)

Install version `^3`.

- The prop, input or option `cssHref` is gone. Remove it.
- `coreSrc` has no default any more. Set it only if a self-hosted core is not next to the loader file.
- **The widget leaves the page with its component** (React, Next.js, Vue, Angular, Svelte). Put the component in the root layout if the widget should stay across routes.
- The packages no longer declare `window.AccessibilityWidget` globally. Use `getAccessibilityWidget()` instead; it returns the typed runtime API, now including `on()`, `setLocale()`, `applyProfile()` and more.
- Types: `resetAccessibilityWidget()` returns a promise, `getAccessibilityWidgetState()` returns `WidgetState | null | undefined`, and `statementUrl` and `disclaimer` no longer accept `null`.
- **Runtime API:** `resetAccessibilityWidget()` no longer reloads the page; refresh your own UI on the `reset` or `stateChange` event. Some profile IDs and events changed, too: [migration guide of the widget](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/migration.md).
- **Nuxt:** delete the old copies `accessibility-widget.client.ts` and `widget-config.generated.ts` in your `plugins/` folder, then copy both plugin files again as the [README](../packages/js/nuxt/README.md) shows. If the old copies stay, Nuxt keeps loading widget 1.x.

## CMS and shop plugins

The update replaces a stored shortcut `ctrl+alt+a` with `alt+shift+k`, once. Other shortcuts and an empty field stay as they are.

**JavaScript optimizers:** if a plugin or a CDN combines, inlines, renames or delays scripts, now exclude `accessibility-widget-loader` and the inline script with `AccessibilityWidgetConfig`. Version 2.x of the integrations worked without that; from 3.0 on, the loader finds the core through its own address, and without it the panel does not open.

With Composer, first get the new version, for example `composer require bauer-group/accessibility-widget-magento:^3.0`.

| System    | After installing the new version                                                                                                                                                                                                                                            |
| --------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| WordPress | Since 3.2 the plugin has a new name and folder: install and activate it, then delete the old one. Settings are kept. Mind the optimizer exclusion above.                                                                                                                    |
| Drupal    | The module has a new name since then: enable the new one, then uninstall the old one. Settings are kept. See the [guide for 4.0](./upgrade-to-4.0.md).                                                                                                                      |
| TYPO3     | `typo3 extension:setup`, then `typo3 upgrade:run accessibilityWidgetDefaultShortcut` (or the upgrade wizard in the backend).                                                                                                                                                |
| Shopware  | Since 3.3 the plugin is called `BAUERGROUPAccessibilityWidget`: install and activate it, then uninstall the old one. Settings are kept. With Composer the package is `bauer-group/accessibility-widget-shopware6`; remove `bauer-group/accessibility-widget-shopware` last. |
| Magento   | `bin/magento setup:upgrade`, `cache:flush`; in production mode also `setup:di:compile` and `setup:static-content:deploy` before the flush                                                                                                                                   |
| Shopify   | Replace the block, section and snippet and check the shortcut in the block by hand. Since 3.2 no labels have to be merged.                                                                                                                                                  |

---

<a id="-deutsch"></a>

# 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

Version 3.0 aller Integrationen lädt Widget 2.x über den CDN-Pfad `/v2/`. Versionen bis 2.x bleiben bei Widget 1.x (`/v1/`) und erhalten keine neuen Widget-Funktionen.

## Was Besucher bemerken

- **Tastenkürzel** (CMS- und Shop-Plugins): Standard ist jetzt `alt+shift+k`, wie in den npm-Paketen. Das alte, `ctrl+alt+a`, ist unter macOS ein VoiceOver-Befehl.
- **Sprache:** Unterstützt das Widget weder die Seiten- noch die Browsersprache, erscheint es auf Englisch statt auf Deutsch. Das ändert die neue Option `fallbackLocale`, zum Beispiel auf `de`.

## Optionen

| Option                    | Änderung                                                                                                                                                                     |
| ------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `cssPath`, `cssIntegrity` | Entfernt. Der Core enthält die Styles.                                                                                                                                       |
| `respectReducedMotion`    | Entfernt. Das Widget beachtet die Einstellung des Besuchers immer.                                                                                                           |
| `fallbackLocale`          | Neu, Standard `en`.                                                                                                                                                          |
| `textSizeMode`            | Neu, Standard `zoom`. `rem` hilft, wenn Tooltips oder Menüs bei vergrößerter Schrift falsch platziert sind.                                                                  |
| `coreIntegrity`           | Der Hash eines 1.x-Core blockiert den 2.x-Core. Die Plugins ignorieren einen gespeicherten Wert, solange Asset-Basis-URL und Core-URL leer sind; aus eigenem Code entfernen. |

Die Plugin-Einstellungen bieten jetzt auch vier Funktionen (Textabstände, Text linksbündig, Sättigung, Bilder ausblenden) und zehn Sprachen, die das Widget schon hatte.

Eigenes CSS für das Innere des Widgets wirkt nicht mehr: Das Widget liegt jetzt in einem Shadow Root.

## Content Security Policy

Nennt Ihre eigene Richtlinie das CDN mit einem Pfad wie `/accessibility-widget/v1/`, dann stattdessen den ganzen Host `https://widgets.professional-hosting.com` in `script-src` und `connect-src` erlauben. Der Core kommt aus einem Ordner mit der genauen Versionsnummer. Mehr: [CSP in der Widget-Doku](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/csp.md).

## Self-Hosting

Alle Dateien ersetzen. Version 3.0 funktioniert nicht mit den Dateien von Widget 1.x.

1. Loader, Core und den ganzen Ordner `i18n/` aus **einem** 2.x-Release in einen Ordner legen. Ein Stylesheet gibt es nicht mehr.
2. Ist in der Integration `coreIntegrity` gesetzt, den Wert aus `integrity.json` desselben Release übernehmen oder entfernen.
3. Zeigt die Asset-Basis-URL oder die Core-URL auf Widget 1.x im CDN (`/v1` oder eine Version wie `/1.7.0`), das Feld leeren.

Mehr: [Self-Hosting in der Widget-Doku](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/usage.md).

## JavaScript-Pakete (npm)

Version `^3` installieren.

- Die Prop, der Input bzw. die Option `cssHref` ist entfallen. Bitte entfernen.
- `coreSrc` hat keinen Standardwert mehr. Nur setzen, wenn ein selbst gehosteter Core nicht neben der Loader-Datei liegt.
- **Das Widget verlässt die Seite mit seiner Komponente** (React, Next.js, Vue, Angular, Svelte). Soll es über Routen hinweg bleiben, gehört die Komponente ins Root-Layout.
- Die Pakete deklarieren `window.AccessibilityWidget` nicht mehr global. Stattdessen `getAccessibilityWidget()` nutzen; es liefert die typisierte Laufzeit-API, jetzt auch mit `on()`, `setLocale()`, `applyProfile()` und mehr.
- Typen: `resetAccessibilityWidget()` liefert ein Promise, `getAccessibilityWidgetState()` liefert `WidgetState | null | undefined`, und `statementUrl` und `disclaimer` akzeptieren kein `null` mehr.
- **Laufzeit-API:** `resetAccessibilityWidget()` lädt die Seite nicht mehr neu; eigene Oberflächen beim Ereignis `reset` oder `stateChange` aktualisieren. Auch einige Profil-IDs und Ereignisse haben sich geändert: [Migrationsanleitung des Widgets](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/migration.md).
- **Nuxt:** Die alten Kopien `accessibility-widget.client.ts` und `widget-config.generated.ts` im Ordner `plugins/` löschen, dann beide Plugin-Dateien wie im [README](../packages/js/nuxt/README.md#-deutsch) beschrieben neu kopieren. Bleiben die alten Kopien liegen, lädt Nuxt weiter Widget 1.x.

## CMS- und Shop-Plugins

Das Update ersetzt ein gespeichertes Tastenkürzel `ctrl+alt+a` einmalig durch `alt+shift+k`. Andere Tastenkürzel und ein leeres Feld bleiben unverändert.

**JavaScript-Optimierung:** Fasst ein Plugin oder ein CDN Skripte zusammen, bettet sie ein, benennt sie um oder verzögert sie, dann jetzt `accessibility-widget-loader` und das Inline-Skript mit `AccessibilityWidgetConfig` ausnehmen. Version 2.x der Integrationen kam ohne aus; ab 3.0 findet der Loader den Core über seine eigene Adresse, und ohne sie öffnet sich das Panel nicht.

Mit Composer zuerst die neue Version holen, zum Beispiel `composer require bauer-group/accessibility-widget-magento:^3.0`.

| System    | Nach der Installation der neuen Version                                                                                                                                                                                                                                                    |
| --------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| WordPress | Seit 3.2 hat das Plugin einen neuen Namen und Ordner: installieren und aktivieren, dann das alte löschen. Die Einstellungen bleiben. An die Ausnahme für die JavaScript-Optimierung oben denken.                                                                                           |
| Drupal    | Das Modul heißt inzwischen anders: das neue aktivieren, dann das alte deinstallieren. Die Einstellungen bleiben. Siehe [Anleitung für 4.0](./upgrade-to-4.0.md).                                                                                                                           |
| TYPO3     | `typo3 extension:setup`, dann `typo3 upgrade:run accessibilityWidgetDefaultShortcut` (oder der Upgrade-Assistent im Backend).                                                                                                                                                              |
| Shopware  | Seit 3.3 heißt das Plugin `BAUERGROUPAccessibilityWidget`: installieren und aktivieren, dann das alte deinstallieren. Die Einstellungen bleiben. Mit Composer heißt das Paket `bauer-group/accessibility-widget-shopware6`; `bauer-group/accessibility-widget-shopware` zuletzt entfernen. |
| Magento   | `bin/magento setup:upgrade`, `cache:flush`; im Produktionsmodus vor dem Flush auch `setup:di:compile` und `setup:static-content:deploy`                                                                                                                                                    |
| Shopify   | Block, Sektion und Snippet ersetzen und das Tastenkürzel im Block selbst prüfen. Seit 3.2 müssen keine Beschriftungen mehr übernommen werden.                                                                                                                                              |

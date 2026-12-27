# Accessibility Widget — Shopware App

<a id="english"></a>

> Adds the BAUER GROUP accessibility panel to shops in the Shopware Cloud, which cannot run plugins with PHP.

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

| Your shop                   | Use                                                                                                                                                                    |
| --------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Shopware Cloud (SaaS)       | this app                                                                                                                                                               |
| Shopware on your own server | the [plugin](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/packages/shop/shopware/BAUERGROUPAccessibilityWidget), from Shopware 6.6 on |

The app consists of settings and a template that Shopware itself runs. It needs no server, asks for no permissions and gets no data of the shop. It works from Shopware 6.7.12 on, also on your own server. While the plugin is active in the same shop, the app stays silent.

## Installation

Download `shopware-cloud-accessibility-widget-<version>.zip` from the [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest), open **Extensions → My extensions**, choose **Upload extension** and switch the app on.

## Configuration

**Extensions → My extensions → BAUER GROUP Accessibility Widget (App) → Configure.** The settings are the same as in the plugin; at the top you can select a single sales channel. Changes show up in the shop after a few minutes. All options: [configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md).

## Development

`config.xml` and the template are generated from `config/widget-config.mjs` with `pnpm generate-config`. The test renders the template with Twig:

```bash
composer install --working-dir=test/php
php test/php/run.php shopware-app
```

## License

MIT · © 2026 BAUER GROUP — the widget loaded at runtime is separately licensed (AGPL-3.0-only or commercial).

---

<a id="-deutsch"></a>

## 🇩🇪 Deutsch

> Ergänzt Shops in der Shopware Cloud, in der keine Plugins mit PHP laufen, um das Barrierefreiheits-Panel der BAUER GROUP.

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

| Ihr Shop                    | Das Richtige                                                                                                                                                      |
| --------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Shopware Cloud (SaaS)       | diese App                                                                                                                                                         |
| Shopware auf eigenem Server | das [Plugin](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/tree/main/packages/shop/shopware/BAUERGROUPAccessibilityWidget), ab Shopware 6.6 |

Die App besteht aus Einstellungen und einer Vorlage, die Shopware selbst ausführt. Sie braucht keinen Server, verlangt keine Berechtigungen und bekommt keine Daten des Shops. Sie läuft ab Shopware 6.7.12, auch auf eigenen Servern. Solange im selben Shop das Plugin aktiv ist, bleibt die App still.

### Installation

`shopware-cloud-accessibility-widget-<version>.zip` von den [GitHub Releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest) herunterladen, **Erweiterungen → Meine Erweiterungen** öffnen, **Erweiterung hochladen** wählen und die App einschalten.

### Konfiguration

**Erweiterungen → Meine Erweiterungen → BAUER GROUP Barrierefreiheits-Widget (App) → Konfigurieren.** Die Einstellungen sind dieselben wie im Plugin; oben lässt sich ein einzelner Verkaufskanal wählen. Änderungen erscheinen nach wenigen Minuten im Shop. Alle Optionen: [Konfigurations-Referenz](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md).

### Entwicklung

`config.xml` und die Vorlage werden mit `pnpm generate-config` aus `config/widget-config.mjs` erzeugt. Der Test führt die Vorlage mit Twig aus:

```bash
composer install --working-dir=test/php
php test/php/run.php shopware-app
```

### Lizenz

MIT · © 2026 BAUER GROUP — das zur Laufzeit geladene Widget ist separat lizenziert (AGPL-3.0-only oder kommerziell).

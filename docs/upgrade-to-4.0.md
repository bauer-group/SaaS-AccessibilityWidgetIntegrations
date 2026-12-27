# Upgrading to 4.0

<a id="english"></a>

**🇬🇧 English** · [🇩🇪 Deutsch](#-deutsch)

Version 4.0 gives the plugins for WordPress, TYPO3, Drupal and Magento one common name, `bauergroup`. This prevents clashes with extensions of other vendors and has to happen before the stores list them. **Your settings are taken over.** Visitors notice nothing.

Nothing changes for Shopware, Shopify and the npm packages.

| System    | New name                          | Old name                                                             | What to do                                                                                                                                                                                           |
| --------- | --------------------------------- | -------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| WordPress | `bauergroup-accessibility-widget` | `bauer-group-accessibility-widget`, up to 3.1 `accessibility-widget` | Install and activate the new plugin, then delete the old one. [Details](../packages/cms/wordpress/bauergroup-accessibility-widget/README.md)                                                         |
| TYPO3     | `bauergroup_accessibility`        | `accessibility_widget`                                               | Composer: require `^4.0`, then run `typo3 extension:setup`. Otherwise activate the new extension, then remove the old one. [Details](../packages/cms/typo3/bauergroup_accessibility/README.md)       |
| Drupal    | `bauergroup_accessibility_widget` | `bg_accessibility_widget`, up to 3.2 `accessibility_widget`          | Enable the new module, then uninstall the old one. [Details](../packages/cms/drupal/bauergroup_accessibility_widget/README.md)                                                                       |
| Magento   | `BAUERGROUP_AccessibilityWidget`  | `BauerGroup_AccessibilityWidget`                                     | Composer: require `^4.0`, then run `bin/magento setup:upgrade`. With a copy in `app/code`, delete the old folder first. [Details](../packages/shop/magento/BAUERGROUP_AccessibilityWidget/README.md) |

The Composer packages keep their names. Because of the new major version, a constraint such as `^3.0` does not install 4.0 by itself.

**Your own code:** if a theme or module refers to the plugin by name, for example a PHP class, a template override or a dependency, change it to the new name.

Coming from 2.x or older? Read [Upgrading to 3.0](./upgrade-to-3.0.md) as well. Its options and the notes on the content security policy still apply; the names of the plugins are those above.

---

<a id="-deutsch"></a>

# 🇩🇪 Deutsch

[🇬🇧 English](#english) · **🇩🇪 Deutsch**

Version 4.0 gibt den Plugins für WordPress, TYPO3, Drupal und Magento einen gemeinsamen Namen, `bauergroup`. So gibt es keine Verwechslung mit Erweiterungen anderer Anbieter. Das muss geschehen, bevor die Stores sie aufnehmen. **Ihre Einstellungen werden übernommen.** Besucher bemerken nichts.

Für Shopware, Shopify und die npm-Pakete ändert sich nichts.

| System    | Neuer Name                        | Alter Name                                                         | Was zu tun ist                                                                                                                                                                                                      |
| --------- | --------------------------------- | ------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| WordPress | `bauergroup-accessibility-widget` | `bauer-group-accessibility-widget`, bis 3.1 `accessibility-widget` | Das neue Plugin installieren und aktivieren, dann das alte löschen. [Details](../packages/cms/wordpress/bauergroup-accessibility-widget/README.md)                                                                  |
| TYPO3     | `bauergroup_accessibility`        | `accessibility_widget`                                             | Composer: `^4.0` anfordern, dann `typo3 extension:setup` ausführen. Sonst die neue Extension aktivieren, dann die alte entfernen. [Details](../packages/cms/typo3/bauergroup_accessibility/README.md)               |
| Drupal    | `bauergroup_accessibility_widget` | `bg_accessibility_widget`, bis 3.2 `accessibility_widget`          | Das neue Modul aktivieren, dann das alte deinstallieren. [Details](../packages/cms/drupal/bauergroup_accessibility_widget/README.md)                                                                                |
| Magento   | `BAUERGROUP_AccessibilityWidget`  | `BauerGroup_AccessibilityWidget`                                   | Composer: `^4.0` anfordern, dann `bin/magento setup:upgrade` ausführen. Bei einer Kopie in `app/code` zuerst den alten Ordner löschen. [Details](../packages/shop/magento/BAUERGROUP_AccessibilityWidget/README.md) |

Die Composer-Pakete behalten ihre Namen. Wegen der neuen Hauptversion installiert eine Angabe wie `^3.0` die 4.0 nicht von selbst.

**Eigener Code:** Spricht ein Theme oder Modul das Plugin mit Namen an, etwa eine PHP-Klasse, ein überschriebenes Template oder eine Abhängigkeit, dort den neuen Namen eintragen.

Umstieg von 2.x oder älter? Dann auch [Upgrade auf 3.0](./upgrade-to-3.0.md#-deutsch) lesen. Die Optionen und die Hinweise zur Content Security Policy gelten weiter; für die Namen der Plugins gilt die Tabelle oben.

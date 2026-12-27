# BAUER GROUP Accessibility Widget

This module adds a button to every public page of your site. The button opens a
panel where visitors adjust the page to their needs: text size, contrast,
spacing, a readable font, a reading guide, read aloud and more. The widget is a
service hosted by BAUER GROUP. The module connects it to your site and gives you
a settings page in English and German.

The widget helps visitors. It does not make a site conform to WCAG, EN 301 549
or any law by itself.

For a full description of the module, visit the
[project page](https://www.drupal.org/project/bauergroup_accessibility_widget).

Submit bug reports and feature suggestions, or track changes in the
[issue queue](https://www.drupal.org/project/issues/bauergroup_accessibility_widget).

## Table of contents

- Requirements
- Installation
- Configuration
- Troubleshooting
- Upgrading
- Generated files and third-party assets
- Maintainers

## Requirements

This module requires no modules outside of Drupal core.

The browsers of your visitors load a script from
`widgets.professional-hosting.com`. That server sees their IP address. The
widget is not part of this module and has its own license (AGPL-3.0-only or
commercial). You can also host the widget files yourself.

## Installation

Install as you would normally install a contributed Drupal module. For further
information, see
[Installing Drupal Modules](https://www.drupal.org/docs/extending-drupal/installing-drupal-modules).

```shell
composer require drupal/bauergroup_accessibility_widget
drush en bauergroup_accessibility_widget
```

Without Drush, enable the module under Administration > Extend or, from Drupal
11.4, with `vendor/bin/dr en bauergroup_accessibility_widget`.

Without Composer: download `drupal-accessibility-widget-<version>.zip` from the
[GitHub releases](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases/latest)
and extract the folder `bauergroup_accessibility_widget` into
`web/modules/custom`.

## Configuration

The button appears on all public pages as soon as the module is enabled. It does
not load on administration pages.

1. Go to Administration > Configuration > User interface > BAUER GROUP
   Accessibility Widget. You need the permission "Administer site
   configuration".
1. Choose the color, position and language of the button.
1. Under "Content", link your accessibility statement and your contact page.
1. Under "Features", switch single functions on or off, or hide them.
1. Save the configuration.

The panel contains a link to its provider. To hide it, switch on
`Hide "powered by"` under "Behavior".

On a multilingual site, enable the Configuration Translation module of Drupal
core. The settings page then has a tab where you translate the button label, the
disclaimer and the links.

The
[configuration reference](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/configuration.md)
explains every option.

## Troubleshooting

If the button shows up but the panel does not open, check whether a module or a
CDN combines, inlines, renames or delays scripts. Exclude
`accessibility-widget-loader` and the inline script with
`AccessibilityWidgetConfig` from it. The loader finds the rest of the widget
through its own address.

If your site sends a Content Security Policy, see the
[CSP recipes](https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/csp.md)
of the widget.

## Upgrading

Run the database updates after every update of the module, with
`drush updatedb` or at `/update.php`.

If you used the ZIP from GitHub and now install with Composer, delete the folder
`web/modules/custom/bauergroup_accessibility_widget` first. The settings stay.

### From 3.4 or older

The module was called `bg_accessibility_widget` in 3.3 and 3.4, and
`accessibility_widget` before. Drupal therefore treats this one as a new module:

1. Install and enable the new module while the old one is still enabled. It
   takes over the settings.
1. Uninstall the old module (for example
   `drush pm:uninstall bg_accessibility_widget`) and delete its folder. As long
   as it is enabled, it keeps loading the widget and the new one stays silent.

If the site exports its configuration, export it again afterwards
(`drush config:export`). Overrides in `settings.php` need the new name
`bauergroup_accessibility_widget.settings`.

If you deploy the site from Git, use two deployments, because Drupal stops when
the folder of an enabled module is missing. The first contains both folders and
the new export. Only the second deletes the old folder.

From 2.x or older, self-hosted widget files must be replaced, too. See the
[upgrade guide](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/docs/upgrade-to-3.0.md).

## Generated files and third-party assets

The module is developed on
[GitHub](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations)
together with the integrations for other systems. A script there builds the
files marked "AUTO-GENERATED", `config/install` and `config/schema`. Changes
made on Drupal.org must also be made there.

The symbol in `logo.png` is the icon "accessibility" of
[Lucide](https://lucide.dev/icons/accessibility), © Lucide Contributors, under
the [ISC license](https://lucide.dev/license).

## Maintainers

- [BAUER GROUP](https://bauer-group.com)

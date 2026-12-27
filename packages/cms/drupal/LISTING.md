# Listing on Drupal.org

Texts and pictures for the project page
`https://www.drupal.org/project/bauergroup_accessibility_widget`. The page is filled in by hand: once at
[Add project → Module project](https://www.drupal.org/project/add), later under "Edit". Change the
texts here first, so that the page and the repository do not drift apart.

This file and the pictures lie outside the module folder, because that folder is pushed to
Drupal.org as a repository of its own.

## Fields

| Field              | Value                                                                                      |
| ------------------ | ------------------------------------------------------------------------------------------ |
| Project type       | Full project                                                                               |
| Name               | BAUER GROUP Accessibility Widget                                                           |
| Short name         | `bauergroup_accessibility_widget` (cannot be changed later)                                |
| Categories         | Accessibility, Integrations                                                                |
| Maintenance status | Actively maintained                                                                        |
| Development status | Under active development                                                                   |
| Home page          | <https://accessibility-integration.widget.professional-hosting.com>                        |
| Documentation      | <https://git.drupalcode.org/project/bauergroup_accessibility_widget/-/blob/HEAD/README.md> |
| Changelog          | <https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/releases>             |

The logo is not uploaded. Drupal.org reads `logo.png` from the default branch.

## Summary

Field "Edit summary" above the description, at most 200 characters. Project Browser shows it.

```text
Adds a button to every public page. It opens a panel for text size, contrast, spacing, reading aids and read aloud. Loads the widget from BAUER GROUP servers; you configure it in Drupal.
```

## Description

HTML, to be pasted in the source view of the editor.

```html
<p>
  Visitors have different needs: larger text, stronger contrast, a calmer page. This module adds a
  button to your site. It opens a panel where visitors adjust the page to their needs. The widget is
  a service hosted by BAUER GROUP. The module connects it to your site and gives you a settings
  page.
</p>
<p>
  The widget helps visitors. It does not make a site conform to WCAG, EN 301 549 or any law by
  itself.
</p>

<h3 id="module-project--features">Features</h3>
<ul>
  <li>
    19 functions, among them text size, line height, letter spacing, contrast, grayscale, a readable
    font, highlighted links, paused animations, a reading mask, a reading guide and read aloud
  </li>
  <li>Every function can be on or off by default, or hidden from the panel</li>
  <li>Color, position, language and keyboard shortcut of the button</li>
  <li>
    Links to your accessibility statement, your contact page and your own pages in easy read or sign
    language
  </li>
  <li>
    Button label, disclaimer and links can be translated with the Configuration Translation module
    of Drupal core
  </li>
  <li>Settings page and help in English and German</li>
  <li>Does not load on administration pages</li>
</ul>

<h3 id="module-project--post-installation">Post-Installation</h3>
<p>
  The button appears on all public pages as soon as the module is enabled. Change it under
  <em>Configuration &gt; User interface &gt; BAUER GROUP Accessibility Widget</em>. You need the
  permission "Administer site configuration".
</p>
<p>
  The panel contains a link to its provider. To hide it, switch on <em>Hide "powered by"</em> under
  <em>Behavior</em>.
</p>

<h3 id="module-project--additional-requirements">Additional Requirements</h3>
<p>
  No other modules and no account. The browsers of your visitors load a script from
  <code>widgets.professional-hosting.com</code>. That server sees their IP address, so mention it in
  your privacy policy. You can also host the widget files on your own server.
</p>
<p>
  The widget is not part of this module and has its own license:
  <a href="https://github.com/bauer-group/SaaS-AccessibilityWidget">AGPL-3.0-only or commercial</a>.
</p>

<h3 id="module-project--similar-projects">Similar projects</h3>
<p>
  <a href="https://www.drupal.org/project/accessibility_widget">Accessibility Widget</a> comes from
  another vendor. It ships its script inside the module, works without an external service and needs
  no configuration. This module loads a hosted widget, so new versions of the widget arrive without
  an update of the module, and all options are on a settings page.
</p>

<h3 id="module-project--support">Supporting this Module</h3>
<p>
  Report errors and wishes in the
  <a href="https://www.drupal.org/project/issues/bauergroup_accessibility_widget">issue queue</a>.
  The module is developed on
  <a href="https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations">GitHub</a> together
  with the integrations for other systems.
</p>
```

## Pictures

Form "Images", in this order. The first one is the picture on the project page. All are real
screenshots of Drupal 12 with a demo theme and invented content.

| File                                | Alternative text                                                                                |
| ----------------------------------- | ----------------------------------------------------------------------------------------------- |
| `listing/1-panel.png`               | Website of a library with the open accessibility panel: five profiles and the single functions. |
| `listing/2-panel-in-use.png`        | The same page with the profile "Easier to see": larger text and highlighted links.              |
| `listing/3-settings-appearance.png` | Settings page in Drupal, group "Appearance": position, offsets and brand color.                 |
| `listing/4-settings-features.png`   | Settings page in Drupal, group "Features": every function has its own default.                  |

Take new pictures when the panel or the settings page looks different.

## Release notes

Form "Add new release" on the project page: choose the tag, then paste the notes. A published
release cannot be changed. Type for 4.0.0: "New features".

```html
<p>First release on Drupal.org. It supports Drupal 10, 11 and 12.</p>
<p>Changes since 3.4.0, which was available on GitHub only:</p>
<ul>
  <li>Added a help page</li>
  <li>Button label, disclaimer and links can be translated with Configuration Translation</li>
  <li>
    The settings page uses the translation system of Drupal. German texts are included; your own
    translations take precedence.
  </li>
  <li>Added validation rules for all settings</li>
  <li>No deprecated code on Drupal 12</li>
</ul>
<p>
  On GitHub the module was called <code>bg_accessibility_widget</code>. Install and enable this one
  while the old one is still enabled: it takes over the settings. Then uninstall the old one.
</p>
```

For later releases: short sentences on what changes for the site owner, not a list of commits. Say
in the first line if the database updates must be run.

## Security advisory coverage

Issue in the
[application queue](https://www.drupal.org/project/issues/projectapplications), component "module",
status "Needs review".

Title:

```text
[4.x] BAUER GROUP Accessibility Widget
```

Text:

```html
<p>
  The module adds a button to every public page. It opens a panel where visitors adjust text size,
  contrast, spacing and more. The widget is a hosted service; the module contains the settings form,
  the code that builds the configuration for the browser, a help page and translations.
</p>
<p>
  <strong>Difference to similar projects:</strong>
  <a href="https://www.drupal.org/project/accessibility_widget">Accessibility Widget</a> ships its
  own script and needs no configuration. This module loads a hosted widget and offers all of its
  options in Drupal.
</p>
<p>
  <strong>Generated code:</strong> the module is developed on GitHub together with integrations for
  other systems. A script generates the files marked "AUTO-GENERATED" from one shared description of
  the options.
</p>
<p>Project page: https://www.drupal.org/project/bauergroup_accessibility_widget</p>
```

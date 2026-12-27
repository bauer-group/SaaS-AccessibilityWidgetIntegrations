# Magento Marketplace listing

Texts, pictures and answers for the submission in the [developer portal](https://commercedeveloper.adobe.com), in the order of its forms. **Owner** marks what only BAUER GROUP can decide or confirm.

Rules of the Marketplace that are easy to break: no installation steps in the description, no bare web addresses, bold only for the company link and the statement on costs, and no `Magento`, `Extension` or `Module` in the title.

## 1. New entry

| Field                              | Value                                                                                           |
| ---------------------------------- | ----------------------------------------------------------------------------------------------- |
| Title                              | Accessibility Widget (if taken: Storefront Accessibility Widget)                                |
| Platform                           | Adobe Commerce 2.x (M2)                                                                         |
| Pricing model                      | One time (price 0)                                                                              |
| Integrates with an outside service | Yes                                                                                             |
| Name of the service                | Accessibility Widget                                                                            |
| Address of the service             | <https://accessibility.widget.professional-hosting.com>                                         |
| Who runs the service               | We do                                                                                           |
| Extra payments to a third party    | No                                                                                              |
| Extra payments to us               | No (**Owner:** confirm that the hosted service is free and stays free for users of the listing) |

## 2. Version

| Field          | Value                                                                         |
| -------------- | ----------------------------------------------------------------------------- |
| Version number | The version in the name of the ZIP. It must equal the one in `composer.json`. |
| Compatibility  | Magento Open Source (CE) 2.4.7, 2.4.8, 2.4.9                                  |
| Launch         | On approval                                                                   |

Adobe Commerce can only be selected with a partner status or a developer license, and it is not tested.

## 3. Technical submission

| Field                    | Value                                                                                          |
| ------------------------ | ---------------------------------------------------------------------------------------------- |
| Package                  | `magento-accessibility-widget-<version>.zip` from the GitHub release                           |
| License type             | MIT                                                                                            |
| User guide               | `dist-artifacts/magento-user-guide.pdf`, built with `node scripts/build-user-guide.mjs`        |
| Installation guide       | Leave empty, the user guide contains it                                                        |
| Reference manual         | Leave empty                                                                                    |
| Shared packages          | None                                                                                           |
| Automatic patch approval | No for the first version. Later only for pure bug fixes, whose version changes the last number |

### Release notes

Simple HTML, at most 10,000 characters. For the first listing:

```html
<p>First version on the Marketplace. Changes since version 3.4.0:</p>
<ul>
  <li>Runs on Magento Open Source 2.4.7, 2.4.8 and 2.4.9 with PHP 8.1 to 8.5.</li>
  <li>
    The module is now called BAUERGROUP_AccessibilityWidget. A copy in app/code must be deleted
    before the update.
  </li>
  <li>The settings page reports numbers that are not valid before it saves them.</li>
</ul>
<p>Existing settings are kept.</p>
```

## 4. Marketing submission

| Field                | Value                                                                                          |
| -------------------- | ---------------------------------------------------------------------------------------------- |
| Category             | Content & Customizations; choose the subcategories in the form                                 |
| Icon                 | [`icon.png`](./icon.png) (240 × 240 px)                                                        |
| Video                | None                                                                                           |
| Browsers             | Chrome, Firefox, Safari, Opera, Edge                                                           |
| Price                | 0 USD                                                                                          |
| Installation service | None                                                                                           |
| Paid support         | None                                                                                           |
| Stability            | Stable                                                                                         |
| Other options        | Select "Released with setup scripts" and "Responsive design supported". Leave all others empty |

### Gallery

In this order; the first one is the main picture.

| File                                                                               | Shows                                                     |
| ---------------------------------------------------------------------------------- | --------------------------------------------------------- |
| [`screenshots/01-storefront-panel.png`](./screenshots/01-storefront-panel.png)     | The open panel in a storefront                            |
| [`screenshots/02-admin-settings.png`](./screenshots/02-admin-settings.png)         | Settings for the look and the language in the admin       |
| [`screenshots/03-storefront-adapted.png`](./screenshots/03-storefront-adapted.png) | Larger text, highlighted links and a readable font in use |
| [`screenshots/04-admin-features.png`](./screenshots/04-admin-features.png)         | Settings for each function of the panel                   |
| [`screenshots/05-mobile.png`](./screenshots/05-mobile.png)                         | The panel on a phone                                      |

### Long description

Use the buttons of the editor for headings, lists and links. **Owner:** replace `OWNER-PRIVACY-PAGE` with the address of the published privacy policy.

> **[BAUER GROUP](https://accessibility.widget.professional-hosting.com)** develops the Accessibility Widget and runs the service that delivers it.
>
> Accessibility Widget adds a button to every page of your store, from the home page to the checkout. It opens a panel in which visitors adapt the page to their needs: larger text, stronger contrast, a readable font, fewer animations, reading aloud and more. Their choice stays in their browser and applies again on their next visit. The panel is loaded from the servers of BAUER GROUP and is kept up to date there.
>
> #### Features
>
> - 19 functions for text, colors, pointer, reading and navigation, which you can switch on, switch off or hide one by one
> - 39 languages; the panel follows the language of the store view
> - Position, distance to the edge and color of the button
> - Links to your accessibility statement, your contact page and your pages in easy read or sign language
> - All settings for each website and each store view, including a switch to turn the panel off
> - Settings page in English and German
> - Works with the Content Security Policy of the checkout and with the page cache
> - No cookies and no tracking
>
> #### Account and Pricing
>
> **You need no account. The extension and the service it uses cost nothing extra.**
>
> #### Good to Know
>
> The panel is an aid for visitors. It does not replace an accessible theme and does not make a store legally compliant. It does not simplify texts and does not translate into sign language.
>
> The visitor's browser loads the panel from our servers, which are reached through Cloudflare. As with every web request, the IP address and the type of the browser are transmitted. The panel shows a small line with its provider; you can hide it in the settings.
>
> #### Support and Terms
>
> Write to info@ge.bauer-group.com. The extension is available under the [MIT License](https://github.com/bauer-group/SaaS-AccessibilityWidgetIntegrations/blob/main/LICENSE). Read the [privacy policy](https://OWNER-PRIVACY-PAGE).

## 5. Company profile

| Field                                                             | Value                                                                                                                     |
| ----------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- |
| Vendor name                                                       | `bauer-group`. It must equal the first part of the package name and cannot be changed after the first sale                |
| Support e-mail                                                    | info@ge.bauer-group.com                                                                                                   |
| Company address on the web                                        | <https://accessibility.widget.professional-hosting.com>                                                                   |
| Privacy policy                                                    | **Owner:** public page with the text below                                                                                |
| Bio                                                               | BAUER GROUP develops software for websites and shops. The Accessibility Widget lets visitors adapt a page to their needs. |
| Logo, address, PayPal e-mail, tax form, trader details for the EU | **Owner**                                                                                                                 |

### Privacy policy (draft)

**Owner:** check it legally and publish it, for example on the page of the integrations.

> This notice covers the extension Accessibility Widget for Magento Open Source.
>
> Responsible: BAUER GROUP, 3 Ana Politkovskaia Street, Building 6, 0186 Tbilisi, Georgia, info@ge.bauer-group.com
>
> **Merchants.** The settings of the extension are stored in the database of your store. The extension sends us no data about your store, your customers, orders or products.
>
> **Visitors of your store.** The visitor's browser loads the panel from widgets.professional-hosting.com, which is served via Cloudflare. As with every web request, the IP address, the time, the requested file and the browser type are transmitted. The panel sets no cookies and does no tracking. The visitor's settings stay in the localStorage of their own browser.
>
> **Reading aloud.** This function uses the voices of the browser. If the device has no voice for the language of the page, the browser may send the text to its own vendor.

## 6. Notes for the tester

> The extension needs no account, no key and no setup.
>
> 1. Install the package and open the storefront. The button is at the bottom right of every page.
> 2. Choose it and raise "Font size". The text grows. Reload the page: the setting is kept.
> 3. In the admin, open Stores > Configuration > General > Accessibility Widget. Change "Position" and "Brand color", save and refresh the caches. The storefront shows both.
> 4. Choose a store view under "Scope" and set "Enabled" to "No". The button is gone in this store view only.
> 5. Open the checkout. The button works there, too, and the console shows no message about the Content Security Policy.
>
> The browser loads the panel from https://widgets.professional-hosting.com. The host is listed in etc/csp_whitelist.xml.

## Pictures: how they were made

Magento Open Source 2.4.9 with the theme Luma and texts and drawings of our own: no persons, prices or ratings. The admin is cropped, so that the logo of Magento is not visible. The icon is the one of the Shopify app in a smaller size.

/** The HTML pages of the app: its home in the Shopify admin and the privacy notice. */
import { readdirSync, readFileSync } from 'node:fs';

export const EMBED_HANDLE = 'accessibility-panel';
const APP = 'BAUER GROUP Accessibility';
const SUPPORT = 'info@ge.bauer-group.com';
const DATA_PROTECTION = 'dpo@ge.bauer-group.com';
const ADDRESS = 'BAUER GROUP, 3 Ana Politkovskaia Street, Building 6, 0186 Tbilisi';
const CDN = 'widgets.professional-hosting.com';
const WIDGET_PRIVACY =
  'https://github.com/bauer-group/SaaS-AccessibilityWidget/blob/main/docs/privacy.md';

const escapeHtml = (text) =>
  text.replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[c]);

const LOCALES = new URL('./locales/', import.meta.url);
/** All texts, HTML-escaped, by language tag. */
const TEXTS = Object.fromEntries(
  readdirSync(LOCALES).map((file) => [
    file.replace('.json', ''),
    JSON.parse(readFileSync(new URL(file, LOCALES), 'utf8'), (key, value) =>
      typeof value === 'string' ? escapeHtml(value) : value,
    ),
  ]),
);

/** Tags without a file of their own. Shopify itself sends pt-BR, pt-PT, zh-CN and zh-TW. */
const ALIASES = new Map([
  ['pt', 'pt-PT'],
  ['zh', 'zh-CN'],
]);

/** The language of our texts that fits the one of the Shopify admin; English if there is none. */
export function languageOf(locale) {
  const tag = String(locale ?? '').toLowerCase();
  const base = tag.split('-')[0];
  return (
    Object.keys(TEXTS).find((lang) => lang.toLowerCase() === tag) ??
    ALIASES.get(base) ??
    (Object.hasOwn(TEXTS, base) ? base : 'en')
  );
}

const direction = (lang) => (['ar', 'fa', 'he', 'ur'].includes(lang) ? 'rtl' : 'ltr');

const fill = (text, values) => text.replace(/\{(\w+)\}/g, (_, name) => values[name]);

/** Page inside the Shopify admin. client.mjs fills in the status and the link to the editor. */
export function homePage(apiKey, lang) {
  const { home: t, panel, privacy } = TEXTS[lang];
  const labels = { panel, switchOn: t.switchOn };
  const steps = [t.step1, t.step2, t.step3].map((step) => fill(step, labels));
  return `<!doctype html>
<html lang="${lang}" dir="${direction(lang)}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="shopify-api-key" content="${escapeHtml(apiKey)}" />
    <title>${APP}</title>
    <script src="https://cdn.shopify.com/shopifycloud/app-bridge.js"></script>
    <script src="https://cdn.shopify.com/shopifycloud/polaris-2.js"></script>
    <script src="/shopify/client.mjs" type="module"></script>
    <style>[hidden] { display: none !important; }</style>
  </head>
  <body>
    <s-page heading="${APP}">
      <s-banner id="error" heading="${t.error}" tone="critical" hidden>${t.errorText}</s-banner>
      <s-section id="status" heading="${t.status}">
        <s-paragraph id="loading">${t.loading}</s-paragraph>
        <div id="active" hidden>
          <s-stack gap="base">
            <s-badge tone="success">${t.active}</s-badge>
            <s-paragraph>${t.activeText}</s-paragraph>
            <s-button data-editor target="_blank">${t.settings}</s-button>
          </s-stack>
        </div>
        <div id="inactive" hidden>
          <s-stack gap="base">
            <s-badge tone="warning">${t.inactive}</s-badge>
            <s-paragraph>${t.inactiveText}</s-paragraph>
            <s-button data-editor target="_blank" variant="primary">${t.switchOn}</s-button>
          </s-stack>
        </div>
      </s-section>
      <s-section id="setup" heading="${t.how}" hidden>
        <s-ordered-list>
${steps.map((step) => `          <s-list-item>${step}</s-list-item>`).join('\n')}
        </s-ordered-list>
      </s-section>
      <s-section heading="${t.good}">
        <s-paragraph>${fill(t.off, labels)}</s-paragraph>
        <s-paragraph>${t.links} <s-link href="shopify://admin/pages/new" target="_top">${t.addPage}</s-link></s-paragraph>
        <s-paragraph>${t.honest}</s-paragraph>
        <s-paragraph>${t.data} <s-link href="/shopify/privacy?locale=${lang}" target="_blank">${privacy.title}</s-link></s-paragraph>
        <s-paragraph>${t.help}: <s-link href="mailto:${SUPPORT}">${SUPPORT}</s-link></s-paragraph>
      </s-section>
    </s-page>
  </body>
</html>
`;
}

const plainPage = (lang, title, body) => `<!doctype html>
<html lang="${lang}" dir="${direction(lang)}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>${title} – ${APP}</title>
    <style>
      body { font: 1rem/1.6 system-ui, sans-serif; max-width: 42rem; margin: 2rem auto; padding: 0 1rem; color: #1a1a1a; }
      a { color: #0058a3; }
    </style>
  </head>
  <body>
    <main>
      ${body}
    </main>
  </body>
</html>
`;

/** Shown to anyone who opens the address outside the Shopify admin. */
export function outsidePage(lang) {
  const { home, privacy } = TEXTS[lang];
  return plainPage(
    lang,
    'Shopify',
    `<h1>${APP}</h1>
      <p>${home.openInShopify}</p>
      <p><a href="/shopify/privacy?locale=${lang}">${privacy.title}</a></p>`,
  );
}

export function privacyPage(lang) {
  const t = TEXTS[lang].privacy;
  const widgetPrivacy = `<a href="${WIDGET_PRIVACY}">${t.widgetPrivacy}</a>`;
  return plainPage(
    lang,
    t.title,
    `<h1>${t.title}</h1>
      <p>${fill(t.scope, { app: APP })}</p>
      <h2>${t.responsible}</h2>
      <p>${ADDRESS}, ${t.country}, <a href="mailto:${DATA_PROTECTION}">${DATA_PROTECTION}</a></p>
      <h2>${t.merchants}</h2>
      <p>${t.merchantsServer}</p>
      <p>${t.merchantsContact}</p>
      <p>${t.merchantsSettings}</p>
      <h2>${t.visitors}</h2>
      <p>${fill(t.visitorsLoad, { cdn: CDN })}</p>
      <p>${fill(t.visitorsSpeech, { widgetPrivacy })}</p>
      <h2>${t.requests}</h2>
      <p>${t.requestsText}</p>`,
  );
}

import { createServer } from 'node:http';
import { createHandler } from './app.mjs';
import { createHubSpot } from './hubspot.mjs';
import { installationRoutes } from './installations.mjs';
import { shopifyRoutes } from './shopify/app.mjs';
import { shopwareRoutes } from './shopware/app.mjs';

const {
  HUBSPOT_ACCESS_TOKEN,
  HUBSPOT_PORTAL_ID,
  HUBSPOT_OFFERS_FORM_ID,
  HUBSPOT_OFFERS_SUBSCRIPTION_ID,
  SHOPIFY_API_KEY,
  SHOPIFY_API_SECRET,
  SHOPWARE_APP_SECRET,
  CLIENT_IP_HEADER,
  PUBLIC_URL = 'https://accessibility-app.widget.professional-hosting.com',
  PORT = '3000',
} = process.env;

const log = (level, message, data = {}) =>
  process.stdout.write(
    `${JSON.stringify({ time: new Date().toISOString(), level, message, ...data })}\n`,
  );

/** Only what has its credentials runs, so that the server can start before every store is set up. */
const integrations = {};
let hubspot = null;
if (HUBSPOT_ACCESS_TOKEN) {
  hubspot = createHubSpot({
    token: HUBSPOT_ACCESS_TOKEN,
    portalId: HUBSPOT_PORTAL_ID,
    formId: HUBSPOT_OFFERS_FORM_ID,
    subscriptionId: HUBSPOT_OFFERS_SUBSCRIPTION_ID,
  });
  integrations['/installations'] = installationRoutes({
    hubspot,
    log,
    clientHeader: CLIENT_IP_HEADER?.toLowerCase() || undefined,
  });
  hubspot
    .prepare()
    .catch((error) => log('error', 'fields in HubSpot not created', { error: error.message }));
}
if (SHOPIFY_API_KEY || SHOPIFY_API_SECRET) {
  integrations['/shopify'] = shopifyRoutes({
    apiKey: SHOPIFY_API_KEY,
    secret: SHOPIFY_API_SECRET,
    log,
  });
}
if (SHOPWARE_APP_SECRET) {
  integrations['/shopware'] = shopwareRoutes({
    secret: SHOPWARE_APP_SECRET,
    publicUrl: PUBLIC_URL,
    hubspot,
    log,
  });
}
// `shopify app dev` opens the root of its tunnel, so shopify.web.toml names the integration for it.
const atRoot = integrations[process.argv[2]];
if (atRoot) integrations[''] = atRoot;

const server = createServer({ requestTimeout: 15_000 }, createHandler(integrations, log));
server.listen(Number(PORT), () =>
  log('info', 'started', { port: Number(PORT), integrations: Object.keys(integrations) }),
);

for (const signal of ['SIGINT', 'SIGTERM']) {
  process.on(signal, () => {
    server.close(() => process.exit(0));
    // A proxy may hold connections open that never carried a request; Docker waits 10 s, then kills.
    setTimeout(() => server.closeAllConnections(), 5_000).unref();
  });
}

import { createServer } from 'node:http';
import { createHandler } from './app.mjs';
import { shopifyRoutes } from './shopify/app.mjs';

const { SHOPIFY_API_KEY, SHOPIFY_API_SECRET, PORT = '3000' } = process.env;

const log = (level, message, data = {}) =>
  process.stdout.write(
    `${JSON.stringify({ time: new Date().toISOString(), level, message, ...data })}\n`,
  );

const integrations = {
  '/shopify': shopifyRoutes({ apiKey: SHOPIFY_API_KEY, secret: SHOPIFY_API_SECRET, log }),
};
// `shopify app dev` opens the root of its tunnel, so shopify.web.toml names the integration for it.
const atRoot = integrations[process.argv[2]];
if (atRoot) integrations[''] = atRoot;

const server = createServer({ requestTimeout: 15_000 }, createHandler(integrations, log));
server.listen(Number(PORT), () => log('info', 'started', { port: Number(PORT) }));

for (const signal of ['SIGINT', 'SIGTERM']) {
  process.on(signal, () => {
    server.close(() => process.exit(0));
    // A proxy may hold connections open that never carried a request; Docker waits 10 s, then kills.
    setTimeout(() => server.closeAllConnections(), 5_000).unref();
  });
}

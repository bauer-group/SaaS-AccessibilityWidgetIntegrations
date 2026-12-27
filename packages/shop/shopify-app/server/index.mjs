import { createServer } from 'node:http';
import { createHandler } from './app.mjs';

const { SHOPIFY_API_KEY, SHOPIFY_API_SECRET, PORT = '3000' } = process.env;

const log = (level, message, data = {}) =>
  process.stdout.write(
    `${JSON.stringify({ time: new Date().toISOString(), level, message, ...data })}\n`,
  );

const server = createServer(
  { requestTimeout: 15_000 },
  createHandler({ apiKey: SHOPIFY_API_KEY, secret: SHOPIFY_API_SECRET, log }),
);
server.listen(Number(PORT), () => log('info', 'started', { port: Number(PORT) }));

for (const signal of ['SIGINT', 'SIGTERM']) {
  process.on(signal, () => {
    server.close(() => process.exit(0));
    server.closeIdleConnections();
  });
}

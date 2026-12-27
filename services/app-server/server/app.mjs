/**
 * Request handler of the server. It keeps no state, so any number of copies can run side by side.
 *
 * Every integration has a path of its own: `integrations` maps `/shopify` to the routes below it,
 * written as `GET /privacy`. To add one, write a folder next to shopify/ and mount it in index.mjs.
 */
import { send } from './http.mjs';

export function createHandler(integrations, log = () => {}) {
  const routes = {
    'GET /health': (request, response) => send(response, 200, 'text/plain', 'ok'),
  };
  for (const [prefix, handlers] of Object.entries(integrations)) {
    for (const [route, handler] of Object.entries(handlers)) {
      const [method, path] = route.split(' ');
      routes[`${method} ${prefix}${path === '/' ? '' : path}`] = handler;
    }
  }

  return async (request, response) => {
    try {
      const url = URL.parse(request.url, 'http://localhost');
      // Node leaves the body out of answers to HEAD by itself.
      const method = request.method === 'HEAD' ? 'GET' : request.method;
      const key = `${method} ${url?.pathname.replace(/\/$/, '')}`;
      if (!Object.hasOwn(routes, key)) return send(response, 404, 'text/plain', 'Not found');
      await routes[key](request, response, url);
    } catch (error) {
      log('error', 'request failed', { error: error.stack });
      if (response.headersSent) response.destroy();
      else send(response, 500, 'text/plain');
    }
  };
}

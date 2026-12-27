/** What every integration needs to answer requests. */
const MAX_BODY = 1024 * 1024;

export async function readBody(request) {
  const chunks = [];
  let size = 0;
  for await (const chunk of request) {
    size += chunk.length;
    if (size > MAX_BODY) return null;
    chunks.push(chunk);
  }
  return Buffer.concat(chunks);
}

export function send(response, status, type, body = '', headers = {}) {
  response.writeHead(status, {
    'Content-Type': `${type}; charset=utf-8`,
    'X-Content-Type-Options': 'nosniff',
    'Referrer-Policy': 'no-referrer',
    ...headers,
  });
  response.end(body);
}

export const sendJson = (response, status, data) =>
  send(response, status, 'application/json', JSON.stringify(data), { 'Cache-Control': 'no-store' });

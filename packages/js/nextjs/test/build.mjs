/**
 * Builds a small App Router app that uses the package as the README says: imported
 * by its name in the root layout, which is a server component. Then checks that
 * the browser bundle contains the widget's loader.
 *
 * With webpack, the default up to Next 15: it rejects hooks that reach the server
 * graph. Turbopack drops the unused import and would hide the mistake.
 */
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdirSync, readFileSync, readdirSync, rmSync, writeFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { join } from 'node:path';
import { fileURLToPath } from 'node:url';

const app = fileURLToPath(new URL('./.app', import.meta.url));
rmSync(app, { recursive: true, force: true });
mkdirSync(join(app, 'app'), { recursive: true });
writeFileSync(
  join(app, 'app', 'layout.jsx'),
  `import { AccessibilityWidgetClient } from '@bauer-group/accessibility-widget-nextjs';

export default function Layout({ children }) {
  return (
    <html lang="en">
      <body>
        {children}
        <AccessibilityWidgetClient config={{ position: 'bottom-left' }} />
      </body>
    </html>
  );
}
`,
);
writeFileSync(
  join(app, 'app', 'page.jsx'),
  `'use client';
import { openAccessibilityWidget } from '@bauer-group/accessibility-widget-nextjs';

export default function Page() {
  return <button onClick={() => openAccessibilityWidget()}>Open</button>;
}
`,
);

// The React package in a server component, without the wrapper around it.
mkdirSync(join(app, 'app', 'react'));
writeFileSync(
  join(app, 'app', 'react', 'page.jsx'),
  `import { AccessibilityWidget } from '@bauer-group/accessibility-widget-react';

export default function Page() {
  return <AccessibilityWidget />;
}
`,
);

const next = createRequire(import.meta.url).resolve('next/dist/bin/next');
execFileSync(process.execPath, [next, 'build', '--webpack', app], {
  env: { ...process.env, NEXT_TELEMETRY_DISABLED: '1' },
  stdio: ['ignore', 'ignore', 'inherit'],
});

const chunks = join(app, '.next', 'static');
const client = readdirSync(chunks, { recursive: true })
  .filter((file) => file.endsWith('.js'))
  .map((file) => readFileSync(join(chunks, file), 'utf8'))
  .join('\n');
assert.match(client, /accessibility-widget-loader\.min\.js/);

process.stdout.write('next build: works from a server component, loader in the browser bundle\n');

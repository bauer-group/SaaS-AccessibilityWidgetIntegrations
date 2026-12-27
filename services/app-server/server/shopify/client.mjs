/** Runs in the Shopify admin: shows whether the app embed is on and links to the theme editor. */
const byId = (id) => document.getElementById(id);

function show(id) {
  for (const state of ['loading', 'error', 'active', 'inactive']) byId(state).hidden = state !== id;
  byId('status').hidden = id === 'error';
  byId('setup').hidden = id !== 'inactive';
}

async function refresh() {
  try {
    const token = await window.shopify.idToken();
    const response = await fetch('/shopify/api/setup', {
      headers: { Authorization: `Bearer ${token}` },
    });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    const { editorUrl, embed } = await response.json();
    for (const button of document.querySelectorAll('[data-editor]')) button.href = editorUrl;

    const extensions = await window.shopify.app.extensions();
    const isActive = extensions
      .filter((extension) => extension.type === 'theme_app_extension')
      .flatMap((extension) => extension.activations)
      .some(({ handle, status }) => handle === embed && status === 'active');
    show(isActive ? 'active' : 'inactive');
  } catch (error) {
    console.error('[accessibility]', error);
    show('error');
  }
}

refresh();
// The merchant returns from the theme editor, which opened in another tab.
document.addEventListener('visibilitychange', () => {
  if (document.visibilityState === 'visible') refresh();
});

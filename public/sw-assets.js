/**
 * Caches /assets/ static files after first load so repeat page navigations
 * re-use cached JS/CSS (fast) until a hard refresh clears the tab or a new SW version is deployed.
 * HTML routes are not intercepted; only static asset GETs.
 */
const CACHE_ID = 'vyawahare-assets-v1';
const isAssetPath = (pathname) =>
  pathname.includes('/assets/') && /\.(js|mjs|css|woff2?|ttf|eot|map|ico|png|jpe?g|gif|svg)$/i.test(pathname);

self.addEventListener('install', (e) => {
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    (async () => {
      const keys = await caches.keys();
      await Promise.all(
        keys.filter((k) => k !== CACHE_ID).map((k) => caches.delete(k))
      );
      await self.clients.claim();
    })()
  );
});

self.addEventListener('fetch', (event) => {
  if (event.request.method !== 'GET') return;
  const url = new URL(event.request.url);
  if (url.origin !== self.location.origin) return;
  if (!isAssetPath(url.pathname)) return;

  event.respondWith(
    (async () => {
      const cache = await caches.open(CACHE_ID);
      const cached = await cache.match(event.request, { ignoreSearch: false });
      if (cached) {
        return cached;
      }
      const res = await fetch(event.request, { mode: 'cors', cache: 'no-cache' });
      if (res && res.status === 200 && res.type === 'basic') {
        try {
          await cache.put(event.request, res.clone());
        } catch (_) { /* storage full, etc. */ }
      }
      return res;
    })()
  );
});

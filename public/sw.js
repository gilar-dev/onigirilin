const cachePrefix = 'onigirilin-offline-';
const cacheName = cachePrefix + 'v1';
const offlinePage = '/offline.html';
const staticFiles = [
    offlinePage,
    '/images/onigirilin-ojigi.gif',
    '/icons/onigirilin-180.png',
    '/icons/onigirilin-192.png',
    '/icons/onigirilin-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(cacheName).then((cache) =>
        cache.addAll(staticFiles.map((path) => new Request(path, {
            cache: 'reload',
            credentials: 'omit',
            redirect: 'error',
        })))
    ));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(activateWorker());
});

async function activateWorker() {
    const names = await caches.keys();
    const outdated = names.filter((name) => name.startsWith(cachePrefix) && name !== cacheName);
    await Promise.all(outdated.map((name) => caches.delete(name)));
    await self.clients.claim();
}

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);
    if (request.method !== 'GET' || url.origin !== self.location.origin) return;

    // Never store pages, admin sessions, review tokens, or customer submissions.
    if (request.mode === 'navigate') {
        event.respondWith(fetch(request, { cache: 'no-store' }).catch(async () => {
            const fallback = await caches.match(offlinePage, { cacheName });
            return fallback || Response.error();
        }));
    } else if (staticFiles.includes(url.pathname) && !url.search) {
        event.respondWith(caches.match(request, { cacheName }).then((cached) => cached || fetch(request)));
    }
});

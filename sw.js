const CACHE_NAME    = 'task-manager-v1';
const STATIC_ASSETS = [
    '/task-manager/',
    '/task-manager/index.php',
    '/task-manager/js/app.js',
    '/task-manager/offline.html',
];

// ── Install: pre-cache static shell ──────────────────────────────────────────

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => cache.addAll(STATIC_ASSETS))
    );
    self.skipWaiting();
});

// ── Activate: purge old caches ────────────────────────────────────────────────

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// ── Fetch: network-first for API, cache-first for static assets ───────────────

self.addEventListener('fetch', event => {
    const url = new URL(event.request.url);

    // Pass API requests straight through (no caching)
    if (url.pathname.includes('/api/')) return;

    event.respondWith(
        caches.match(event.request).then(cached => {
            if (cached) return cached;

            return fetch(event.request)
                .then(response => {
                    // Cache successful GET responses for static assets
                    if (event.request.method === 'GET' && response.status === 200) {
                        const clone = response.clone();
                        caches.open(CACHE_NAME).then(cache => cache.put(event.request, clone));
                    }
                    return response;
                })
                .catch(() => caches.match('/task-manager/offline.html'));
        })
    );
});

const CACHE_VERSION = 'sales-fit-v4';
const CACHE_NAME = 'sales-fit-cache-' + CACHE_VERSION;
const FONT_CACHE = 'sales-fit-fonts-v1';

function resolvePath(path) {
    return new URL(path, self.registration.scope).toString();
}

const APP_SHELL = [
    resolvePath('./'),
    resolvePath('./images/sales-fit-icon.png'),
    resolvePath('./images/exercise-placeholder.svg'),
    resolvePath('./manifest.webmanifest'),
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(APP_SHELL);
        })
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key !== CACHE_NAME && key !== FONT_CACHE)
                    .map((key) => caches.delete(key))
            );
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    if (request.method !== 'GET') return;

    // Normalize pathname by stripping the app base path (from scope)
    const basePath = new URL(self.registration.scope).pathname;
    const normPath = url.pathname.startsWith(basePath)
        ? url.pathname.slice(basePath.length)
        : url.pathname;

    // ── Build assets (hashed filenames = immutable) ──
    if (normPath.startsWith('/build/')) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) return cached;
                return fetch(request).then((response) => {
                    if (response.ok) {
                        const clone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(request, clone));
                    }
                    return response;
                }).catch(() => new Response('', { status: 503 }));
            })
        );
        return;
    }

    // ── Images (local) ──
    if (normPath.startsWith('/images/')) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) return cached;
                return fetch(request).then((response) => {
                    if (response.ok) {
                        const clone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(request, clone));
                    }
                    return response;
                }).catch(() => new Response('', { status: 503 }));
            })
        );
        return;
    }

    // ── External fonts (bunny.net, googleapis, etc.) ──
    if (url.origin !== self.location.origin) {
        event.respondWith(
            caches.open(FONT_CACHE).then((fontCache) => {
                return fontCache.match(request).then((cached) => {
                    if (cached) return cached;
                    return fetch(request).then((response) => {
                        if (response.ok) {
                            const clone = response.clone();
                            fontCache.put(request, clone);
                        }
                        return response;
                    }).catch(() => new Response('', { status: 503 }));
                });
            })
        );
        return;
    }

    // ── HTML pages: stale-while-revalidate ──
    // Serve from cache instantly (no network wait), update cache in background.
    if (request.headers.get('accept') &&
        request.headers.get('accept').includes('text/html')) {
        event.respondWith(
            caches.open(CACHE_NAME).then((cache) => {
                return cache.match(request).then((cached) => {
                    var fetchPromise = fetch(request).then((response) => {
                        if (response.ok) {
                            cache.put(request, response.clone());
                        }
                        return response;
                    }).catch(() => {
                        // Network failed — return cached version if available
                        return cached;
                    });

                    // Return cached version immediately if available,
                    // otherwise wait for network (first visit)
                    return cached || fetchPromise;
                });
            })
        );
        return;
    }

    // ── Everything else: cache-first, then network ──
    event.respondWith(
        caches.match(request).then((cached) => {
            if (cached) return cached;
            return fetch(request).catch(() => cached);
        })
    );
});

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }
});

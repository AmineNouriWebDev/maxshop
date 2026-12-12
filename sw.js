/* MaxShop PWA — service worker
   Stratégie : navigation réseau d'abord (cache en secours),
   assets statiques même origine : cache d'abord + mise à jour en fond.
   L'administration (_admin_site) n'est jamais mise en cache. */
var CACHE_NAME = 'maxshop-pwa-v1';

self.addEventListener('install', function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(function (cache) { return cache.addAll(['./', './manifest.webmanifest.php']); })
            .catch(function () { /* le précache est optionnel */ })
    );
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(
        caches.keys().then(function (keys) {
            return Promise.all(keys.filter(function (k) { return k !== CACHE_NAME; }).map(function (k) { return caches.delete(k); }));
        })
    );
    self.clients.claim();
});

self.addEventListener('fetch', function (event) {
    var req = event.request;
    if (req.method !== 'GET') { return; }
    var url;
    try { url = new URL(req.url); } catch (e) { return; }
    if (url.origin !== self.location.origin) { return; }
    if (url.pathname.indexOf('_admin_site') !== -1) { return; }

    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).then(function (res) {
                var copy = res.clone();
                caches.open(CACHE_NAME).then(function (cache) { cache.put(req, copy); });
                return res;
            }).catch(function () {
                return caches.match(req).then(function (m) { return m || caches.match('./'); });
            })
        );
        return;
    }

    event.respondWith(
        caches.match(req).then(function (cached) {
            var fetched = fetch(req).then(function (res) {
                if (res && res.status === 200) {
                    var copy = res.clone();
                    caches.open(CACHE_NAME).then(function (cache) { cache.put(req, copy); });
                }
                return res;
            }).catch(function () { return cached; });
            return cached || fetched;
        })
    );
});

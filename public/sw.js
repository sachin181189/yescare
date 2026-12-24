const CACHE_NAME = "app-cache-v1";
const APP_SHELL = [
    "/",
    "/install.php",
    "/Favicon/site.webmanifest",
    "/assets/css/tailwind-compiled.css",
    "/Favicon/web-app-manifest-192x192.png",
    "/Favicon/web-app-manifest-512x512.png"
];

self.addEventListener("install", event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(APP_SHELL))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener("activate", event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(
                keys.filter(key => key !== CACHE_NAME).map(key => caches.delete(key))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener("fetch", event => {
    event.respondWith(
        fetch(event.request).catch(() => caches.match(event.request))
    );
});

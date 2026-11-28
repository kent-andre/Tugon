/*
 * Tugon service worker. Kept deliberately small:
 * - nothing is cached except the offline page and the app icons
 * - every request still goes to the server as normal (logins, forms and admin pages are untouched)
 * - only when a page cannot load because there is no connection, the offline page is shown
 * - push notifications for residents who turned them on in Settings
 */
const CACHE = 'tugon-shell-v2';
const SHELL = ['/offline', '/icons/icon-192.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((c) => c.addAll(SHELL)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return; // leave everything else alone
    if (req.mode === 'navigate') {
        event.respondWith(fetch(req).catch(() => caches.match('/offline')));
    } else if (SHELL.includes(new URL(req.url).pathname)) {
        // the offline page's logo: from the network when possible, from the cache when offline
        event.respondWith(fetch(req).catch(() => caches.match(req)));
    }
});

// Push notifications: "your request is ready", "your report was resolved" (sent by App\Jobs\SendResidentPush)
self.addEventListener('push', (event) => {
    let data = {};
    try { data = event.data ? event.data.json() : {}; } catch (e) { data = { body: event.data ? event.data.text() : '' }; }
    event.waitUntil(self.registration.showNotification(data.title || 'Tugon', {
        body: data.body || '',
        icon: '/icons/icon-192.png',
        tag: data.tag || undefined, // a newer update on the same report replaces the older one
        data: { url: data.url || '/my-reports' },
    }));
});

// Tapping the notification opens the page (or focuses Tugon if it is already open)
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = new URL(event.notification.data && event.notification.data.url || '/my-reports', self.location.origin).href;
    event.waitUntil(clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
        for (const c of list) {
            if (c.url === url && 'focus' in c) return c.focus();
        }
        return clients.openWindow(url);
    }));
});

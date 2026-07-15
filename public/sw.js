const CACHE_NAME = 'lomam-mot-aifms-v1';
const OFFLINE_URL = '/Agro%20inputs/public/offline.html';

const ASSETS_TO_CACHE = [
    '/Agro%20inputs/public/',
    '/Agro%20inputs/public/css/style.css',
    '/Agro%20inputs/public/js/app.js',
    '/Agro%20inputs/public/js/charts.js',
    '/Agro%20inputs/public/js/reports.js',
    '/Agro%20inputs/public/manifest.json',
    'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                return cache.addAll(ASSETS_TO_CACHE);
            })
            .then(() => {
                return self.skipWaiting();
            })
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        }).then(() => {
            return self.clients.claim();
        })
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') {
        event.respondWith(
            fetch(event.request).catch(() => {
                return caches.match(OFFLINE_URL);
            })
        );
        return;
    }

    event.respondWith(
        caches.match(event.request)
            .then((cachedResponse) => {
                if (cachedResponse) {
                    const fetchPromise = fetch(event.request)
                        .then((networkResponse) => {
                            if (networkResponse && networkResponse.status === 200) {
                                const responseClone = networkResponse.clone();
                                caches.open(CACHE_NAME).then((cache) => {
                                    cache.put(event.request, responseClone);
                                });
                            }
                            return networkResponse;
                        })
                        .catch(() => {
                            return cachedResponse;
                        });

                    return cachedResponse;
                }

                return fetch(event.request)
                    .then((response) => {
                        if (!response || response.status !== 200) {
                            return response;
                        }

                        const responseClone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, responseClone);
                        });

                        return response;
                    })
                    .catch(() => {
                        if (event.request.destination === 'document') {
                            return caches.match(OFFLINE_URL);
                        }
                    });
            })
    );
});

self.addEventListener('push', (event) => {
    const data = event.data ? event.data.json() : {};
    
    const options = {
        body: data.message || 'You have a new notification',
        icon: '/Agro%20inputs/public/img/icon-192x192.png',
        badge: '/Agro%20inputs/public/img/icon-72x72.png',
        vibrate: [100, 50, 100],
        data: {
            url: data.url || '/Agro%20inputs/public/'
        },
        actions: [
            {
                action: 'open',
                title: 'Open',
                icon: '/Agro%20inputs/public/img/icon-72x72.png'
            }
        ]
    };

    event.waitUntil(
        self.registration.showNotification(
            data.title || 'LOMAM-MOT AIFMS',
            options
        )
    );
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    event.waitUntil(
        clients.openWindow(event.notification.data.url)
    );
});

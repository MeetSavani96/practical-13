/**
 * Service Worker for SecureAuth Pro
 * Provides basic PWA functionality and caching
 */

const CACHE_NAME = 'secureauth-pro-v1';
const urlsToCache = [
    '/',
    '/index.php',
    '/css/style.css',
    '/css/landing.css',
    '/js/index.js',
    '/js/landing.js',
    '/js/script.js',
    '/landing.html',
    '/handle_auth.php'
];

// Install event - cache resources
self.addEventListener('install', function(event) {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(function(cache) {
                console.log('SecureAuth Pro: Cache opened');
                return cache.addAll(urlsToCache);
            })
            .catch(function(error) {
                console.log('SecureAuth Pro: Cache failed to open', error);
            })
    );
});

// Fetch event - serve cached content when offline
self.addEventListener('fetch', function(event) {
    event.respondWith(
        caches.match(event.request)
            .then(function(response) {
                // Return cached version or fetch from network
                if (response) {
                    return response;
                }
                
                return fetch(event.request).then(function(response) {
                    // Check if valid response
                    if (!response || response.status !== 200 || response.type !== 'basic') {
                        return response;
                    }
                    
                    // Clone the response for caching
                    const responseToCache = response.clone();
                    
                    caches.open(CACHE_NAME)
                        .then(function(cache) {
                            cache.put(event.request, responseToCache);
                        });
                    
                    return response;
                });
            })
    );
});

// Activate event - clean up old caches
self.addEventListener('activate', function(event) {
    event.waitUntil(
        caches.keys().then(function(cacheNames) {
            return Promise.all(
                cacheNames.map(function(cacheName) {
                    if (cacheName !== CACHE_NAME) {
                        console.log('SecureAuth Pro: Deleting old cache', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

// Background sync for offline form submissions (if supported)
self.addEventListener('sync', function(event) {
    if (event.tag === 'auth-sync') {
        event.waitUntil(doAuthSync());
    }
});

function doAuthSync() {
    // Handle offline authentication attempts
    console.log('SecureAuth Pro: Background sync triggered');
    // Implementation would depend on your specific needs
}

// Push notifications (if needed)
self.addEventListener('push', function(event) {
    const options = {
        body: event.data ? event.data.text() : 'SecureAuth Pro notification',
        icon: '/icon-192x192.png',
        badge: '/badge-72x72.png',
        vibrate: [100, 50, 100],
        data: {
            dateOfArrival: Date.now(),
            primaryKey: 1
        }
    };
    
    event.waitUntil(
        self.registration.showNotification('SecureAuth Pro', options)
    );
});

// Handle notification clicks
self.addEventListener('notificationclick', function(event) {
    console.log('SecureAuth Pro: Notification clicked');
    event.notification.close();
    
    event.waitUntil(
        clients.openWindow('/')
    );
});

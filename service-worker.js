const CACHE_NAME = 'task-manager-cache-v1';
const OFFLINE_URL = 'offline.html';

// Step 1: Install the helper and save the offline page to the phone
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.add(OFFLINE_URL);
        })
    );
});

// Step 2: When the app requests data, check the internet
self.addEventListener('fetch', (event) => {
    // Only check for HTML pages
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() => {
                // If the internet fails, show the saved offline page!
                return caches.match(OFFLINE_URL);
            })
        );
    }
});
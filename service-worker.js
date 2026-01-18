const CACHE_NAME = 'billiard-club-v1';
const ASSETS_TO_CACHE = [
  './admin/index.php',
  './manifest.json',
  './assets/img/pwa-icon-512.png',
  './dist/css/adminlte.css',
  './dist/css/custom.css',
  './plugins/fontawesome-free/css/all.min.css',
  './plugins/jquery/jquery.min.js'
];

// Install Event
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      console.log('Caching initial assets');
      return cache.addAll(ASSETS_TO_CACHE);
    })
  );
});

// Activate Event
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cache) => {
          if (cache !== CACHE_NAME) {
            console.log('Deleting old cache');
            return caches.delete(cache);
          }
        })
      );
    })
  );
});

// Fetch Event
self.addEventListener('fetch', (event) => {
  event.respondWith(
    caches.match(event.request).then((response) => {
      return response || fetch(event.request).then((fetchResponse) => {
        return caches.open(CACHE_NAME).then((cache) => {
          // Only cache successful requests and non-POST requests
          if (event.request.method === 'GET' && fetchResponse.status === 200) {
            cache.put(event.request, fetchResponse.clone());
          }
          return fetchResponse;
        });
      });
    }).catch(() => {
      // If offline and request is for a page, you could return an offline page here
      if (event.request.mode === 'navigate') {
        return caches.match('./admin/index.php');
      }
    })
  );
});

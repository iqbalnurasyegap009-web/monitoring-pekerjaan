self.addEventListener('install', event => {
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  self.clients.claim();
});

/**
 * PUSH NOTIFICATION
 */
self.addEventListener('push', event => {
  let data = {};

  try {
    data = event.data.json();
  } catch (e) {
    data = {
      title: 'SIM-K',
      body: 'Notifikasi baru',
    };
  }

  const options = {
    body: data.body ?? '',
    icon: '/icons/icon-192.png',
    badge: '/icons/icon-192.png',
    data: {
      url: data.url ?? '/dashboard',
    },
  };

  event.waitUntil(
    self.registration.showNotification(data.title ?? 'SIM-K', options)
  );
});

/**
 * CLICK NOTIFICATION
 */
self.addEventListener('notificationclick', event => {
  event.notification.close();

  const targetUrl = event.notification.data?.url || '/dashboard';

  event.waitUntil(
    clients.openWindow(targetUrl)
  );
});

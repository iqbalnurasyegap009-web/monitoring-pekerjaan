importScripts("https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js");
importScripts("https://www.gstatic.com/firebasejs/10.12.2/firebase-messaging-compat.js");

// ✅ HARUS SAMA seperti di resources/js/push.js
firebase.initializeApp({
  apiKey: "AIzaSyBj1u1J5xD0UDL39RTQygejM3N0BQuOQjM",
  authDomain: "sim-k-akbid.firebaseapp.com",
  projectId: "sim-k-akbid",
  messagingSenderId: "372309611378",
  appId: "1:372309611378:web:8e0337c7f0a04793dc03eb",
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage((payload) => {
  const title = payload?.notification?.title || "SIM-K";
  const options = {
    body: payload?.notification?.body || "Ada notifikasi baru",
    icon: "/icons/icon-192.png",
    badge: "/icons/icon-192.png",
    data: {
      url: payload?.data?.url || "/dashboard",
    },
  };

  self.registration.showNotification(title, options);
});

self.addEventListener("notificationclick", (event) => {
  event.notification.close();
  const targetUrl = event.notification?.data?.url || "/dashboard";

  event.waitUntil(
    clients.matchAll({ type: "window", includeUncontrolled: true }).then((clientList) => {
      // ✅ kalau ada tab SIM-K sudah kebuka, fokuskan
      for (const client of clientList) {
        if (client.url.includes(targetUrl) && "focus" in client) {
          return client.focus();
        }
      }
      // ✅ kalau belum ada, buka tab baru
      if (clients.openWindow) return clients.openWindow(targetUrl);
    })
  );
});

import { initializeApp, getApps } from "firebase/app";
import { getMessaging, getToken, onMessage } from "firebase/messaging";

const firebaseConfig = {
  apiKey: import.meta.env.VITE_FIREBASE_API_KEY,
  authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN,
  projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID,
  messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID,
  appId: import.meta.env.VITE_FIREBASE_APP_ID,
};

const vapidKey = import.meta.env.VITE_FIREBASE_VAPID_KEY;

async function registerServiceWorker() {
  if (!("serviceWorker" in navigator)) return null;
  try {
    // Pastikan file ini ada di /public
    return await navigator.serviceWorker.register("/firebase-messaging-sw.js");
  } catch (e) {
    console.error("SW register failed:", e);
    return null;
  }
}

function getCsrfToken() {
  const el = document.querySelector('meta[name="csrf-token"]');
  return el ? el.content : "";
}

function getDeviceName() {
  // optional, biar enak di DB
  return navigator.userAgent;
}

async function saveTokenToServer(token) {
  const res = await fetch("/push-tokens", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": getCsrfToken(),
      "Accept": "application/json",
    },
    body: JSON.stringify({
      token,
      device: getDeviceName(),
    }),
  });

  if (!res.ok) {
    const txt = await res.text().catch(() => "");
    throw new Error(`Save token failed (${res.status}): ${txt}`);
  }
}

export async function initPushNotifications() {
  // cegah init berkali-kali
  if (window.__pushInited) return;
  window.__pushInited = true;

  try {
    // Pastikan env lengkap
    if (!vapidKey) {
      console.warn("VITE_FIREBASE_VAPID_KEY belum di-set");
      return;
    }

    const swReg = await registerServiceWorker();
    if (!swReg) return;

    const permission = await Notification.requestPermission();
    if (permission !== "granted") return;

    // initializeApp hanya sekali
    const app = getApps().length ? getApps()[0] : initializeApp(firebaseConfig);
    const messaging = getMessaging(app);

    const token = await getToken(messaging, {
      vapidKey,
      serviceWorkerRegistration: swReg,
    });

    if (token) {
      await saveTokenToServer(token);
      console.log("FCM token saved ✅");
    } else {
      console.warn("No registration token available.");
    }

    // Foreground message
    onMessage(messaging, (payload) => {
      console.log("Foreground push:", payload);

      // optional: tampilkan notif simpel kalau web sedang dibuka
      // (Browser biasanya blok showNotification dari page; lebih aman pakai toast)
    });
  } catch (e) {
    console.error("initPushNotifications error:", e);
  }
}

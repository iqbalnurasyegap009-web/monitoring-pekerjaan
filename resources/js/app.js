import './bootstrap';
import Alpine from 'alpinejs';

// 👉 TAMBAHKAN INI
import { initPushNotifications } from './push';

window.Alpine = Alpine;
Alpine.start();

// 👉 PANGGIL SETELAH DOM READY
document.addEventListener('DOMContentLoaded', () => {
    initPushNotifications();
});

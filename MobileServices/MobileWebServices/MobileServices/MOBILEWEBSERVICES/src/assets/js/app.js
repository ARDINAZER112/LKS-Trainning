import { store } from './store.js';
import { start } from './router.js';

store.applyTheme();
// Mode offline: tampilkan offline.html (game.html dari soal)
addEventListener('offline', () => location.replace('offline.html'));
if (!navigator.onLine) location.replace('offline.html');
start();

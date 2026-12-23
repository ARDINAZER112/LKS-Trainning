import { t } from '../i18n.js';
import { store } from '../store.js';

// LATIHAN: ambil beasiswa, lalu filter di client memakai store.profile
// (jenjang terakhir, region pilihan, GPA >= minimal, skor bahasa >= minimal).
// Jika profil kosong, arahkan user ke #/settings.
export function mount(el) {
  el.innerHTML = `<p class="empty">TODO: ${t('eligibility')} (${Object.keys(store.profile).length} field profil)</p>`;
}

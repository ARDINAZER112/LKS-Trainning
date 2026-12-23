import { getScholarship } from '../api.js';
import { esc } from '../ui.js';
import { t } from '../i18n.js';

// LATIHAN: lengkapi halaman detail.
// - Tombol hati di header/halaman (toggle wishlist)
// - Nama, deadline, negara, region, deskripsi
// - Multi-degree: render SATU blok persyaratan per jenjang (GPA + sertifikasi bahasa)
// - Benefit, dokumen, link aplikasi
export function mount(el, [slug]) {
  const ctrl = new AbortController();
  el.innerHTML = `<p class="status">${t('loading')}</p>`;
  getScholarship(slug, ctrl.signal)
    .then(d => { el.innerHTML = `<h2>${esc(d.name || d.title)}</h2><pre>${esc(JSON.stringify(d, null, 2))}</pre>`; })
    .catch(e => e.name !== 'AbortError' && (el.innerHTML = `<p class="status">${t('error')}</p>`));
  return () => ctrl.abort();
}

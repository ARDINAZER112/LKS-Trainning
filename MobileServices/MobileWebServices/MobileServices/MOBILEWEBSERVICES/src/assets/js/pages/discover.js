import { t } from '../i18n.js';

// LATIHAN: bangun halaman Discover.
// 1) Form: keyword, jenjang (educations), region (getRegions), min GPA, tes bahasa (ielts/toefl) + skor, funding.
// 2) Hasil tampil SETELAH tombol Search diklik (bukan tiap ketikan) -> getScholarships({...params}).
// 3) Pagination (page/per_page), kartu: card() dari ui.js + bindHearts().
// 4) Catatan: GPA & funding mungkin harus difilter di client; cek field respons API dulu.
export function mount(el) {
  el.innerHTML = `<p class="empty">TODO: ${t('discover')}</p>`;
}

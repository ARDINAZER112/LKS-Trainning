import { store } from '../store.js';
import { t, LANGS } from '../i18n.js';
import { render } from '../router.js';

export function mount(el) {
  const opt = (v, cur, label) => `<option value="${v}" ${v === cur ? 'selected' : ''}>${label}</option>`;
  el.innerHTML = `
    <h2>${t('apps')}</h2>
    <label for="lang">${t('language')}</label>
    <select id="lang">${LANGS.map(l => opt(l, store.lang, l.toUpperCase())).join('')}</select>
    <label for="theme">${t('theme')}</label>
    <select id="theme">${opt('light', store.theme, t('light'))}${opt('dark', store.theme, t('dark'))}${opt('system', store.theme, t('system'))}</select>
    <label for="sort">${t('sortBy')}</label>
    <select id="sort">${opt('ascending', store.sort, t('ascending'))}${opt('descending', store.sort, t('descending'))}${opt('latest', store.sort, t('latest'))}</select>
    <h2>${t('myProfile')}</h2>
    <p class="empty">TODO (latihan): form profil</p>`;
  // TODO (latihan): fullName, lastEdu, gender, region (dari getRegions()), score/GPA, langCert + skor.
  // Simpan lewat store.set({ profile: {...} }) lalu pakai di halaman Eligibility.
  el.querySelector('#lang').onchange = e => { store.set({ lang: e.target.value }); store.applyTheme(); render(); };
  el.querySelector('#theme').onchange = e => store.set({ theme: e.target.value });
  el.querySelector('#sort').onchange = e => store.set({ sort: e.target.value });
}

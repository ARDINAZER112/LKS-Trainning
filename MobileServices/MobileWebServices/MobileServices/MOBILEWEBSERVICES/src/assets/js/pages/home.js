// CONTOH LENGKAP: debounce search + infinite scroll tanpa duplikat. Pelajari pola ini.
import { getScholarships } from '../api.js';
import { store } from '../store.js';
import { t } from '../i18n.js';
import { PER_PAGE, DEBOUNCE_MS } from '../config.js';
import { card, bindHearts, debounce } from '../ui.js';

export function mount(el) {
  el.innerHTML = `
    <label class="sr-only" for="q">${t('search')}</label>
    <input id="q" type="search" placeholder="${t('search')}…">
    <ul id="list" class="list"></ul>
    <p id="status" class="status" role="status"></p>
    <div id="sentinel" aria-hidden="true"></div>`;
  const $ = s => el.querySelector(s);
  const cache = new Map();                 // slug -> item (untuk tombol hati)
  let page = 1, loading = false, done = false, q = '', token = 0, ctrl;

  async function load() {
    if (loading || done) return;
    loading = true; const my = token; $('#status').textContent = t('loading');
    try {
      ctrl = new AbortController();
      const { items, hasMore } = await getScholarships(
        { page, per_page: PER_PAGE, search: q, order_by: store.sort }, ctrl.signal);
      if (my !== token) return;            // hasil basi (user sudah mengetik lagi)
      const fresh = items.filter(i => !cache.has(i.slug));   // cegah duplikat
      fresh.forEach(i => cache.set(i.slug, i));
      $('#list').insertAdjacentHTML('beforeend', fresh.map(card).join(''));
      page++; done = !hasMore;
      $('#status').textContent = cache.size ? (done ? '' : '') : t('noData');
    } catch (e) { if (e.name !== 'AbortError') $('#status').textContent = t('error'); }
    finally { if (my === token) { loading = false; recheck(); } }
  }
  // Jika sentinel masih terlihat setelah load, observer tidak menembak lagi -> paksa cek ulang
  const io = new IntersectionObserver(es => es[0].isIntersecting && load(),
    { root: el, rootMargin: '0px 0px 200px 0px' });
  const recheck = () => { io.unobserve($('#sentinel')); io.observe($('#sentinel')); };

  function reset() { token++; ctrl?.abort(); page = 1; done = false; loading = false; cache.clear(); $('#list').innerHTML = ''; load(); }
  $('#q').addEventListener('input', debounce(e => { q = e.target.value.trim(); reset(); }, DEBOUNCE_MS));
  bindHearts($('#list'), slug => cache.get(slug));
  io.observe($('#sentinel'));
  // TODO (latihan): soal minta HANYA beasiswa yang deadline-nya dekat. Urutkan/filter sesuai itu.
  return () => { io.disconnect(); ctrl?.abort(); token++; };
}

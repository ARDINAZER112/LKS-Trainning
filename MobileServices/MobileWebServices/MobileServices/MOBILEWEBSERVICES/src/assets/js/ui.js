import { store } from './store.js';
import { t } from './i18n.js';

export const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
export const debounce = (fn, ms) => { let id; return (...a) => { clearTimeout(id); id = setTimeout(() => fn(...a), ms); }; };

export function card(it) {
  const saved = store.isSaved(it.slug);
  return `<li class="card" data-slug="${esc(it.slug)}">
    <h3><a href="#/scholarship/${esc(it.slug)}">${esc(it.name)}</a></h3>
    <p>${esc(it.educations.join?.(', ') || '')} &middot; ${esc(it.country)} (${esc(it.region)})</p>
    <p>${t('deadline')}: ${esc(it.deadline)}</p>
    <button class="heart" aria-pressed="${saved}" aria-label="${t('wishlist')}: ${esc(it.name)}" data-heart>${saved ? '&#9829;' : '&#9825;'}</button>
  </li>`;
}

// Event delegation: satu listener untuk semua hati. onRemove opsional (dipakai Wishlist).
export function bindHearts(root, getItem, onRemove) {
  root.addEventListener('click', e => {
    const btn = e.target.closest('[data-heart]'); if (!btn) return;
    const li = btn.closest('[data-slug]'); const item = getItem(li.dataset.slug);
    const nowSaved = store.toggle(item);
    btn.setAttribute('aria-pressed', nowSaved);
    btn.innerHTML = nowSaved ? '&#9829;' : '&#9825;';
    if (!nowSaved && onRemove) onRemove(li);
  });
}

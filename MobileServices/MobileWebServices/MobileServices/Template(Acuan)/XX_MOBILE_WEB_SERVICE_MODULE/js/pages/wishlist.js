import { store } from '../store.js';
import { t } from '../i18n.js';
import { card, bindHearts } from '../ui.js';

export function mount(el) {
  const draw = () => {
    el.innerHTML = store.wishlist.length
      ? `<ul class="list">${store.wishlist.map(card).join('')}</ul>`
      : `<p class="empty">${t('emptyWishlist')}</p>`;
  };
  draw();
  bindHearts(el, slug => store.wishlist.find(i => i.slug === slug), li => {
    li.classList.add('removing');            // transisi halus, lalu hapus dari DOM
    setTimeout(draw, 200);
  });
}

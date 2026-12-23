// State persisten di localStorage (profil, wishlist, bahasa, tema, sort)
const KEY = 'scholarship-app';
const defaults = { lang:'id', theme:'system', sort:'latest', profile:{}, wishlist:[] };
let state = { ...defaults };
try { state = { ...defaults, ...JSON.parse(localStorage.getItem(KEY) || '{}') }; } catch {}

const persist = () => { try { localStorage.setItem(KEY, JSON.stringify(state)); } catch {} };
const mq = matchMedia('(prefers-color-scheme: dark)');

export const store = {
  get lang(){ return state.lang; },
  get theme(){ return state.theme; },
  get sort(){ return state.sort; },
  get profile(){ return state.profile; },
  get wishlist(){ return state.wishlist; },
  set(patch){ Object.assign(state, patch); persist(); if ('theme' in patch) store.applyTheme(); },
  isSaved: slug => state.wishlist.some(i => i.slug === slug),
  toggle(item){ // simpan objek ringkas supaya Wishlist tetap tampil
    const has = store.isSaved(item.slug);
    state.wishlist = has ? state.wishlist.filter(i => i.slug !== item.slug) : [...state.wishlist, item];
    persist(); return !has;
  },
  applyTheme(){
    const dark = state.theme === 'dark' || (state.theme === 'system' && mq.matches);
    document.documentElement.dataset.theme = dark ? 'dark' : 'light';
    document.documentElement.lang = state.lang;
  }
};
mq.addEventListener('change', () => state.theme === 'system' && store.applyTheme());

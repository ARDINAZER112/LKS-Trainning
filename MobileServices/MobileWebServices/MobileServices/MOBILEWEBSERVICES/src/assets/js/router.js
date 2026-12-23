import { t } from './i18n.js';
import * as home from './pages/home.js';
import * as discover from './pages/discover.js';
import * as eligibility from './pages/eligibility.js';
import * as wishlist from './pages/wishlist.js';
import * as settings from './pages/settings.js';
import * as detail from './pages/detail.js';

const routes = [
  { re: /^\/home$/, page: home, title: 'home', tab: 'home' },
  { re: /^\/discover$/, page: discover, title: 'discover', tab: 'discover' },
  { re: /^\/eligibility$/, page: eligibility, title: 'eligibility', tab: 'eligibility' },
  { re: /^\/wishlist$/, page: wishlist, title: 'wishlist', tab: 'wishlist' },
  { re: /^\/settings$/, page: settings, title: 'settings', tab: 'settings' },
  { re: /^\/scholarship\/([\w-]+)$/, page: detail, title: 'detail', tab: null }
];
const tabs = [['home','&#8962;'],['discover','&#9906;'],['eligibility','&#10003;'],['wishlist','&#9825;'],['settings','&#9881;']];
const $ = id => document.getElementById(id);
let cleanup;

export function render() {
  cleanup?.();
  const path = location.hash.slice(1) || '/home';
  const route = routes.find(r => r.re.test(path)) || routes[0];
  const params = path.match(route.re).slice(1);
  $('title').textContent = t(route.title);
  $('back').hidden = !!route.tab;
  $('back').setAttribute('aria-label', 'Back');
  $('nav').hidden = !route.tab;                 // footer disembunyikan di halaman detail
  $('nav').innerHTML = tabs.map(([k, icon]) =>
    `<a href="#/${k}" ${k === route.tab ? 'aria-current="page"' : ''}><span aria-hidden="true">${icon}</span>${t(k)}</a>`).join('');
  const view = $('view'); view.innerHTML = ''; view.scrollTop = 0;
  cleanup = route.page.mount(view, params);
}

export function start() {
  $('back').addEventListener('click', () => history.back());
  addEventListener('hashchange', render);
  render();
}

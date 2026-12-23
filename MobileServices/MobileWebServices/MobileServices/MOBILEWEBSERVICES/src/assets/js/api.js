import { API_URL } from './config.js';
import { store } from './store.js';

async function request(path, params = {}, signal) {
  const url = new URL(API_URL + path);
  Object.entries(params).forEach(([k, v]) => v !== '' && v != null && url.searchParams.set(k, v));
  const res = await fetch(url, { signal, headers: { 'Accept-Language': store.lang } });
  if (!res.ok) throw new Error('HTTP ' + res.status);
  return res.json();
}

// !! Bentuk respons API belum dicek. Sesuaikan SEMUA mapping field di sini saja.
export function normalize(r) {
  return {
    slug: r.slug,
    name: r.name || r.title,
    country: r.country,
    region: r.region?.name || r.region,
    deadline: r.deadline || r.application_deadline,
    educations: r.educations || r.degrees || [],
    raw: r
  };
}

export async function getScholarships(params, signal) {
  const json = await request('/scholarships', params, signal);
  const list = Array.isArray(json) ? json : (json.data || []);
  const meta = json.meta || {};
  const hasMore = meta.last_page != null ? meta.current_page < meta.last_page : list.length >= params.per_page;
  return { items: list.map(normalize), hasMore };
}
export const getScholarship = (slug, signal) => request('/scholarships/' + slug, {}, signal).then(j => j.data || j);
export const getRegions = signal => request('/regions', {}, signal).then(j => j.data || j);

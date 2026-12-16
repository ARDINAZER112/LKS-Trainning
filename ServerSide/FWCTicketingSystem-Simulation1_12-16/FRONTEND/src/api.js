const BASE = import.meta.env.VITE_API_URL ?? 'http://127.0.0.1:8000/api';

export async function api(path, { method = 'GET', body, auth = true } = {}) {
  const headers = { Accept: 'application/json' };     
  if (body) headers['Content-Type'] = 'application/json';

  const token = localStorage.getItem('token');
  if (auth && token) headers.Authorization = `Bearer ${token}`;

  const res = await fetch(`${BASE}${path}`, {
    method,
    headers,
    body: body ? JSON.stringify(body) : undefined,
  });

  if (res.status === 204) return { ok: true, status: 204, data: null };  

  const data = await res.json().catch(() => ({}));

  if (res.status === 401 && auth) {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.href = '/login';
  }

  return { ok: res.ok, status: res.status, data }; 
}
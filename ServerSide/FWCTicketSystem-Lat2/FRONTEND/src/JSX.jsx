const BASE = import.meta.env.VITE_API_URL;

export async function api(path, method = "GET", body) {
  const headers = { Accept: "application/json" };
  if (body) headers["Content-Type"] = "application/json";
  const token = localStorage.getItem("token");
  if (token) headers.Authorization = `Bearer ${token}`;

  const res = await fetch(BASE + path, { method, headers, body: body && JSON.stringify(body) });
  const json = await res.json().catch(() => ({}));
  if (!res.ok) throw { status: res.status, message: json.message, errors: json.errors || {} };
  return json.data;
}
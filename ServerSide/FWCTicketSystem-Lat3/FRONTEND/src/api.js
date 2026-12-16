const BASE = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
export const BACKEND = BASE.replace(/\/api\/?$/, "");

export const getToken = () => localStorage.getItem("token");
export const getUser = () => {
  try { return JSON.parse(localStorage.getItem("user")); } catch { return null; }
};
export const saveSession = (user) => {
  localStorage.setItem("token", user.token);
  localStorage.setItem("user", JSON.stringify({
    id: user.id, name: user.name, email: user.email,
    is_admin: Number(user.is_admin) === 1,
  }));
};
export const clearSession = () => {
  localStorage.removeItem("token");
  localStorage.removeItem("user");
};

export class ApiError extends Error {
  constructor(status, body) {
    super(body?.message || "Request failed");
    this.status = status;
    this.errors = body?.errors || {};
  }
}

export async function api(path, { method = "GET", body } = {}) {
  const headers = { Accept: "application/json" };
  if (body) headers["Content-Type"] = "application/json";
  const token = getToken();
  if (token) headers.Authorization = `Bearer ${token}`;

  let res;
  try {
    res = await fetch(BASE + path, { method, headers, body: body ? JSON.stringify(body) : undefined });
  } catch {
    throw new ApiError(0, { message: "Cannot reach the server" });
  }
  const json = await res.json().catch(() => ({}));
  if (!res.ok) {
    if (res.status === 401 && token) {
      clearSession();
      window.dispatchEvent(new Event('auth:expired'))
    };
    throw new ApiError(res.status, json);
  }
  return json.data;
}

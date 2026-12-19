import axios from "axios";

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || "http://localhost:8000",
  headers: { Accept: "application/json" },
});

const TOKEN_KEY = "fwc_token";
const USER_KEY = "fwc_user";

export const storage = {
  getToken: () => localStorage.getItem(TOKEN_KEY),
  getUser: () => {
    try {
      return JSON.parse(localStorage.getItem(USER_KEY));
    } catch {
      return null;
    }
  },
  save: (user) => {
    localStorage.setItem(TOKEN_KEY, user.token);
    localStorage.setItem(USER_KEY, JSON.stringify({ id: user.id, name: user.name, email: user.email }));
  },
  clear: () => {
    localStorage.removeItem(TOKEN_KEY);
    localStorage.removeItem(USER_KEY);
  },
};

api.interceptors.request.use((config) => {
  const token = storage.getToken();
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

// Token kedaluwarsa / tidak valid -> bersihkan sesi (AuthContext akan mengarahkan ke /login)
api.interceptors.response.use(
  (res) => res,
  (err) => {
    const isAuthCall = /\/api\/(login|register)$/.test(err.config?.url || "");
    if (err.response?.status === 401 && storage.getToken() && !isAuthCall) {
      storage.clear();
      window.dispatchEvent(new Event("auth:expired"));
    }
    return Promise.reject(err);
  }
);

/** Ambil pesan + error per-field dari respon API (ERR422 / 401 / 409 / dll) */
export function parseError(err) {
  const data = err.response?.data;
  return {
    status: err.response?.status,
    message: data?.message || err.message || "Something went wrong",
    errors: data?.errors || {},
  };
}

export default api;

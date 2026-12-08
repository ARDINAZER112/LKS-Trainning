import { createContext, useContext, useEffect, useState } from "react";
import { api, BACKEND, clearSession, getToken, getUser, saveSession } from "./api";

const AuthContext = createContext(null);
export const useAuth = () => useContext(AuthContext);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(getToken() ? getUser() : null);
  useEffect(() => {
    const onExpired = () => setUser(null);
    window.addEventListener('auth:expired', onExpired);
    return () => window.removeEventListener('auth:expired', onExpired);
  }, []);

  const login = async (email, password) => {
    const data = await api("/login", { method: "POST", body: { email, password } });
    saveSession(data.user);
    setUser(getUser());
    return getUser();
  };

  const openAdmin = async () => {
    const data = await api('/admin/session', { method: "POST" });
    window.location.href = BACKEND + data.path;
  }

  const logout = async () => {
    try { await api("/logout", { method: "POST" }); } catch { /* token is no longer valid */ }
    clearSession();
    setUser(null);
  };

  return <AuthContext.Provider value={{ user, login, logout, openAdmin }}>{children}</AuthContext.Provider>;
}

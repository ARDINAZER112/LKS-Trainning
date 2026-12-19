import { createContext, useCallback, useContext, useEffect, useMemo, useState } from "react";
import api, { storage } from "../api";

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => (storage.getToken() ? storage.getUser() : null));

  useEffect(() => {
    const onExpired = () => setUser(null);
    window.addEventListener("auth:expired", onExpired);
    return () => window.removeEventListener("auth:expired", onExpired);
  }, []);

  const login = useCallback(async (email, password) => {
    const { data } = await api.post("/api/login", { email, password });
    storage.save(data.data.user);
    setUser(storage.getUser());
  }, []);

  const logout = useCallback(async () => {
    try {
      await api.post("/api/logout");
    } catch {
      /* token sudah tidak valid -> tetap logout di sisi klien */
    }
    storage.clear();
    setUser(null);
  }, []);

  const value = useMemo(() => ({ user, isAuthenticated: !!user, login, logout }), [user, login, logout]);
  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export const useAuth = () => useContext(AuthContext);

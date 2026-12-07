import { useCallback, useEffect, useState } from "react";
import { api } from "../api";

export function useFetch(path, { interval } = {}) {
  const [data, setData] = useState(null);
  const [error, setError] = useState(null);
  const [loading, setLoading] = useState(true);

  const load = useCallback(
    async (silent = false) => {
      if (!silent) setLoading(true);
      try {
        setData(await api(path));
        setError(null);
      } catch (e) {
        setError(e.message);
      } finally {
        setLoading(false);
      }
    },
    [path]
  );

  useEffect(() => { load(); }, [load]);

  useEffect(() => {
    if (!interval) return;
    const t = setInterval(() => load(true), interval);
    return () => clearInterval(t);
  }, [interval, load]);

  return { data, error, loading, reload: () => load(true) };
}

import { useCallback, useEffect, useRef, useState } from "react";
import api, { parseError } from "../api";

/**
 * GET data dari API.
 * refreshMs > 0 -> polling diam-diam (tanpa memunculkan loading lagi).
 * pollIf(data)  -> (opsional) polling hanya berjalan selama fungsi ini mengembalikan true.
 */
export default function useFetch(url, { refreshMs = 0, pollIf } = {}) {
  const [data, setData] = useState(null);
  const [error, setError] = useState(null);
  const [loading, setLoading] = useState(true);
  const alive = useRef(true);
  const dataRef = useRef(null);
  const pollIfRef = useRef(pollIf);
  pollIfRef.current = pollIf;

  const load = useCallback(
    async (silent = false) => {
      if (!silent) setLoading(true);
      try {
        const res = await api.get(url);
        if (!alive.current) return;
        dataRef.current = res.data.data;
        setData(res.data.data);
        setError(null);
      } catch (e) {
        if (!alive.current) return;
        setError(parseError(e));
      } finally {
        if (alive.current && !silent) setLoading(false);
      }
    },
    [url]
  );

  useEffect(() => {
    alive.current = true;
    load();
    return () => {
      alive.current = false;
    };
  }, [load]);

  useEffect(() => {
    if (!refreshMs) return undefined;
    const id = setInterval(() => {
      if (!pollIfRef.current || pollIfRef.current(dataRef.current)) load(true);
    }, refreshMs);
    return () => clearInterval(id);
  }, [load, refreshMs]);

  return { data, error, loading, reload: () => load(true) };
}

import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api';
import useDocumentTitle from '../hooks/useDocumentTitle';

export default function ListPage() {
  useDocumentTitle('Fixtures');
  const [rows, setRows] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  async function load() {
    setLoading(true);
    const res = await api('/fixtures');
    if (res.ok) setRows(res.data.data.providers);          
    else setError(res.data.message ?? 'Failed to load data');
    setLoading(false);
  }

  useEffect(() => { load(); }, []);

  // async function handleDelete(id) {
  //   if (!window.confirm('Delete this data?')) return;
  //   const res = await api(`/fixture/${id}`, { method: 'DELETE' });
  //   if (res.ok) load();
  //   else alert(res.data.message ?? 'Failed to delete');
  // }

  if (loading) return <p>Loading...</p>;
  if (error) return <p  className="error">{error}</p>;

  return (
    <>
      <main  className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10">
            <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between mb-8">
                <div>
                    <h1  className="font-display text-4xl sm:text-5xl text-pitch">
                        Fixtures
                    </h1>
                </div>
            </div>
            <div
                id="fixtures-grid" className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <article
                    data-testid="fixture-card" className="fixture-card group rounded-card border border-chalkline bg-white shadow-ticket overflow-hidden flex flex-col">
                    <div  className="p-5">
                        <div  className="flex items-center justify-between mb-4">
                            <span  className="font-mono text-[11px] uppercase tracking-wider text-pitch/70 bg-pitch-50 px-2 py-1 rounded" data-testid="fixture-stage" >GROUP STAGE</span>
                        </div>
                        <div  className="flex items-center justify-between gap-3">
                            <div  className="flex-1 text-center">
                                <p  className="font-display text-xl text-ink" data-testid="home-team">
                                    🇲🇽 MEX
                                </p>
                            </div>
                            <span  className="font-display text-lg text-amber-dark px-1">VS</span>
                            <div  className="flex-1 text-center">
                                <p  className="font-display text-xl text-ink" data-testid="away-team">
                                    RSA 🇿🇦
                                </p>
                            </div>
                        </div>
                    </div>
                    <div  className="ticket-perforation mx-5"></div>
                    <div  className="p-5 flex-1 flex flex-col gap-2 text-sm text-ink/70">
                        <p  className="flex items-center gap-2">
                            <span data-testid="stadium-name">Mexico City Stadium</span>
                        </p>
                        <p  className="flex items-center gap-2">
                            <span data-testid="match-datetime">June 11, 2026 at 01:00 PM</span>
                        </p>
                    </div>
                    <div  className="px-5 pb-5">
                        <a data-testid="view-details"  className="block w-full text-center rounded-lg bg-pitch px-4 py-2.5 text-sm font-semibold text-floodlight hover:bg-pitch-light transition-colors" href="fixture-details.html" data-discover="true">View details</a>
                    </div>
                </article>
            </div>
        </main>
    </>
  );
}
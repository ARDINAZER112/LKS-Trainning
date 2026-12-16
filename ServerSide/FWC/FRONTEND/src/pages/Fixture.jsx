// src/pages/FormPage.jsx  — SATU komponen untuk create (/providers/create) dan edit (/providers/:id/edit)
import { useEffect, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import { api } from '../api';
import useDocumentTitle from '../hooks/useDocumentTitle';

const EMPTY = { name: '', contact_person: '', phone: '', email: '', address: '', status: 'active' };

// Field DI LUAR komponen utama (kalau di dalam, input kehilangan fokus tiap ketik)
function Field({ name, label, type = 'text', value, onChange, error }) {
  return (
    <div>
      <label htmlFor={name}>{label}</label>
      <input id={name} name={name} type={type} value={value ?? ''} onChange={onChange} />
      {error && <p className="error">{error[0]}</p>}
    </div>
  );
}

export default function FormPage() {
  const { id } = useParams();                 // ada = mode edit
  const isEdit = Boolean(id);
  useDocumentTitle(isEdit ? 'Edit Provider' : 'Create Provider');

  const navigate = useNavigate();
  const [form, setForm] = useState(EMPTY);
  const [errors, setErrors] = useState({});
  const [loading, setLoading] = useState(isEdit);
  const [saving, setSaving] = useState(false);

  // mode edit: isi form dengan data lama.
  // (kalau API tidak punya GET detail, ambil dari list lalu cari id-nya)
  useEffect(() => {
    if (!isEdit) return;
    (async () => {
      const res = await api('/providers');
      const found = res.ok ? res.data.data.providers.find((p) => String(p.id) === id) : null;
      if (found) setForm({ ...EMPTY, ...found });
      else navigate('/providers');
      setLoading(false);
    })();
  }, [id]);

  const onChange = (e) => setForm({ ...form, [e.target.name]: e.target.value });

  async function handleSubmit(e) {
    e.preventDefault();
    setSaving(true);
    setErrors({});

    const res = isEdit
      ? await api(`/providers/${id}`, { method: 'PUT', body: form })
      : await api('/providers', { method: 'POST', body: form });

    setSaving(false);
    if (res.ok) return navigate('/providers');          // redirect ke list setelah sukses
    if (res.status === 422) setErrors(res.data.errors ?? {});
    else setErrors({ general: [res.data.message ?? 'Something went wrong'] });
  }

  if (loading) return <p>Loading...</p>;

  return (
 <main class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10">
            <div id="detail-content">
                <section
                    class="rounded-card bg-pitch text-floodlight px-6 sm:px-10 py-8 sm:py-10 shadow-ticket"
                >
                    <p
                        class="font-mono uppercase tracking-[0.2em] text-amber text-center mb-6"
                        data-testid="fixture-stage"
                    >
                        GROUP STAGE
                    </p>
                    <div
                        class="flex items-center justify-center gap-6 sm:gap-12"
                    >
                        <div class="text-center flex-1">
                            <div
                                data-testid="home-team-flag"
                                class="mx-auto mb-3 h-16 w-16 rounded-full bg-floodlight/10 flex items-center justify-center font-display text-4xl"
                            >
                                🇺🇸
                            </div>
                            <p
                                class="font-display text-2xl sm:text-3xl"
                                data-testid="home-team-name"
                            >
                                United States
                            </p>
                        </div>
                        <p class="font-display text-3xl sm:text-4xl text-amber">
                            VS
                        </p>
                        <div class="text-center flex-1">
                            <div
                                data-testid="away-team-flag"
                                class="mx-auto mb-3 h-16 w-16 rounded-full bg-floodlight/10 flex items-center justify-center font-display text-4xl"
                            >
                                🇵🇾
                            </div>
                            <p
                                class="font-display text-2xl sm:text-3xl"
                                data-testid="away-team-name"
                            >
                                Paraguay
                            </p>
                        </div>
                    </div>
                    <div
                        class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-2 sm:gap-8 text-sm text-floodlight/80"
                    >
                        <p class="flex items-center gap-2">
                            <span data-testid="stadium-name"
                                >Los Angeles Stadium</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <span data-testid="match-datetime"
                                >June 12, 2026 at 06:00 PM</span>
                        </p>
                    </div>
                </section>
                <section class="mt-10">
                    <h2 class="font-display text-3xl text-pitch mb-1">
                        Choose your section
                    </h2>
                    <p class="text-sm text-ink/60 mb-6">
                        Prices are per ticket. Remaining seats update live as
                        fans book.
                    </p>
                    <div
                        id="ticket-sections-list"
                        class="grid grid-cols-1 sm:grid-cols-2 gap-4"
                    >
                        <div
                            class="ticket-section-card rounded-card border border-chalkline bg-white p-5 flex items-center justify-between gap-4"
                            data-section-id="Regular"
                            data-testid="fixture-ticket-item"
                        >
                            <div>
                                <p
                                    class="font-display text-xl text-ink"
                                    data-testid="section-name"
                                >
                                    Regular
                                </p>
                                <p
                                    data-testid="quota-left"
                                    class="text-xs text-ink/50 mt-0.5"
                                >
                                    <span data-field="section-quota"
                                        >67,490</span>
                                    seats left
                                </p>
                            </div>
                            <div class="text-right">
                                <p
                                    class="font-mono text-lg font-semibold text-pitch"
                                    data-testid="ticket-price"
                                >
                                    USD&nbsp;1,000
                                </p>
                            </div>
                        </div>
                        <div
                            class="ticket-section-card rounded-card border border-chalkline bg-white p-5 flex items-center justify-between gap-4"
                            data-section-id="Premium"
                            data-testid="fixture-ticket-item"
                        >
                            <div>
                                <p
                                    class="font-display text-xl text-ink"
                                    data-testid="section-name"
                                >
                                    Premium
                                </p>
                                <p
                                    data-testid="quota-left"
                                    class="text-xs text-ink/50 mt-0.5"
                                >
                                    <span data-field="section-quota"
                                        >2,000</span>
                                    seats left
                                </p>
                            </div>
                            <div class="text-right">
                                <p
                                    class="font-mono text-lg font-semibold text-pitch"
                                    data-testid="ticket-price"
                                >
                                    USD&nbsp;2,000
                                </p>
                            </div>
                        </div>
                        <div
                            class="ticket-section-card rounded-card border border-chalkline bg-white p-5 flex items-center justify-between gap-4"
                            data-section-id="VIP"
                            data-testid="fixture-ticket-item"
                        >
                            <div>
                                <p
                                    class="font-display text-xl text-ink"
                                    data-testid="section-name"
                                >
                                    VIP
                                </p>
                                <p
                                    data-testid="quota-left"
                                    class="text-xs text-ink/50 mt-0.5"
                                >
                                    <span data-field="section-quota">500</span>
                                    seats left
                                </p>
                            </div>
                            <div class="text-right">
                                <p
                                    class="font-mono text-lg font-semibold text-pitch"
                                    data-testid="ticket-price"
                                >
                                    USD&nbsp;4,000
                                </p>
                            </div>
                        </div>
                        <div
                            class="ticket-section-card rounded-card border border-chalkline bg-white p-5 flex items-center justify-between gap-4 opacity-50"
                            data-section-id="Accessible"
                            data-testid="fixture-ticket-item"
                        >
                            <div>
                                <p
                                    class="font-display text-xl text-ink"
                                    data-testid="section-name"
                                >
                                    Accessible
                                </p>
                                <p
                                    data-testid="quota-left"
                                    class="text-xs text-alert mt-0.5 font-semibold"
                                >
                                    Sold out
                                </p>
                            </div>
                            <div class="text-right">
                                <p
                                    class="font-mono text-lg font-semibold text-pitch"
                                    data-testid="ticket-price"
                                >
                                    USD 1,000
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end">
                        <a
                            id="book-now-btn"
                            class="inline-flex items-center justify-center gap-2 rounded-lg bg-amber px-6 py-3 text-sm font-semibold text-ink hover:bg-amber-dark transition-colors"
                            href="book-a-ticket.html"
                            data-discover="true"
                            >Book tickets</a>
                    </div>
                </section>
            </div>
        </main>
  );
}
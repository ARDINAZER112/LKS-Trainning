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
            <section
                id="booking-form-panel"
                data-state="selecting"
                class="space-y-6"
            >
                <div>
                    <h1 class="font-display text-4xl text-pitch">
                        Select your ticket
                    </h1>
                </div>
                <div
                    class="rounded-card border border-chalkline bg-white p-4 flex items-center justify-between gap-4 text-sm"
                >
                    <div>
                        <p
                            class="font-display text-lg text-ink"
                            data-testid="team"
                        >
                            🇺🇸 United States vs Paraguay 🇵🇾
                        </p>
                        <p class="text-ink/60" data-testid="fixture-meta">
                            Los Angeles Stadium · June 12, 2026 at 06:00 PM
                        </p>
                    </div>
                </div>
                <form
                    id="booking-form"
                    class="rounded-card border border-chalkline bg-white shadow-ticket p-6 sm:p-8 space-y-6"
                    action="booking-details.html"
                >
                    <div>
                        <label
                            for="section"
                            class="block text-sm font-semibold text-ink mb-1.5"
                            >Ticket section</label><select
                            id="section"
                            data-testid="select-ticket"
                            name="section"
                            class="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
                        >
                            <option value="13" data-price="1000">
                                Regular — USD&nbsp;1,000 (67,490 left)
                            </option>
                            <option value="14" data-price="2000">
                                Premium — USD&nbsp;2,000 (2,000 left)
                            </option>
                            <option value="15" data-price="4000">
                                VIP — USD&nbsp;4,000 (500 left)
                            </option>
                            <option value="16" data-price="1000">
                                Accessible — USD&nbsp;1,000 (0 left)
                            </option>
                        </select>
                    </div>
                    <div>
                        <label
                            for="quantity"
                            class="block text-sm font-semibold text-ink mb-1.5"
                            >Number of tickets</label>
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                id="qty-decrease"
                                aria-label="Decrease quantity"
                                class="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors"
                                data-testid="qty-decrease"
                            >
                                −</button><input
                                id="quantity"
                                min="1"
                                class="w-20 text-center rounded-lg border border-chalkline bg-floodlight px-3 py-2.5 text-sm font-mono focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
                                data-testid="quantity"
                                type="number"
                                value="1"
                                name="quantity"
                            /><button
                                type="button"
                                id="qty-increase"
                                aria-label="Increase quantity"
                                class="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors"
                                data-testid="qty-increase"
                            >
                                +
                            </button>
                        </div>
                    </div>
                    <div class="ticket-perforation pt-8 pb-2 space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-ink/70">
                                Subtotal
                            </p>
                            <p
                                class="font-mono font-bold text-pitch"
                                id="subtotal"
                                data-testid="subtotal"
                            >
                                USD&nbsp;1,000
                            </p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-ink/70">
                                Service Fee (5%)
                            </p>
                            <p
                                class="font-mono font-bold text-pitch"
                                id="service-fee"
                                data-testid="service-fee"
                            >
                                USD&nbsp;50
                            </p>
                        </div>
                        <div
                            class="flex items-center justify-between pt-3 mt-3 border-t"
                        >
                            <p class="text-xl font-semibold text-ink/70">
                                Total
                            </p>
                            <p
                                class="font-mono text-2xl font-bold text-pitch"
                                id="total"
                                data-testid="total"
                            >
                                USD&nbsp;1,050
                            </p>
                        </div>
                    </div>
                    <button
                        type="submit"
                        id="booking-submit"
                        data-testid="booking-submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
                    >
                        <span>Confirm booking</span>
                    </button>
                </form>
            </section>
        </main>
  );
}
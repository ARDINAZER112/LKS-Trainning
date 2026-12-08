import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import { api } from "../api";
import { useFetch } from "../hooks/useFetch";
import { ErrorBox, Loading } from "../components/Status.jsx";
import { dateTime, money, num } from "../utils/format.js";
import Twemoji from '../components/Twemoji.jsx';

const FEE_RATE = 0.05;

export default function BookTicket() {
  const { fixtureId } = useParams();
  const navigate = useNavigate();
  const { data, error, loading, reload } = useFetch(`/fixtures/${fixtureId}`);
  const f = data?.fixture;

  const [ticketId, setTicketId] = useState("");
  const [quantity, setQuantity] = useState(1);
  const [busy, setBusy] = useState(false);
  const [submitError, setSubmitError] = useState("");

  useEffect(() => {
    if (f && !ticketId) {
      const first = f.fixture_tickets.find((t) => t.remaining_quota > 0) || f.fixture_tickets[0];
      if (first) setTicketId(String(first.id));
    }
  }, [f, ticketId]);

  const ticket = f?.fixture_tickets.find((t) => String(t.id) === ticketId);
  const qty = Math.max(1, Number(quantity) || 1);
  const subtotal = (ticket?.price || 0) * qty;
  const fee = subtotal * FEE_RATE;
  const total = subtotal + fee;
  const cur = ticket?.currency || "USD";

  const submit = async (e) => {
    e.preventDefault();
    if (!ticket) return;
    setBusy(true);
    setSubmitError("");
    try {
      const res = await api("/bookings", { method: "POST", body: { fixture_ticket_id: ticket.id, quantity: qty } });
      navigate(`/my-bookings/${res.booking.id}`);
    } catch (err) {
      setSubmitError(err.message);
      reload();
    } finally {
      setBusy(false);
    }
  };

  const ctl = "w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors";

  return (
    <section id="booking-form-panel" data-state="selecting" className="space-y-6">
      <h1 className="font-display text-4xl text-pitch">Select your ticket</h1>
      {loading && <Loading />}
      {error && <ErrorBox message={error} retry={reload} />}

      {f && (
        <>
          <div className="rounded-card border border-chalkline bg-white p-4 flex items-center justify-between gap-4 text-sm">
            <div>
              <p className="font-display text-lg text-ink" data-testid="team">{f.home_team.flag} {f.home_team.name} vs {f.away_team.name} {f.away_team.flag}</p>
              <p className="text-ink/60" data-testid="fixture-meta">{f.stadium.name} · {dateTime(f.match_datetime)}</p>
            </div>
          </div>

          {submitError && (
            <div className="rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert" role="alert" data-testid="booking-error">{submitError}</div>
          )}

          <form id="booking-form" onSubmit={submit} className="rounded-card border border-chalkline bg-white shadow-ticket p-6 sm:p-8 space-y-6">
            <div>
              <label htmlFor="section" className="block text-sm font-semibold text-ink mb-1.5">Ticket section</label>
              <select id="section" name="section" data-testid="select-ticket" className={ctl} value={ticketId} onChange={(e) => setTicketId(e.target.value)}>
                {f.fixture_tickets.map((t) => (
                  <option key={t.id} value={t.id} data-price={t.price}>
                    {t.stadium_section.name} — {money(t.price, t.currency)} ({num(t.remaining_quota)} left)
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label htmlFor="quantity" className="block text-sm font-semibold text-ink mb-1.5">Number of tickets</label>
              <div className="flex items-center gap-3">
                <button type="button" id="qty-decrease" aria-label="Decrease quantity" data-testid="qty-decrease"
                  onClick={() => setQuantity(Math.max(1, qty - 1))}
                  className="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors">−</button>
                <input id="quantity" name="quantity" type="number" min="1" data-testid="quantity" value={quantity}
                  onChange={(e) => setQuantity(e.target.value)}
                  className="w-20 text-center rounded-lg border border-chalkline bg-floodlight px-3 py-2.5 text-sm font-mono focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors" />
                <button type="button" id="qty-increase" aria-label="Increase quantity" data-testid="qty-increase"
                  onClick={() => setQuantity(qty + 1)}
                  className="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors">+</button>
              </div>
            </div>

            <div className="ticket-perforation pt-8 pb-2 space-y-3">
              <div className="flex items-center justify-between">
                <p className="text-sm font-semibold text-ink/70">Subtotal</p>
                <p className="font-mono font-bold text-pitch" id="subtotal" data-testid="subtotal">{money(subtotal, cur)}</p>
              </div>
              <div className="flex items-center justify-between">
                <p className="text-sm font-semibold text-ink/70">Service Fee (5%)</p>
                <p className="font-mono font-bold text-pitch" id="service-fee" data-testid="service-fee">{money(fee, cur)}</p>
              </div>
              <div className="flex items-center justify-between pt-3 mt-3 border-t">
                <p className="text-xl font-semibold text-ink/70">Total</p>
                <p className="font-mono text-2xl font-bold text-pitch" id="total" data-testid="total">{money(total, cur)}</p>
              </div>
            </div>

            <button type="submit" id="booking-submit" data-testid="booking-submit" disabled={busy || !ticket}
              className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
              <span>{busy ? "Booking…" : "Confirm booking"}</span>
            </button>
          </form>
        </>
      )}
    </section>
  );
}

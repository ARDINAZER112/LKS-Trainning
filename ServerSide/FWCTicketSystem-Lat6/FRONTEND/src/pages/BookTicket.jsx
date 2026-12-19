import { useEffect, useMemo, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import api, { parseError } from "../api";
import { ErrorBox, Loading } from "../components/States.jsx";
import useFetch from "../utils/useFetch";
import { formatCurrency, formatDateDisplay, formatNumber } from "../utils/format";

const SERVICE_FEE_RATE = 0.05;

export default function BookTicket() {
  const { fixtureId } = useParams();
  const navigate = useNavigate();
  const { data, error, loading, reload } = useFetch(`/api/fixtures/${fixtureId}`);
  const fixture = data?.fixture;

  const [ticketId, setTicketId] = useState("");
  const [quantity, setQuantity] = useState("1");
  const [submitting, setSubmitting] = useState(false);
  const [bookingError, setBookingError] = useState(null);

  // pilih section pertama yang masih tersedia
  useEffect(() => {
    if (fixture && !ticketId) {
      const first = fixture.fixture_tickets.find((t) => t.remaining_quota > 0) || fixture.fixture_tickets[0];
      if (first) setTicketId(String(first.id));
    }
  }, [fixture, ticketId]);

  const ticket = fixture?.fixture_tickets.find((t) => String(t.id) === String(ticketId));
  const qty = Math.max(1, parseInt(quantity, 10) || 1);

  // total dihitung otomatis (server tetap menghitung ulang)
  const { subtotal, fee, total } = useMemo(() => {
    const sub = (ticket?.price || 0) * qty;
    const f = sub * SERVICE_FEE_RATE;
    return { subtotal: sub, fee: f, total: sub + f };
  }, [ticket, qty]);

  const currency = ticket?.currency || "USD";

  const changeQty = (delta) => setQuantity(String(Math.max(1, qty + delta)));

  const onSubmit = async (e) => {
    e.preventDefault();
    if (!ticket) return;
    setSubmitting(true);
    setBookingError(null);
    try {
      const res = await api.post("/api/bookings", { fixture_ticket_id: ticket.id, quantity: qty });
      navigate(`/my-bookings/${res.data.data.booking.id}`); // -> booking detail
    } catch (err) {
      const parsed = parseError(err);
      const first = Object.values(parsed.errors)[0];
      setBookingError(first ? `${parsed.message}: ${first[0]}` : parsed.message);
      reload(); // quota terbaru
    } finally {
      setSubmitting(false);
    }
  };

  if (loading) return <Loading />;
  if (error) return <ErrorBox message={error.message} onRetry={reload} />;
  if (!fixture) return null;

  return (
    <section id="booking-form-panel" data-state="selecting" className="space-y-6">
      <div>
        <h1 className="font-display text-4xl text-pitch">Select your ticket</h1>
      </div>

      <div className="rounded-card border border-chalkline bg-white p-4 flex items-center justify-between gap-4 text-sm">
        <div>
          <p className="font-display text-lg text-ink" data-testid="team">
            {fixture.home_team.flag} {fixture.home_team.name} vs {fixture.away_team.name} {fixture.away_team.flag}
          </p>
          <p className="text-ink/60" data-testid="fixture-meta">
            {fixture.stadium.name} · {formatDateDisplay(fixture.match_datetime)}
          </p>
        </div>
      </div>

      {bookingError && (
        <div
          role="alert"
          data-testid="booking-error"
          className="rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert"
        >
          {bookingError}
        </div>
      )}

      <form
        id="booking-form"
        onSubmit={onSubmit}
        className="rounded-card border border-chalkline bg-white shadow-ticket p-6 sm:p-8 space-y-6"
      >
        <div>
          <label htmlFor="section" className="block text-sm font-semibold text-ink mb-1.5">
            Ticket section
          </label>
          <select
            id="section"
            name="section"
            data-testid="select-ticket"
            value={ticketId}
            onChange={(e) => setTicketId(e.target.value)}
            className="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
          >
            {fixture.fixture_tickets.map((t) => (
              <option key={t.id} value={t.id} data-price={t.price} disabled={t.remaining_quota <= 0}>
                {t.stadium_section.name} — {formatCurrency(t.price, t.currency)} ({formatNumber(t.remaining_quota)} left)
              </option>
            ))}
          </select>
        </div>

        <div>
          <label htmlFor="quantity" className="block text-sm font-semibold text-ink mb-1.5">
            Number of tickets
          </label>
          <div className="flex items-center gap-3">
            <button
              type="button"
              id="qty-decrease"
              aria-label="Decrease quantity"
              className="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors"
              data-testid="qty-decrease"
              onClick={() => changeQty(-1)}
            >
              −
            </button>
            <input
              id="quantity"
              name="quantity"
              type="number"
              min="1"
              className="w-20 text-center rounded-lg border border-chalkline bg-floodlight px-3 py-2.5 text-sm font-mono focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
              data-testid="quantity"
              value={quantity}
              onChange={(e) => setQuantity(e.target.value)}
            />
            <button
              type="button"
              id="qty-increase"
              aria-label="Increase quantity"
              className="h-10 w-10 rounded-lg border border-chalkline text-lg font-semibold text-pitch hover:bg-chalkline/40 transition-colors"
              data-testid="qty-increase"
              onClick={() => changeQty(1)}
            >
              +
            </button>
          </div>
        </div>

        <div className="ticket-perforation pt-8 pb-2 space-y-3">
          <div className="flex items-center justify-between">
            <p className="text-sm font-semibold text-ink/70">Subtotal</p>
            <p className="font-mono font-bold text-pitch" id="subtotal" data-testid="subtotal">
              {formatCurrency(subtotal, currency)}
            </p>
          </div>
          <div className="flex items-center justify-between">
            <p className="text-sm font-semibold text-ink/70">Service Fee (5%)</p>
            <p className="font-mono font-bold text-pitch" id="service-fee" data-testid="service-fee">
              {formatCurrency(fee, currency)}
            </p>
          </div>
          <div className="flex items-center justify-between pt-3 mt-3 border-t">
            <p className="text-xl font-semibold text-ink/70">Total</p>
            <p className="font-mono text-2xl font-bold text-pitch" id="total" data-testid="total">
              {formatCurrency(total, currency)}
            </p>
          </div>
        </div>

        <button
          type="submit"
          id="booking-submit"
          data-testid="booking-submit"
          disabled={submitting || !ticket}
          className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
        >
          <span>{submitting ? "Processing..." : "Confirm booking"}</span>
        </button>
      </form>
    </section>
  );
}

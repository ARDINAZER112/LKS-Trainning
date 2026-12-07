import { useState } from "react";
import { Link, useParams } from "react-router-dom";
import { api } from "../api";
import { useFetch } from "../hooks/useFetch";
import { useCountdown } from "../hooks/useCountdown";
import { ErrorBox, Loading, statusClass } from "../components/Status.jsx";
import { dateTime, jakartaToIso, money, nowJakarta } from "../utils/format.js";

/** Countdown reservasi (hanya dirender saat PENDING). */
function Countdown({ dueAt, onTimeout }) {
  const { minute, second, hour, isExpired } = useCountdown(jakartaToIso(dueAt), { onTimeout });
  return (
    <div className="rounded-lg bg-amber/10 px-4 py-3 text-sm text-amber-dark" data-testid="payment-countdown">
      {isExpired ? "Reservation expired" : "Complete payment within"}{" "}
      <span className="font-mono font-bold">{Number(hour) > 0 ? `${hour}:` : ""}{minute}:{second}</span>
    </div>
  );
}

export default function BookingDetail() {
  const { bookingId } = useParams();
  const { data, error, loading, reload } = useFetch(`/bookings/${bookingId}`);
  const [paying, setPaying] = useState(false);
  const [payError, setPayError] = useState("");
  const b = data?.booking;

  // Payment gateway simulator: memanggil webhook seperti yang dilakukan simulator asli.
  const pay = async () => {
    setPaying(true);
    setPayError("");
    try {
      await api("/webhook/payment/paid", {
        method: "POST",
        body: { booking_reference: b.booking_reference, payment_method: "QR", payment_paid_at: nowJakarta() },
      });
    } catch (e) {
      setPayError(e.message);
    } finally {
      setPaying(false);
      reload();
    }
  };

  const t = b?.fixture_ticket;
  const f = t?.fixture;

  return (
    <section id="booking-confirmation-panel" className="space-y-6">
      <div>
        <Link data-testid="back" to="/my-bookings" className="hover:underline">← My bookings</Link>
      </div>

      {loading && <Loading />}
      {error && <ErrorBox message={error} retry={reload} />}

      {b && (
        <div className="rounded-card border border-chalkline bg-white shadow-ticket overflow-hidden">
          <div className="p-6 sm:p-8">
            <div className="flex items-start justify-between gap-4 mb-6">
              <div>
                <p className="font-display text-2xl text-ink" data-testid="fixture-name">{f.home_team.flag} {f.home_team.name} vs {f.away_team.name} {f.away_team.flag}</p>
                <p className="text-sm text-ink/60 mt-0.5" data-testid="fixture-meta">{f.stadium.name} · {dateTime(f.match_datetime)}</p>
              </div>
              <div className="flex flex-col items-end gap-1.5">
                <span className={`inline-flex items-center rounded-full text-xs font-semibold px-2.5 py-1 ${statusClass(b.payment_status)}`} data-testid="payment-status">{b.payment_status}</span>
              </div>
            </div>

            {b.payment_status === "PENDING" && (
              <div className="mb-6 space-y-3">
                <Countdown dueAt={b.payment_expired_at} onTimeout={reload} />
                <button type="button" onClick={pay} disabled={paying} data-testid="simulate-payment"
                  className="rounded-lg bg-amber px-4 py-2.5 text-sm font-semibold text-ink hover:bg-amber-dark transition-colors disabled:opacity-60">
                  {paying ? "Processing…" : "Pay now (payment simulator)"}
                </button>
                {payError && <p className="text-sm text-alert" role="alert">{payError}</p>}
              </div>
            )}

            <dl className="grid grid-cols-2 gap-y-3 text-sm">
              <dt className="text-ink/50">Booking reference</dt>
              <dd className="text-right font-mono font-semibold" data-testid="booking-reference">{b.booking_reference}</dd>
              <dt className="text-ink/50">Section</dt>
              <dd className="text-right" data-testid="section-name">{t.stadium_section.name}</dd>
              <dt className="text-ink/50">Quantity</dt>
              <dd className="text-right" data-testid="quantity">{b.quantity} {b.quantity === 1 ? "ticket" : "tickets"}</dd>
              <dt className="text-ink/50">Booked on</dt>
              <dd className="text-right" data-testid="booking-date">{dateTime(b.created_at)}</dd>
            </dl>
          </div>

          <div className="ticket-perforation mx-6 sm:mx-8"></div>

          <div className="p-6 sm:p-8 pt-5">
            <div className="flex items-center justify-between mb-3">
              <p className="text-sm font-semibold text-ink/70">Subtotal</p>
              <p className="font-mono font-bold text-pitch" data-testid="subtotal-amount">{money(b.subtotal_amount, b.currency)}</p>
            </div>
            <div className="flex items-center justify-between">
              <p className="text-sm font-semibold text-ink/70">Service Fee (5%)</p>
              <p className="font-mono font-bold text-pitch" data-testid="service-fee">{money(b.service_fee, b.currency)}</p>
            </div>
            <div className="flex items-center justify-between mb-5 mt-4 pt-4 border-t">
              <p className="text-xl font-semibold text-ink/70">Total</p>
              <p className="font-mono text-2xl font-bold text-pitch" data-testid="total-amount">{money(b.total_amount, b.currency)}</p>
            </div>
            <div className="barcode rounded mt-8" aria-hidden="true"></div>
          </div>
        </div>
      )}
    </section>
  );
}

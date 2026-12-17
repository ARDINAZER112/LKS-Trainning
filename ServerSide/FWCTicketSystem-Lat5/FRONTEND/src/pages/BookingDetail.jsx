import { Link, useParams } from "react-router-dom";
import { ErrorBox, Loading, badgeClass } from "../components/States.jsx";
import useFetch from "../utils/useFetch";
import { useCountdown } from "../utils/useCountdown";
import { formatCurrency, formatDateDisplay, toIso } from "../utils/format";

/** Hitung mundur sampai payment_expired_at. Saat habis -> ambil ulang status booking. */
function Countdown({ due, onTimeout }) {
  const { hour, minute, second, isExpired } = useCountdown(due, { onTimeout });
  return (
    <p
      data-testid="payment-countdown"
      className="font-mono text-sm font-semibold text-amber-dark"
      aria-live="polite"
    >
      {isExpired ? "Expired" : `Pay within ${hour}:${minute}:${second}`}
    </p>
  );
}

export default function BookingDetail() {
  const { bookingId } = useParams();
  // selama PENDING, cek status tiap 2 detik supaya perubahan PAID / EXPIRED langsung tampil
  const { data, error, loading, reload } = useFetch(`/api/bookings/${bookingId}`, {
    refreshMs: 2000,
    pollIf: (d) => d?.booking?.payment_status === "PENDING",
  });

  const booking = data?.booking;

  if (loading && !booking) return <Loading />;
  if (error && !booking) return <ErrorBox message={error.message} onRetry={reload} />;
  if (!booking) return null;

  const t = booking.fixture_ticket;
  const f = t.fixture;
  const isPending = booking.payment_status === "PENDING";

  return (
    <section id="booking-confirmation-panel" className="space-y-6">
      <div>
        <Link data-testid="back" className="hover:underline" to="/my-bookings">
          ← My bookings
        </Link>
      </div>

      <div className="rounded-card border border-chalkline bg-white shadow-ticket overflow-hidden">
        <div className="p-6 sm:p-8">
          <div className="flex items-start justify-between gap-4 mb-6">
            <div>
              <p className="font-display text-2xl text-ink" data-testid="fixture-name">
                {f.home_team.flag} {f.home_team.name} vs {f.away_team.name} {f.away_team.flag}
              </p>
              <p className="text-sm text-ink/60 mt-0.5" data-testid="fixture-meta">
                {f.stadium.name} · {formatDateDisplay(f.match_datetime)}
              </p>
            </div>
            <div className="flex flex-col items-end gap-1.5">
              <span className={badgeClass(booking.payment_status)} data-testid="payment-status">
                {booking.payment_status}
              </span>
              {isPending && <Countdown due={toIso(booking.payment_expired_at)} onTimeout={reload} />}
            </div>
          </div>

          <dl className="grid grid-cols-2 gap-y-3 text-sm">
            <dt className="text-ink/50">Booking reference</dt>
            <dd className="text-right font-mono font-semibold" data-testid="booking-reference">
              {booking.booking_reference}
            </dd>
            <dt className="text-ink/50">Section</dt>
            <dd className="text-right" data-testid="section-name">
              {t.stadium_section.name}
            </dd>
            <dt className="text-ink/50">Quantity</dt>
            <dd className="text-right" data-testid="quantity">
              {booking.quantity} tickets
            </dd>
            <dt className="text-ink/50">Booked on</dt>
            <dd className="text-right" data-testid="booking-date">
              {formatDateDisplay(booking.created_at)}
            </dd>
          </dl>
        </div>

        <div className="ticket-perforation mx-6 sm:mx-8"></div>

        <div className="p-6 sm:p-8 pt-5">
          <div className="flex items-center justify-between mb-3">
            <p className="text-sm font-semibold text-ink/70">Subtotal</p>
            <p className="font-mono font-bold text-pitch" data-testid="subtotal-amount">
              {formatCurrency(booking.subtotal_amount, booking.currency)}
            </p>
          </div>
          <div className="flex items-center justify-between">
            <p className="text-sm font-semibold text-ink/70">Service Fee (5%)</p>
            <p className="font-mono font-bold text-pitch" data-testid="service-fee">
              {formatCurrency(booking.service_fee, booking.currency)}
            </p>
          </div>
          <div className="flex items-center justify-between mb-5 mt-4 pt-4 border-t">
            <p className="text-xl font-semibold text-ink/70">Total</p>
            <p className="font-mono text-2xl font-bold text-pitch" data-testid="total-amount">
              {formatCurrency(booking.total_amount, booking.currency)}
            </p>
          </div>
          <div className="barcode rounded mt-8" aria-hidden="true"></div>
        </div>
      </div>
    </section>
  );
}

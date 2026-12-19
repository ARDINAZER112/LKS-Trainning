import { Link } from "react-router-dom";
import { ErrorBox, Loading, badgeClass } from "../components/States.jsx";
import useFetch from "../utils/useFetch";
import { formatCurrency, formatDateDisplay } from "../utils/format";

export default function MyBookings() {
  // refresh otomatis tiap 3 detik -> status terbaru setelah pembayaran / reservasi kedaluwarsa
  const { data, error, loading, reload } = useFetch("/api/bookings", { refreshMs: 3000 });

  return (
    <>
      <div className="mb-8">
        <h1 className="font-display text-4xl text-pitch">My bookings</h1>
      </div>

      {loading && <Loading />}
      {error && !data && <ErrorBox message={error.message} onRetry={reload} />}

      {data && data.bookings.length === 0 && (
        <p data-testid="empty-bookings" className="text-ink/60">
          You have no bookings yet.
        </p>
      )}

      {data && (
        <div id="bookings-list" className="space-y-4">
          {data.bookings.map((b) => {
            const f = b.fixture_ticket.fixture;
            return (
              <Link key={b.id} to={`/my-bookings/${b.id}`} data-testid="booking-item" className="block">
                <article className="booking-card rounded-card border border-chalkline bg-white shadow-ticket overflow-hidden">
                  <div className="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <div>
                      <p className="font-mono text-xs text-ink/50 mb-1" data-testid="booking-reference">
                        {b.booking_reference}
                      </p>
                      <p className="font-display text-xl text-ink" data-testid="fixture-name">
                        {f.home_team.flag} {f.home_team.name} vs {f.away_team.name} {f.away_team.flag}
                      </p>
                      <p className="text-sm text-ink/60 mt-0.5" data-testid="fixture-meta">
                        {f.stadium.name} · {formatDateDisplay(f.match_datetime)}
                      </p>
                    </div>
                    <div className="flex sm:flex-col items-start sm:items-end gap-2 shrink-0">
                      <span className={badgeClass(b.payment_status)} data-testid="booking-status">
                        {b.payment_status}
                      </span>
                    </div>
                  </div>
                  <div className="ticket-perforation mx-5 sm:mx-6"></div>
                  <div className="p-5 sm:p-6 pt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm">
                    <dl className="flex flex-wrap gap-x-8 gap-y-1 text-ink/70">
                      <div className="flex gap-1.5">
                        <dt className="text-ink/45">Section</dt>
                        <dd data-testid="section-name">
                          {b.fixture_ticket.stadium_section.name} × {b.quantity}
                        </dd>
                      </div>
                      <div className="flex gap-1.5">
                        <dt className="text-ink/45">Booked on</dt>
                        <dd data-testid="booking-date">{formatDateDisplay(b.created_at)}</dd>
                      </div>
                    </dl>
                    <p className="font-mono text-lg font-bold text-pitch" data-testid="total-amount">
                      {formatCurrency(b.total_amount, b.currency)}
                    </p>
                  </div>
                </article>
              </Link>
            );
          })}
        </div>
      )}
    </>
  );
}

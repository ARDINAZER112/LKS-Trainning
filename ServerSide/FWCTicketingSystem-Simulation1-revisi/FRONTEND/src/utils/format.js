// Format tampilan sesuai soal:
//  - tanggal : "June 28, 2026 at 12:00 PM"
//  - currency: "USD 1,000"  (code + nbsp + angka)
//  - angka   : "67,490"     (thousands separator)
// Catatan: util bawaan (Media Files) memakai locale id-ID (titik sebagai pemisah ribuan) dan
// format tanggal berbeda, sedangkan template/soal memakai gaya en-US, jadi dibuat versi en-US ini.

const TZ = "Asia/Jakarta";

/**
 * API mengirim 2 jenis waktu:
 *  - "2026-06-11 13:00:00"           -> sudah Asia/Jakarta (tanpa penanda zona)
 *  - "2026-07-21T11:00:39.000000Z"   -> UTC (created_at)
 */
export function parseApiDate(value) {
  if (!value) return null;
  if (value instanceof Date) return value;
  const s = String(value);
  const d = /^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/.test(s)
    ? new Date(s.replace(" ", "T") + "+07:00")
    : new Date(s);
  return Number.isNaN(d.getTime()) ? null : d;
}

/** String ISO yang stabil (untuk useCountdown) dari waktu Jakarta "YYYY-MM-DD HH:mm:ss" */
export function toIso(value) {
  const d = parseApiDate(value);
  return d ? d.toISOString() : null;
}

export function formatDateDisplay(value) {
  const d = parseApiDate(value);
  if (!d) return "-";
  const date = new Intl.DateTimeFormat("en-US", {
    timeZone: TZ,
    year: "numeric",
    month: "long",
    day: "numeric",
  }).format(d);
  const time = new Intl.DateTimeFormat("en-US", {
    timeZone: TZ,
    hour: "2-digit",
    minute: "2-digit",
    hour12: true,
  })
    .format(d)
    .replace(/\u202f/g, " "); // ICU baru memakai narrow-nbsp sebelum AM/PM
  return `${date} at ${time}`;
}

export function formatNumber(value) {
  if (value === null || value === undefined || Number.isNaN(Number(value))) return "-";
  return new Intl.NumberFormat("en-US", { maximumFractionDigits: 0 }).format(Number(value));
}

export function formatCurrency(value, currency = "USD") {
  if (value === null || value === undefined || Number.isNaN(Number(value))) return "-";
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency,
    currencyDisplay: "code",
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
  })
    .format(Number(value))
    .replace(/\u00a0/g, "\u00a0"); // tetap nbsp seperti pada template (USD&nbsp;1,000)
}

import { formatCurrency } from "./currency.js";
import { formatNumber } from "./number.js";

const LOCALE = "en-US";

// Utils bawaan media memakai locale id-ID (bulan "Juli", "USD 1.000").
// Template soal memakai English ("July", "USD 1,000"), jadi locale diganti en-US.
export const money = (value, currency = "USD") => formatCurrency(value, { locale: LOCALE, currency });
export const num = (value) => formatNumber(value, { locale: LOCALE });

/**
 * "June 28, 2026 at 12:00 PM"
 * - "2026-06-11 13:00:00"        -> waktu dinding Asia/Jakarta, ditampilkan apa adanya
 * - "2026-07-21T11:00:39.000Z"   -> UTC, dikonversi ke Asia/Jakarta
 */
export function dateTime(value) {
  if (!value) return "-";
  const hasZone = /Z$|[+-]\d{2}:?\d{2}$/.test(value);
  const d = new Date(hasZone ? value : value.replace(" ", "T") + "Z");
  if (isNaN(d.getTime())) return "-";

  const p = Object.fromEntries(
    new Intl.DateTimeFormat(LOCALE, {
      timeZone: hasZone ? "Asia/Jakarta" : "UTC",
      year: "numeric",
      month: "long",
      day: "numeric",
      hour: "2-digit",
      minute: "2-digit",
      hour12: true,
    })
      .formatToParts(d)
      .map((x) => [x.type, x.value])
  );
  return `${p.month} ${p.day}, ${p.year} at ${p.hour}:${p.minute} ${p.dayPeriod}`;
}

/** "2026-07-21 18:01:09" (Asia/Jakarta) -> ISO dengan offset, aman untuk useCountdown */
export const jakartaToIso = (v) => (v ? v.replace(" ", "T") + "+07:00" : v);

/** waktu sekarang "Y-m-d H:i:s" Asia/Jakarta (untuk simulator pembayaran) */
export function nowJakarta() {
  const p = Object.fromEntries(
    new Intl.DateTimeFormat("en-CA", {
      timeZone: "Asia/Jakarta",
      year: "numeric", month: "2-digit", day: "2-digit",
      hour: "2-digit", minute: "2-digit", second: "2-digit", hourCycle: "h23",
    }).formatToParts(new Date()).map((x) => [x.type, x.value])
  );
  return `${p.year}-${p.month}-${p.day} ${p.hour}:${p.minute}:${p.second}`;
}

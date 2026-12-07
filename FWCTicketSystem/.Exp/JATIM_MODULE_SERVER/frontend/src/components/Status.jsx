export const Loading = () => <p className="text-ink/60" role="status">Loading…</p>;

export function ErrorBox({ message, retry }) {
  return (
    <div className="rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert" role="alert">
      {message}
      {retry && <button type="button" onClick={retry} className="ml-3 underline">Try again</button>}
    </div>
  );
}

/** warna badge menurut status pembayaran */
export const statusClass = (s) =>
  s === "PAID" ? "bg-success/10 text-success"
  : s === "EXPIRED" ? "bg-alert/10 text-alert"
  : "bg-amber/15 text-amber-dark";

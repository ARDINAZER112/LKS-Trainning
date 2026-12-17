export function Loading({ text = "Loading..." }) {
  return (
    <p data-testid="loading" className="text-center text-ink/60 py-10">
      {text}
    </p>
  );
}

export function ErrorBox({ message, onRetry }) {
  return (
    <div
      data-testid="error-state"
      role="alert"
      className="mb-6 rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert"
    >
      {message}
      {onRetry && (
        <button type="button" onClick={onRetry} className="ml-3 underline font-semibold">
          Retry
        </button>
      )}
    </div>
  );
}

const BADGE = {
  PAID: "bg-success/10 text-success",
  PENDING: "bg-amber/15 text-amber-dark",
  EXPIRED: "bg-alert/10 text-alert",
};

export function badgeClass(status) {
  return `inline-flex items-center rounded-full text-xs font-semibold px-2.5 py-1 ${BADGE[status] || BADGE.PENDING}`;
}

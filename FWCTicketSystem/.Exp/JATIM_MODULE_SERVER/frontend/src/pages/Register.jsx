import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import { api } from "../api";

export default function Register() {
  const navigate = useNavigate();
  const [form, setForm] = useState({ name: "", email: "", password: "" });
  const [error, setError] = useState("");
  const [fieldErrors, setFieldErrors] = useState({});
  const [busy, setBusy] = useState(false);

  const set = (k) => (e) => setForm({ ...form, [k]: e.target.value });

  const submit = async (e) => {
    e.preventDefault();
    setBusy(true);
    setError("");
    setFieldErrors({});
    try {
      await api("/register", { method: "POST", body: form });
      navigate("/login"); // sesuai spek: setelah register ke halaman Login
    } catch (err) {
      setError(err.message);
      setFieldErrors(err.errors || {});
    } finally {
      setBusy(false);
    }
  };

  const input = "w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors";
  const Err = ({ id, field }) => fieldErrors[field] ? <p id={id} className="mt-1 text-xs text-alert">{fieldErrors[field][0]}</p> : null;

  return (
    <div className="mx-auto max-w-md">
      <div className="text-center mb-8">
        <h1 className="font-display text-4xl text-pitch">Register</h1>
      </div>

      {error && (
        <div className="mb-6 rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert" role="alert" data-testid="register-error">
          {error}
        </div>
      )}

      <form onSubmit={submit} noValidate className="bg-white border border-chalkline rounded-card shadow-ticket p-6 sm:p-8 space-y-5">
        <div>
          <label htmlFor="name" className="block text-sm font-semibold text-ink mb-1.5">Name</label>
          <input id="name" name="name" type="text" autoComplete="name" placeholder="John Doe" className={input}
            aria-describedby="name-error" data-testid="name" value={form.name} onChange={set("name")} />
          <Err id="name-error" field="name" />
        </div>
        <div>
          <label htmlFor="email" className="block text-sm font-semibold text-ink mb-1.5">Email address</label>
          <input id="email" name="email" type="email" autoComplete="email" placeholder="you@example.com" className={input}
            aria-describedby="email-error" data-testid="email" value={form.email} onChange={set("email")} />
          <Err id="email-error" field="email" />
        </div>
        <div>
          <label htmlFor="password" className="block text-sm font-semibold text-ink mb-1.5">Password</label>
          <input id="password" name="password" type="password" autoComplete="new-password" placeholder="Enter your password" className={input}
            aria-describedby="password-error" data-testid="password" value={form.password} onChange={set("password")} />
          <Err id="password-error" field="password" />
        </div>
        <button type="submit" id="register-submit" data-testid="register-submit" disabled={busy}
          className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light active:bg-pitch transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
          {busy ? "Registering…" : "Register"}
        </button>
      </form>

      <p className="mt-6 text-center text-sm text-ink/60">
        Already have an account?{" "}
        <Link data-testid="nav-to-login" to="/login" className="font-semibold text-pitch hover:text-pitch-light transition-colors">Login</Link>
      </p>
    </div>
  );
}

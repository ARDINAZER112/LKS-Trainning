import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import api, { parseError } from "../api";

export default function Register() {
  const navigate = useNavigate();
  const [form, setForm] = useState({ name: "", email: "", password: "" });
  const [error, setError] = useState(null);
  const [submitting, setSubmitting] = useState(false);

  const onChange = (e) => setForm({ ...form, [e.target.name]: e.target.value });

  const onSubmit = async (e) => {
    e.preventDefault();
    setSubmitting(true);
    setError(null);
    try {
      await api.post("/api/register", form);
      navigate("/login"); // setelah register -> Login
    } catch (err) {
      setError(parseError(err));
    } finally {
      setSubmitting(false);
    }
  };

  const fieldError = (name) =>
    error?.errors?.[name] ? (
      <p id={name + "-error"} className="mt-1 text-xs text-alert">{error.errors[name][0]}</p>
    ) : null;

  return (
    <div className="mx-auto max-w-md">
      <div className="text-center mb-8">
        <h1 className="font-display text-4xl text-pitch">Register</h1>
      </div>

      {error && (
        <div
          id="register-error-banner"
          className="mb-6 rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert"
          role="alert"
          data-testid="register-error"
        >
          {error.message}
        </div>
      )}

      <form
        id="register-form"
        noValidate
        onSubmit={onSubmit}
        className="bg-white border border-chalkline rounded-card shadow-ticket p-6 sm:p-8 space-y-5"
      >
        <div>
          <label htmlFor="name" className="block text-sm font-semibold text-ink mb-1.5">
            Name
          </label>
          <input
            id="name"
            name="name"
            type="text"
            autoComplete="name"
            placeholder="John Doe"
            className="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
            aria-describedby="name-error"
            data-testid="name"
            value={form.name}
            onChange={onChange}
          />
          {fieldError("name")}
        </div>

        <div>
          <label htmlFor="email" className="block text-sm font-semibold text-ink mb-1.5">
            Email address
          </label>
          <input
            id="email"
            name="email"
            type="email"
            autoComplete="email"
            placeholder="you@example.com"
            className="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
            aria-describedby="email-error"
            data-testid="email"
            value={form.email}
            onChange={onChange}
          />
          {fieldError("email")}
        </div>

        <div>
          <div className="flex items-center justify-between mb-1.5">
            <label htmlFor="password" className="block text-sm font-semibold text-ink">
              Password
            </label>
          </div>
          <input
            id="password"
            name="password"
            type="password"
            autoComplete="new-password"
            placeholder="Enter your password"
            className="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
            aria-describedby="password-error"
            data-testid="password"
            value={form.password}
            onChange={onChange}
          />
          {fieldError("password")}
        </div>

        <button
          type="submit"
          id="register-submit"
          data-testid="register-submit"
          disabled={submitting}
          className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light active:bg-pitch transition-colors disabled:opacity-60 disabled:cursor-not-allowed"
        >
          {submitting ? "Registering..." : "Register"}
        </button>
      </form>

      <p className="mt-6 text-center text-sm text-ink/60">
        Already have an account?{" "}
        <Link
          data-testid="nav-to-login"
          className="font-semibold text-pitch hover:text-pitch-light transition-colors"
          to="/login"
        >
          Login
        </Link>
      </p>
    </div>
  );
}

// src/pages/Login.jsx
import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';
import useDocumentTitle from '../hooks/useDocumentTitle';
import Register from './register';

export default function Login() {
  useDocumentTitle('Login');
  const { login } = useAuth();
  const navigate = useNavigate();

  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [errors, setErrors] = useState({});       
  const [loading, setLoading] = useState(false);

  async function handleSubmit(e) {
    e.preventDefault();
    setLoading(true);
    setErrors({});

    const res = await login(email, password);
    setLoading(false);

    if (res.ok) return navigate('/');

    if (res.status === 422) setErrors(res.data.errors ?? {});         
    else setErrors({ general: [res.data.message ?? 'Login failed'] });
  }

  return (
        <main class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10">
            <div class="mx-auto max-w-md">
                <div class="text-center mb-8">
                    <h1 class="font-display text-4xl text-pitch">
                        Log in to FWC26
                    </h1>
                </div>

                <div id="login-error-banner" class="mb-6 rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert" role="alert" data-testid="login-error">
                    Email or password incorrect
                </div>

                <form id="login-form" class="bg-white border border-chalkline rounded-card shadow-ticket p-6 sm:p-8 space-y-5" action="fixture-list.html">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Email address</label>
                        <input id="email" autocomplete="email" placeholder="you@example.com" class="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors" aria-describedby="email-error" data-testid="email" type="email" value="" name="email"/> 
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-semibold text-ink">Password</label>
                        </div>
                        <input id="password" autocomplete="current-password" placeholder="Enter your password" class="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors" aria-describedby="password-error" data-testid="password" type="password" value="" name="password"/> 
                    </div>
                    <button type="submit" id="login-submit" data-testid="login-submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light active:bg-pitch transition-colors disabled:opacity-60 disabled:cursor-not-allowed">Log in</button>
                </form>
                <p class="mt-6 text-center text-sm text-ink/60">
                    New to FWC26?
                <a data-testid="nav-to-register" class="font-semibold text-pitch hover:text-pitch-light transition-colors" href={Register}>Create an account</a>
                </p>
            </div>
        </main>
  );
}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Login — NusantaFest 2026</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
    body { background: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .login-box { background: #ffffff; width: 100%; max-width: 400px; padding: 32px; border-radius: 14px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
    h1 { font-size: 22px; color: #0f172a; margin-bottom: 6px; }
    p.sub { font-size: 13px; color: #64748b; margin-bottom: 22px; }
    .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
    .form-group { margin-bottom: 16px; }
    label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
    input { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; }
    button { width: 100%; padding: 11px; background: #1e3a8a; color: #ffffff; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 6px; }
    button:hover { background: #1d4ed8; }
  </style>
</head>
<body>
  <div class="login-box">
    <h1>NusantaFest 2026</h1>
    <p class="sub">Administrator Control Panel — Sign In</p>

    @if ($errors->any())
        <div class="alert-error" id="error-message">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/login">
      @csrf
      <div class="form-group">
        <label for="email">Email Administrator</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@nusantafest.id" required />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required />
      </div>
      <button type="submit" id="btn-login">Masuk ke Dashboard</button>
    </form>
  </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard — NusantaFest 2026 Admin</title>
  <link rel="stylesheet" href="{{ asset('admin.css') }}" />
</head>
<body>
  <aside class="sidebar">
    <div>
      <div class="brand">NUSANTAFEST 2026</div>
      <nav class="nav-links">
        <a href="/dashboard" class="active">Dashboard</a>
        <a href="/concerts">Concerts</a>
        <a href="/venues">Venues</a>
        <a href="/artists">Artists</a>
      </nav>
    </div>
    <form method="POST" action="/logout">
        @csrf
      <button type="submit" class="btn-logout">Logout</button>
    </form>
  </aside>

  <main class="main-content">
    <div class="page-header">
      <h1>Dashboard Ringkasan Festival</h1>
      <p>Statistik penjualan tiket dan sisa kuota terkini</p>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="label">Total Paid Tickets</div>
        <div class="value" id="stat-paid-tickets">{{ $paidTickets }}</div>
      </div>
      <div class="stat-card">
        <div class="label">Total Remaining Quota</div>
        <div class="value" id="stat-remaining-quota">{{ $remainingQuota }}</div>
      </div>
      <div class="stat-card">
        <div class="label">Total Revenue (Paid)</div>
        <div class="value" id="stat-total-revenue">Rp {{ $totalRevenue }}</div>
      </div>
    </div>
  </main>
</body>
</html>

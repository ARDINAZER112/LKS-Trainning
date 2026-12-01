<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Concerts — NusantaFest 2026 Admin</title>
  <link rel="stylesheet" href="{{ asset('admin.css') }}" />
</head>
<body>
  <aside class="sidebar">
    <div>
      <div class="brand">NUSANTAFEST 2026</div>
      <nav class="nav-links">
        <a href="/dashboard">Dashboard</a>
        <a href="/concerts" class="active">Concerts</a>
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
      <h1>Jadwal Konser (Concerts)</h1>
      <p>Diurutkan berdasarkan waktu pelaksanaan paling awal (ASC)</p>
    </div>

    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>Day / Stage</th>
            <th>Lineup</th>
            <th>Venue</th>
            <th>Date &amp; Time</th>
            <th>Status</th>
            <th>Ticket Quotas</th>
          </tr>
        </thead>
        <tbody id="concerts-table-body">
            @foreach ( $concerts as $c)
            <tr>
                <td>{{ $c->stage_label }}</td>
                <td><strong>{{ $c->main_name }}</strong> &amp; {{ $c->opening_name }}</td>
                <td>{{ $c->venue_name }}</td>
                <td>{{ $c->date_label }}</td>
                <td><span class="badge">{{ $c->status }}</span></td>
                <td>{{ $c->quota_label }}</td>
          </tr>
            @endforeach
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>

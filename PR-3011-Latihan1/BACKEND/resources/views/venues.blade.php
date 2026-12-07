<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Venues — NusantaFest 2026 Admin</title>
  <link rel="stylesheet" href="{{ asset('admin.css') }}" />
</head>
<body>
  <aside class="sidebar">
    <div>
      <div class="brand">NUSANTAFEST 2026</div>
      <nav class="nav-links">
        <a href="/dashboard">Dashboard</a>
        <a href="/concerts">Concerts</a>
        <a href="/venues" class="active">Venues</a>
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
      <h1>Daftar Venue &amp; Kategori Area</h1>
      <p>Diurutkan berdasarkan nama venue secara alfabetis (ASC)</p>
    </div>

    <div class="table-card">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>City</th>
            <th>Capacity</th>
            <th>Sections</th>
          </tr>
        </thead>
        <tbody id="venues-table-body">
            @foreach ( $venues as $v )
           <tr>
            <td><strong>{{ $v->name }}</strong></td>
            <td>{{ $v->city }}</td>
            <td>{{$v->capacity_label}}</td>
            <td>
              <ul class="section-list">
                @foreach ($v->sections as $s )
                <li>{{ $s }}</li>
                @endforeach
              </ul>
            </td>
          </tr>
            @endforeach
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>

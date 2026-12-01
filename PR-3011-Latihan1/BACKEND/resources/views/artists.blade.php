<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Artists — NusantaFest 2026 Admin</title>
  <link rel="stylesheet" href="{{ asset('admin.css') }}" />
</head>
<body>
  <aside class="sidebar">
    <div>
      <div class="brand">NUSANTAFEST 2026</div>
      <nav class="nav-links">
        <a href="/dashboard">Dashboard</a>
        <a href="/concerts">Concerts</a>
        <a href="/venues">Venues</a>
        <a href="/artists" class="active">Artists</a>
      </nav>
    </div>
    <form method="POST" action="/logout">
        @csrf
      <button type="submit" class="btn-logout">Logout</button>
    </form>
  </aside>

  <main class="main-content">
    <div class="page-header-row">
        <div class="page-header">
        <h1>Daftar Penampil (Artists)</h1>
        <p>Seluruh musisi dan penampil yang berpartisipasi pada NusantaFest 2026</p>
        </div>
        <a href="/artists/create" class="btn btn-primary">+ Add Artist</a>
    </div>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="artists-grid" id="artists-grid">
        @foreach ($artists as $a )
        <div class="artist-card">
        <img src="{{ $a->photo_url }}" alt="{{ $a->name }}" />
        <h3>{{ $a->name }}</h3>
        <p style="font-size:13px;color:#64748b;">{{ $a->genre }}</p>
        <span class="code">{{ $a->code }}</span>

        <div class="card-actions">
            <a href="/artists/{{ $a->id }}/edit" class="btn btn-secondary">Edit</a>
            <form method="POST" action="/artists/{{ $a->id }}" onsubmit="return confirm('Delete this artists ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
      </div>
        @endforeach
    </div>
  </main>
</body>
</html>

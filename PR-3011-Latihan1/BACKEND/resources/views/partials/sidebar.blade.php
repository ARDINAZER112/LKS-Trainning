<aside class="sidebar">
    <div>
        <div class="brand">NUSANTAFEST 2026</div>
        <nav class="nav-links">
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="/concerts" class="{{ request()->is('concerts*') ? 'active' : '' }}">Concerts</a>
            <a href="/venues" class="{{ request()->is('venues*') ? 'active' : '' }}">Venues</a>
            <a href="/artists" class="{{ request()->is('artists*') ? 'active' : '' }}">Artists</a>
        </nav>
    </div>
    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="btn-logout">Logout</button>
    </form>
</aside>
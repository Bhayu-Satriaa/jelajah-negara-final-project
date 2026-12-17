<nav class="nav">
    <a href="{{ route('dashboard') }}" class="brand">Jelajah<span>Negara</span></a>

    @auth
        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('daftar.index') }}" class="{{ request()->routeIs('daftar.*') ? 'active' : '' }}">Daftar</a>
            <a href="{{ route('negara.cari') }}" class="{{ request()->routeIs('negara.cari', 'negara.simpan') ? 'active' : '' }}">Cari Negara</a>
            <a href="{{ route('negara.index') }}" class="{{ request()->routeIs('negara.index', 'negara.edit', 'negara.update') ? 'active' : '' }}">Tersimpan</a>
            <a href="{{ route('kunjungan.index') }}" class="{{ request()->routeIs('kunjungan.*') ? 'active' : '' }}">Kunjungan</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.pengguna') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Pengguna</a>
            @endif
        </div>

        <div class="nav-user">
            <span>{{ auth()->user()->name }} · {{ auth()->user()->role }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="link-button">Logout</button>
            </form>
        </div>
    @endauth

    @guest
        <div class="nav-links">
            <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
            <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Register</a>
        </div>
    @endguest
</nav>

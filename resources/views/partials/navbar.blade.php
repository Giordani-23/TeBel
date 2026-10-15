<header class="site-header">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo TeBel">
            <span>TeBel</span>
        </a>

        <button type="button" class="nav-burger" id="nav-burger"
                aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="site-nav" hidden>
            <span class="material-symbols-outlined">menu</span>
        </button>

        <nav class="nav" id="site-nav" aria-label="Menu utama">
            <a href="{{ route('home') }}"    class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
            <a href="{{ route('about') }}"   class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">About</a>
            <a href="{{ route('riwayat') }}" class="nav-link {{ request()->routeIs('riwayat') ? 'is-active' : '' }}">Riwayat Belajar</a>
        </nav>

        <div class="header-actions">
            @auth
                {{-- PNG halaman auth menampilkan tombol Mulai Belajar + avatar tamu di header --}}
                <a href="{{ route('sesi.aturan') }}" class="btn btn-primary btn-sm">Mulai Belajar</a>
                <div class="avatar-wrap">
                    <button type="button" class="avatar-btn" data-dropdown-toggle
                            aria-haspopup="true" aria-expanded="false" aria-label="Buka menu akun">
                        <span class="avatar">{{ strtoupper(substr(auth()->user()->nickname ?: auth()->user()->name, 0, 1)) }}</span>
                    </button>
                    <div class="dropdown" data-dropdown>
                        <p class="dropdown-name">{{ auth()->user()->nickname ?: auth()->user()->name }}</p>
                        <p class="dropdown-email">{{ auth()->user()->email }}</p>
                        <hr>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-logout">
                                <span class="material-symbols-outlined">logout</span>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                @if (request()->routeIs('login', 'register'))
                    {{-- Sesuai PNG: di halaman auth, tamu melihat tombol Mulai Belajar + avatar "G" --}}
                    <a href="{{ route('sesi.aturan') }}" class="btn btn-primary btn-sm">Mulai Belajar</a>
                    <span class="avatar">G</span>
                @else
                    <span class="guest-pill"><span class="avatar">G</span>Guest</span>
                    <a href="{{ route('login') }}" class="btn btn-primary">Masuk</a>
                @endif
            @endauth
        </div>
    </div>
</header>

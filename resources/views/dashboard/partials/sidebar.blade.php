<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">🌱</div>
        <div>
            <h2>AgroLoka</h2>
            <small>Panel Pengelolaan Guru</small>
        </div>
    </div>

    <div class="profile">
        <div class="avatar">
            {{ strtoupper(substr($guru->name, 0, 1)) }}
        </div>
        <div>
            <strong>{{ $guru->name }}</strong>
            <small>Administrator Guru</small>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="menu">
        <a href="{{ route('guru.dashboard') }}"
           class="{{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">📊</span>
            Dashboard Guru
        </a>

        <a href="{{ route('guru.siswa') }}"
           class="{{ request()->routeIs('guru.siswa') ? 'active' : '' }}">
            <span class="menu-icon">👥</span>
            Data Siswa
        </a>

        <a href="{{ route('guru.soal.index') }}">
            <span class="menu-icon">📋</span>
            Pengelolaan Kuis
        </a>

        <a href="{{ route('guru.hasil') }}"
           class="{{ request()->routeIs('guru.hasil') ? 'active' : '' }}">
            <span class="menu-icon">📈</span>
            Hasil Belajar
        </a>
    </nav>

    <div class="menu-label">AKUN</div>

    <div class="logout">
        <form action="{{ route('keluar') }}" method="POST">
            @csrf
            <button type="submit">🚪 Keluar dari Akun</button>
        </form>
    </div>
</aside>
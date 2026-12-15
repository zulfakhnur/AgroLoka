<style>
    .sidebar {
        position: absolute;
        top: 0;
        left: 0;
        width: 270px;
        height: var(--sidebar-document-height, 100vh);
        min-height: 100vh;
        box-sizing: border-box;
        background: #244b32;
        color: white;
        padding: 24px 17px;
        overflow-y: visible;
        overflow-x: hidden;
        z-index: 1000;
        font-family: 'Nunito', sans-serif;
    }

    .sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #66836a;
        border-radius: 10px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 5px 10px 25px;
        border-bottom: 1px solid rgba(255,255,255,.15);
        margin-bottom: 22px;
    }

    .brand-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8dcb9;
        color: #244b32;
        border-radius: 13px;
        font-size: 23px;
        flex-shrink: 0;
    }

    .brand h2 {
        margin: 0;
        font-size: 21px;
        font-weight: 900;
    }

    .brand small {
        display: block;
        font-size: 11px;
        color: #d3dfd1;
        margin-top: 3px;
    }

    .profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border-radius: 13px;
        background: rgba(255,255,255,.09);
        margin-bottom: 25px;
        min-width: 0;
    }

    .avatar {
        width: 40px;
        height: 40px;
        min-width: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e8dcb9;
        color: #244b32;
        font-size: 18px;
        font-weight: 900;
    }

    .profile strong {
        display: block;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .profile small {
        display: block;
        color: #cbd9c9;
        font-size: 11px;
        margin-top: 3px;
    }

    .menu-label {
        color: #b8cbb6;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 1.4px;
        padding: 0 11px;
        margin: 20px 0 9px;
    }

    .menu {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .menu a {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 13px;
        border-radius: 11px;
        color: #e5eee3;
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        transition: .2s;
    }

    .menu a:hover,
    .menu a.active {
        background: #e7edda;
        color: #244b32;
    }

    .menu-icon {
        width: 23px;
        min-width: 23px;
        text-align: center;
        font-size: 17px;
    }

    .logout {
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid rgba(255,255,255,.15);
    }

    .logout form {
        margin: 0;
    }

    .logout button {
        width: 100%;
        border: none;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 13px;
        border-radius: 11px;
        background: transparent;
        color: #f0d9d0;
        font-family: inherit;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        text-align: left;
    }

    .logout button:hover {
        background: rgba(255,255,255,.1);
    }

    .sidebar-toggle {
        display: none;
    }

    .sidebar-overlay {
        display: none;
    }

    @media (max-width: 900px) {
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            height: 100vh;
            min-height: 100vh;
            overflow-y: auto;
            transform: translateX(-100%);
            transition: transform .3s ease;
            z-index: 1002;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sidebar-toggle {
            display: flex;
            position: fixed;
            top: 15px;
            left: 15px;
            width: 45px;
            height: 45px;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            background: #244b32;
            color: white;
            font-size: 25px;
            cursor: pointer;
            z-index: 1001;
            box-shadow: 0 3px 10px rgba(0,0,0,.2);
        }

        .sidebar-overlay {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.45);
            opacity: 0;
            visibility: hidden;
            transition: .3s ease;
            z-index: 1001;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }
    }

    @media (max-width: 480px) {
        .sidebar {
            width: 250px;
            padding: 20px 14px;
        }
    }
</style>

<button type="button" class="sidebar-toggle"
        id="sidebarGuruToggle"
        aria-label="Buka menu"
        aria-expanded="false">
    ☰
</button>

<div class="sidebar-overlay" id="sidebarGuruOverlay"></div>

<aside class="sidebar" id="sidebarGuru">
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

        <a href="{{ route('guru.soal.index') }}"
           class="{{ request()->routeIs('guru.soal.*') ? 'active' : '' }}">
            <span class="menu-icon">📋</span>
            Kelola Soal Latihan
        </a>

        <a href="{{ route('guru.soal-evaluasi.index') }}"
           class="{{ request()->routeIs('guru.soal-evaluasi.*') ? 'active' : '' }}">
            <span class="menu-icon">🧪</span>
            Kelola Soal Evaluasi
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

<script>
(function () {
    const sidebar = document.getElementById('sidebarGuru');
    const toggle = document.getElementById('sidebarGuruToggle');
    const overlay = document.getElementById('sidebarGuruOverlay');

    if (!sidebar || !toggle || !overlay) return;

    function bukaSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('show');
        toggle.setAttribute('aria-expanded', 'true');
        toggle.innerHTML = '✕';
    }

    function tutupSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.innerHTML = '☰';
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('open')) {
            tutupSidebar();
        } else {
            bukaSidebar();
        }
    });

    overlay.addEventListener('click', tutupSidebar);

    sidebar.querySelectorAll('.menu a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 900) {
                tutupSidebar();
            }
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 900) {
            tutupSidebar();
        }
    });
})();
</script>

@php
    $user = auth()->user();
    $isGuru = $user && $user->role === 'guru';

    $menuSiswa = [
        [
            'judul' => 'Dashboard',
            'icon' => '🏡',
            'route' => 'dashboard',
            'terkunci' => false
        ],
        [
            'judul' => 'Materi Pembelajaran',
            'icon' => '📚',
            'route' => 'materi.index',
            'terkunci' => false
        ],
        [
            'judul' => 'Simulasi Bedah Tanah',
            'icon' => '🌱',
            'terkunci' => true
        ],
        [
            'judul' => 'Simulasi Sanitasi Lahan',
            'icon' => '🧹',
            'terkunci' => true
        ],
        [
            'judul' => 'Simulasi Bentuk Lahan',
            'icon' => '🚜',
            'terkunci' => true
        ],
        [
            'judul' => 'Simulasi Cek Lahan',
            'icon' => '🔍',
            'terkunci' => true
        ],
        [
            'judul' => 'Simulasi Rencana Jalur',
            'icon' => '📐',
            'terkunci' => true
        ],
        [
            'judul' => 'Kuis Latihan',
            'icon' => '📝',
            'terkunci' => true
        ],
    ];

    $menuGuru = [
        [
            'judul' => 'Dashboard Guru',
            'icon' => '🏡',
            'route' => 'guru.dashboard',
            'terkunci' => false
        ],
    ];

    $menuAktif = $isGuru ? $menuGuru : $menuSiswa;
@endphp

<style>
    .agroloka-sidebar,
    .agroloka-sidebar * {
        box-sizing: border-box;
    }

    .agroloka-sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: 270px;
        height: 100vh;
        background: #244b32;
        color: #fff;
        padding: 25px 18px;
        display: flex;
        flex-direction: column;
        z-index: 1000;
        overflow-y: auto;
        box-shadow: 5px 0 20px rgba(0,0,0,.08);
        transition: transform .3s ease;
        font-family: 'Nunito', sans-serif;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 5px 10px 25px;
        border-bottom: 1px solid rgba(255,255,255,.15);
    }

    .sidebar-brand-icon {
        width: 45px;
        height: 45px;
        display: grid;
        place-items: center;
        background: #e8c88c;
        color: #244b32;
        border-radius: 14px;
        font-size: 25px;
        flex-shrink: 0;
    }

    .sidebar-brand h2 {
        font-size: 23px;
        font-weight: 900;
        letter-spacing: .5px;
        margin: 0;
    }

    .sidebar-brand h2 span {
        color: #e8c88c;
    }

    .sidebar-subtitle {
        font-size: 11px;
        color: #c9d8c6;
        margin-top: 3px;
        letter-spacing: 1px;
    }

    .sidebar-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(255,255,255,.09);
        border-radius: 14px;
        padding: 14px 12px;
        margin: 22px 0;
    }

    .sidebar-avatar {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #e8c88c;
        color: #244b32;
        font-size: 22px;
    }

    .sidebar-profile-info {
        min-width: 0;
    }

    .sidebar-profile-info strong {
        display: block;
        font-size: 14px;
        color: #fff;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .sidebar-profile-info span {
        display: block;
        font-size: 11px;
        color: #d5e0d1;
        margin-top: 3px;
    }

    .sidebar-section-title {
        color: #b7cbb5;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 1.5px;
        padding: 0 12px;
        margin: 10px 0 12px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .sidebar-menu a,
    .sidebar-menu .sidebar-disabled {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 13px;
        border-radius: 11px;
        color: #e5eee2;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .sidebar-menu a:hover {
        background: rgba(255,255,255,.12);
        color: #fff;
        transform: translateX(3px);
    }

    .sidebar-menu a.active {
        background: #e8c88c;
        color: #244b32;
        box-shadow: 0 5px 12px rgba(0,0,0,.12);
    }

    .sidebar-menu .menu-icon {
        width: 23px;
        text-align: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .sidebar-menu .sidebar-disabled {
        opacity: .55;
        cursor: not-allowed;
        user-select: none;
        background: rgba(255,255,255,.035);
    }

    .sidebar-lock {
        margin-left: auto;
        font-size: 13px;
        flex-shrink: 0;
    }

    .sidebar-footer {
        margin-top: auto;
        padding-top: 20px;
        border-top: 1px solid rgba(255,255,255,.15);
    }

    .sidebar-logout {
        width: 100%;
        border: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border-radius: 11px;
        background: #f1dfc0;
        color: #244b32;
        font-family: inherit;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
        transition: .2s;
    }

    .sidebar-logout:hover {
        background: #fff;
        transform: translateY(-2px);
    }

    .sidebar-overlay {
        display: none;
    }

    .sidebar-toggle {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1002;
        width: 43px;
        height: 43px;
        border: 0;
        border-radius: 10px;
        background: #244b32;
        color: #fff;
        font-size: 22px;
        cursor: pointer;
    }

    @media(max-width: 900px) {
        .agroloka-sidebar {
            transform: translateX(-100%);
        }

        .agroloka-sidebar.sidebar-open {
            transform: translateX(0);
        }

        .sidebar-toggle {
            display: block;
        }

        .sidebar-overlay.sidebar-overlay-active {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 999;
        }
    }
</style>

<button
    type="button"
    class="sidebar-toggle"
    id="sidebarToggle"
    aria-label="Buka menu"
>
    ☰
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="agroloka-sidebar" id="agrolokaSidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">🌾</div>

        <div>
            <h2>Agro<span>Loka</span></h2>
            <div class="sidebar-subtitle">MEDIA PEMBELAJARAN</div>
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="sidebar-avatar">
            {{ $isGuru ? '👨‍🏫' : '🧑‍🌾' }}
        </div>

        <div class="sidebar-profile-info">
            <strong>{{ $user->name ?? 'Pengguna AgroLoka' }}</strong>
            <span>{{ $isGuru ? 'Guru / Pengelola' : 'Siswa / Peserta Belajar' }}</span>
        </div>
    </div>

    <div class="sidebar-section-title">MENU UTAMA</div>

    <nav class="sidebar-menu">
        @foreach ($menuAktif as $menu)

            @if (!empty($menu['terkunci']))
                <div
                    class="sidebar-disabled"
                    title="Selesaikan materi terlebih dahulu"
                    aria-disabled="true"
                >
                    <span class="menu-icon">{{ $menu['icon'] }}</span>
                    <span>{{ $menu['judul'] }}</span>
                    <span class="sidebar-lock">🔒</span>
                </div>

            @elseif (Route::has($menu['route']))
                <a
                    href="{{ route($menu['route']) }}"
                    class="{{ request()->routeIs($menu['route']) ? 'active' : '' }}"
                >
                    <span class="menu-icon">{{ $menu['icon'] }}</span>
                    <span>{{ $menu['judul'] }}</span>
                </a>
            @endif

        @endforeach
    </nav>

    @if ($isGuru)
        <div class="sidebar-section-title" style="margin-top:25px">
            PENGELOLAAN
        </div>

        <nav class="sidebar-menu">
            <div class="sidebar-disabled">
                <span class="menu-icon">📚</span>
                <span>Kelola Materi</span>
                <span class="sidebar-lock">🔒</span>
            </div>

            <div class="sidebar-disabled">
                <span class="menu-icon">🎬</span>
                <span>Kelola Video</span>
                <span class="sidebar-lock">🔒</span>
            </div>

            <div class="sidebar-disabled">
                <span class="menu-icon">📝</span>
                <span>Kelola Soal Kuis</span>
                <span class="sidebar-lock">🔒</span>
            </div>

            <div class="sidebar-disabled">
                <span class="menu-icon">👥</span>
                <span>Data Siswa</span>
                <span class="sidebar-lock">🔒</span>
            </div>

            <div class="sidebar-disabled">
                <span class="menu-icon">📊</span>
                <span>Hasil Belajar</span>
                <span class="sidebar-lock">🔒</span>
            </div>
        </nav>
    @endif

    <div class="sidebar-footer">
        <form action="{{ route('keluar') }}" method="POST">
            @csrf

            <button type="submit" class="sidebar-logout">
                <span class="menu-icon">🚪</span>
                <span>Keluar dari Akun</span>
            </button>
        </form>
    </div>

</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('agrolokaSidebar');
        const toggle = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');

        if (!sidebar || !toggle || !overlay) {
            return;
        }

        function closeSidebar() {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('sidebar-overlay-active');
        }

        toggle.addEventListener('click', function () {
            if (sidebar.classList.contains('sidebar-open')) {
                closeSidebar();
            } else {
                sidebar.classList.add('sidebar-open');
                overlay.classList.add('sidebar-overlay-active');
            }
        });

        overlay.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 900) {
                    closeSidebar();
                }
            });
        });
    });
</script>

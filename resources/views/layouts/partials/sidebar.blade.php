@php
    $user = auth()->user();
    $isGuru = $user && $user->role === 'guru';

    $daftarMateri = [
        [
            'nomor' => '01',
            'judul' => 'Materi 1',
            'slug' => 'pengenalan-pengolahan-tanah',
            'simulasi' => 'simulasi.bedah-tanah',
            'kuis' => '01',
        ],
        [
            'nomor' => '02',
            'judul' => 'Materi 2',
            'slug' => 'sanitasi-dan-syarat-lahan',
            'simulasi' => 'simulasi.bersihkan-lahan',
            'kuis' => '02',
        ],
        [
            'nomor' => '03',
            'judul' => 'Materi 3',
            'slug' => 'sistem-pengolahan-lahan',
            'simulasi' => 'simulasi.bentuk-lahan',
            'kuis' => '03',
        ],
        [
            'nomor' => '04',
            'judul' => 'Materi 4',
            'slug' => 'syarat-dan-alat-pengolahan-mekanis',
            'simulasi' => 'simulasi.cek-lahan',
            'kuis' => '04',
        ],
        [
            'nomor' => '05',
            'judul' => 'Materi 5',
            'slug' => 'pola-pengolahan-tanah',
            'simulasi' => 'simulasi.rencana-jalur',
            'kuis' => '05',
        ],
    ];

    $slugAktif = request()->route('slug');

    if (!$slugAktif) {
        foreach ($daftarMateri as $materi) {
            if (
                request()->routeIs($materi['simulasi']) ||
                request()->routeIs('agroloka.soal') ||
                request()->routeIs('agroloka.soal.mulai')
            ) {
                if (
                    request()->route('nomor') &&
                    request()->route('nomor') == $materi['kuis']
                ) {
                    $slugAktif = $materi['slug'];
                }

                if (request()->routeIs($materi['simulasi'])) {
                    $slugAktif = $materi['slug'];
                }
            }
        }
    }

    $materiTerpilih = collect($daftarMateri)->firstWhere('slug', $slugAktif);

    $guruAktif = $isGuru && request()->routeIs('guru.*');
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
        padding: 24px 17px;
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
        padding: 5px 10px 22px;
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
    }

    .sidebar-brand h2 {
        font-size: 23px;
        font-weight: 900;
        margin: 0;
    }

    .sidebar-brand h2 span {
        color: #e8c88c;
    }

    .sidebar-subtitle {
        font-size: 10px;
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
        padding: 13px 12px;
        margin: 20px 0;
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
        font-size: 13px;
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
        margin: 8px 0 12px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .sidebar-link,
    .materi-toggle {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 13px;
        border: 0;
        border-radius: 11px;
        color: #e5eee2;
        background: transparent;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 800;
        text-align: left;
        cursor: pointer;
        transition: .2s ease;
    }

    .sidebar-link:hover,
    .materi-toggle:hover {
        background: rgba(255,255,255,.12);
        color: #fff;
    }

    .sidebar-link.active,
    .materi-toggle.active {
        background: #e8c88c;
        color: #244b32;
    }

    .sidebar-icon {
        width: 23px;
        text-align: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .materi-toggle .panah {
        margin-left: auto;
        transition: transform .2s ease;
    }

    .materi-toggle.open .panah {
        transform: rotate(180deg);
    }

    .materi-submenu {
        display: none;
        margin: 4px 0 8px 15px;
        padding: 5px 0 5px 13px;
        border-left: 1px solid rgba(255,255,255,.25);
        flex-direction: column;
        gap: 4px;
    }

    .materi-submenu.open {
        display: flex;
    }

    .materi-submenu a,
    .materi-submenu .submenu-locked {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 11px;
        border-radius: 9px;
        color: #e5eee2;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .materi-submenu a:hover {
        background: rgba(255,255,255,.12);
    }

    .materi-submenu a.active {
        background: rgba(232,200,140,.2);
        color: #ffe0a7;
    }

    .submenu-locked {
        opacity: .45;
        cursor: not-allowed;
    }

    .submenu-lock {
        margin-left: auto;
        font-size: 12px;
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
    }

    .sidebar-logout:hover {
        background: #fff;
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

    .sidebar-overlay {
        display: none;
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

<button type="button" class="sidebar-toggle" id="sidebarToggle">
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

        @if($isGuru)

            <a href="{{ route('guru.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('guru.*') ? 'active' : '' }}">
                <span class="sidebar-icon">🏡</span>
                <span>Dashboard Guru</span>
            </a>

        @else

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="sidebar-icon">🏡</span>
                <span>Dashboard</span>
            </a>

            @foreach($daftarMateri as $materi)

                @php
                    $sedangAktif = $slugAktif === $materi['slug'];
                    $submenuId = 'submenu-' . $materi['nomor'];
                @endphp

                <div class="materi-group">

                    <button
                        type="button"
                        class="materi-toggle {{ $sedangAktif ? 'active open' : '' }}"
                        data-submenu="{{ $submenuId }}"
                        aria-expanded="{{ $sedangAktif ? 'true' : 'false' }}"
                    >
                        <span class="sidebar-icon">📖</span>
                        <span>{{ $materi['judul'] }}</span>
                        <span class="panah">⌄</span>
                    </button>

                    <div
                        class="materi-submenu {{ $sedangAktif ? 'open' : '' }}"
                        id="{{ $submenuId }}"
                    >
                        <a
                            href="{{ route('materi.show', $materi['slug']) }}"
                            class="{{ request()->routeIs('materi.show') && $slugAktif === $materi['slug'] ? 'active' : '' }}"
                        >
                            📚 <span>Isi Materi</span>
                        </a>

                        <a href="{{ route('materi.show', $materi['slug']) }}#video">
                            🎬 <span>Video</span>
                        </a>

                        <a
                            href="{{ route($materi['simulasi']) }}"
                            class="tautan-simulasi"
                            data-slug="{{ $materi['slug'] }}"
                            style="display:none"
                        >
                            🧩 <span>Simulasi</span>
                        </a>

                        <div
                            class="submenu-locked kunci-simulasi"
                            data-slug="{{ $materi['slug'] }}"
                        >
                            🧩 <span>Simulasi</span>
                            <span class="submenu-lock">🔒</span>
                        </div>

                        <a
                            href="{{ route('agroloka.soal.mulai', $materi['kuis']) }}"
                            class="tautan-kuis"
                            data-slug="{{ $materi['slug'] }}"
                            style="display:none"
                        >
                            📝 <span>Kuis</span>
                        </a>

                        <div
                            class="submenu-locked kunci-kuis"
                            data-slug="{{ $materi['slug'] }}"
                        >
                            📝 <span>Kuis</span>
                            <span class="submenu-lock">🔒</span>
                        </div>
                    </div>
                </div>

            @endforeach

        @endif

    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('keluar') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-logout">
                <span class="sidebar-icon">🚪</span>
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

    document.querySelectorAll('.materi-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            const submenu = document.getElementById(button.dataset.submenu);
            const sedangTerbuka = submenu.classList.contains('open');

            document.querySelectorAll('.materi-submenu').forEach(function (item) {
                item.classList.remove('open');
            });

            document.querySelectorAll('.materi-toggle').forEach(function (item) {
                item.classList.remove('open');
                item.setAttribute('aria-expanded', 'false');
            });

            if (!sedangTerbuka) {
                submenu.classList.add('open');
                button.classList.add('open');
                button.setAttribute('aria-expanded', 'true');
            }
        });
    });

    function perbaruiKunci() {
        document.querySelectorAll('.materi-submenu').forEach(function (submenu) {
            const slug = submenu.querySelector('[data-slug]')?.dataset.slug;

            if (!slug) return;

            const videoSelesai = localStorage.getItem('agroloka_video_' + slug) === '1';
            const simulasiSelesai = localStorage.getItem('agroloka_simulasi_' + slug) === '1';

            const linkSimulasi = submenu.querySelector('.tautan-simulasi');
            const kunciSimulasi = submenu.querySelector('.kunci-simulasi');
            const linkKuis = submenu.querySelector('.tautan-kuis');
            const kunciKuis = submenu.querySelector('.kunci-kuis');

            if (videoSelesai) {
                linkSimulasi.style.display = 'flex';
                kunciSimulasi.style.display = 'none';
            } else {
                linkSimulasi.style.display = 'none';
                kunciSimulasi.style.display = 'flex';
            }

            if (simulasiSelesai) {
                linkKuis.style.display = 'flex';
                kunciKuis.style.display = 'none';
            } else {
                linkKuis.style.display = 'none';
                kunciKuis.style.display = 'flex';
            }
        });
    }

    perbaruiKunci();

    window.addEventListener('storage', perbaruiKunci);
    window.addEventListener('agroloka-progres-berubah', perbaruiKunci);

    if (toggle && sidebar && overlay) {
        function tutupSidebar() {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('sidebar-overlay-active');
        }

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('sidebar-overlay-active');
        });

        overlay.addEventListener('click', tutupSidebar);

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 900) {
                    tutupSidebar();
                }
            });
        });
    }
});
</script>

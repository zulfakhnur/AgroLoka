@php
    $user = auth()->user();
    $isGuru = $user && $user->role === 'guru';

    $daftarBab = [
        [
            'nomor' => 1,
            'judul' => 'Materi 1',
            'slug' => 'pengenalan-pengolahan-tanah',
            'simulasi' => 'simulasi.bedah-tanah',
        ],
        [
            'nomor' => 2,
            'judul' => 'Materi 2',
            'slug' => 'sanitasi-dan-syarat-lahan',
            'simulasi' => 'simulasi.bersihkan-lahan',
        ],
        [
            'nomor' => 3,
            'judul' => 'Materi 3',
            'slug' => 'sistem-pengolahan-lahan',
            'simulasi' => 'simulasi.bentuk-lahan',
        ],
        [
            'nomor' => 4,
            'judul' => 'Materi 4',
            'slug' => 'syarat-dan-alat-pengolahan-mekanis',
            'simulasi' => 'simulasi.cek-lahan',
        ],
        [
            'nomor' => 5,
            'judul' => 'Materi 5',
            'slug' => 'pola-pengolahan-tanah',
            'simulasi' => 'simulasi.rencana-jalur',
        ],
    ];

    $semuaProgres = $user
        ? \App\Models\ProgresPembelajaran::where('user_id', $user->id)
            ->get()
            ->keyBy('materi_slug')
        : collect();

    $slugAktif = request()->route('slug');

    foreach ($daftarBab as $bab) {
        if (request()->routeIs($bab['simulasi'])) {
            $slugAktif = $bab['slug'];
        }
    }

    if (request()->routeIs('agroloka.soal.mulai')) {
        $nomorKuis = (int) request()->route('nomor');

        foreach ($daftarBab as $bab) {
            if ($bab['nomor'] === $nomorKuis) {
                $slugAktif = $bab['slug'];
            }
        }
    }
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
        gap: 10px;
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
    }

    .sidebar-menu a.active {
        background: #e8c88c;
        color: #244b32;
    }

    .menu-icon {
        width: 23px;
        text-align: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .sidebar-submenu {
        margin: 5px 0 12px 18px;
        padding-left: 13px;
        border-left: 2px solid rgba(232,200,140,.55);
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .sidebar-submenu a,
    .sidebar-submenu .sidebar-disabled {
        padding: 10px 11px;
        font-size: 12px;
        color: #d5e0d1;
        border-radius: 8px;
    }

    .sidebar-submenu a:hover {
        background: rgba(255,255,255,.1);
    }

    .sidebar-submenu a.active {
        color: #244b32;
        background: #e8c88c;
    }

    .sidebar-submenu .menu-icon {
        font-size: 14px;
        width: 20px;
    }

    .sidebar-disabled {
        opacity: .48;
        cursor: not-allowed;
        user-select: none;
        background: rgba(255,255,255,.035);
    }

    .sidebar-lock {
        margin-left: auto;
        font-size: 12px;
    }

    .sidebar-done {
        margin-left: auto;
        color: #b8e6a5;
        font-size: 13px;
        font-weight: 900;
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

<button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka menu">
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

    @if($isGuru)

        <div class="sidebar-section-title">MENU GURU</div>

        <nav class="sidebar-menu">
            @if(\Illuminate\Support\Facades\Route::has('guru.dashboard'))
                <a href="{{ route('guru.dashboard') }}"
                   class="{{ request()->routeIs('guru.*') ? 'active' : '' }}">
                    <span class="menu-icon">🏡</span>
                    <span>Dashboard Guru</span>
                </a>
            @endif
        </nav>

    @else

        <div class="sidebar-section-title">MENU UTAMA</div>

        <nav class="sidebar-menu">

            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">🏡</span>
                <span>Dashboard</span>
            </a>

            @foreach($daftarBab as $bab)

                @php
                    $progresBab = $semuaProgres->get($bab['slug']);

                    $materiTerbuka = true;
                    $videoTerbuka = (bool) ($progresBab?->materi_selesai);
                    $simulasiTerbuka = (bool) (
                        $progresBab?->materi_selesai &&
                        $progresBab?->video_selesai
                    );
                    $kuisTerbuka = (bool) (
                        $progresBab?->materi_selesai &&
                        $progresBab?->video_selesai &&
                        $progresBab?->simulasi_selesai
                    );

                    $babAktif = $slugAktif === $bab['slug'];

                    $routeKuis = 'agroloka.soal.mulai';
                    $nomorKuis = str_pad($bab['nomor'], 2, '0', STR_PAD_LEFT);
                @endphp

                <a href="{{ route('materi.show', $bab['slug']) }}"
                   class="{{ $babAktif ? 'active' : '' }}">
                    <span class="menu-icon">📖</span>
                    <span>{{ $bab['judul'] }}</span>
                    @if($progresBab?->kuis_selesai)
                        <span class="sidebar-done">✓</span>
                    @endif
                </a>

                @if($babAktif)

                    <div class="sidebar-submenu">

                        <a href="{{ route('materi.show', $bab['slug']) }}#materi">
                            <span class="menu-icon">📚</span>
                            <span>Materi</span>
                            @if($progresBab?->materi_selesai)
                                <span class="sidebar-done">✓</span>
                            @endif
                        </a>

                        @if($videoTerbuka)
                            <a href="{{ route('materi.show', $bab['slug']) }}#video">
                                <span class="menu-icon">🎬</span>
                                <span>Video</span>
                                @if($progresBab?->video_selesai)
                                    <span class="sidebar-done">✓</span>
                                @endif
                            </a>
                        @else
                            <div class="sidebar-disabled">
                                <span class="menu-icon">🎬</span>
                                <span>Video</span>
                                <span class="sidebar-lock">🔒</span>
                            </div>
                        @endif

                        @if($simulasiTerbuka && \Illuminate\Support\Facades\Route::has($bab['simulasi']))
                            <a href="{{ route($bab['simulasi']) }}">
                                <span class="menu-icon">🚜</span>
                                <span>Simulasi</span>
                                @if($progresBab?->simulasi_selesai)
                                    <span class="sidebar-done">✓</span>
                                @endif
                            </a>
                        @else
                            <div class="sidebar-disabled">
                                <span class="menu-icon">🚜</span>
                                <span>Simulasi</span>
                                <span class="sidebar-lock">🔒</span>
                            </div>
                        @endif

                        @if($kuisTerbuka && \Illuminate\Support\Facades\Route::has($routeKuis))
                            <a href="{{ route($routeKuis, $nomorKuis) }}">
                                <span class="menu-icon">📝</span>
                                <span>Kuis Latihan</span>
                                @if($progresBab?->kuis_selesai)
                                    <span class="sidebar-done">✓</span>
                                @endif
                            </a>
                        @else
                            <div class="sidebar-disabled">
                                <span class="menu-icon">📝</span>
                                <span>Kuis Latihan</span>
                                <span class="sidebar-lock">🔒</span>
                            </div>
                        @endif

                    </div>

                @endif

            @endforeach

            @if(\Illuminate\Support\Facades\Route::has('evaluasi.index'))
                <a href="{{ route('evaluasi.index') }}"
                   class="{{ request()->routeIs('evaluasi.*') ? 'active' : '' }}">
                    <span class="menu-icon">🎯</span>
                    <span>Evaluasi</span>
                </a>
            @endif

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

        if (!sidebar || !toggle || !overlay) return;

        function closeSidebar() {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('sidebar-overlay-active');
        }

        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('sidebar-overlay-active');
        });

        overlay.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 900) closeSidebar();
            });
        });
    });
</script>

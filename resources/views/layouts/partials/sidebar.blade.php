
@php
    $user = auth()->user();

    $halamanTanpaSidebar =
        request()->routeIs('agroloka.soal.*') ||
        request()->routeIs('evaluasi.*') ||
        request()->is('soal-latihan') ||
        request()->is('soal-latihan/*') ||
        request()->is('kuis') ||
        request()->is('kuis/*') ||
        request()->is('evaluasi') ||
        request()->is('evaluasi/*');

    $daftarBab = [
        [
            'nomor' => '01',
            'judul' => 'Pengenalan Pengolahan Tanah',
            'slug' => 'pengenalan-pengolahan-tanah',
            'simulasi' => 'simulasi.bedah-tanah',
        ],
        [
            'nomor' => '02',
            'judul' => 'Sanitasi dan Syarat Lahan',
            'slug' => 'sanitasi-dan-syarat-lahan',
            'simulasi' => 'simulasi.bersihkan-lahan',
        ],
        [
            'nomor' => '03',
            'judul' => 'Sistem Pengolahan Lahan',
            'slug' => 'sistem-pengolahan-lahan',
            'simulasi' => 'simulasi.bentuk-lahan',
        ],
        [
            'nomor' => '04',
            'judul' => 'Syarat dan Alat Pengolahan Mekanis',
            'slug' => 'syarat-dan-alat-pengolahan-mekanis',
            'simulasi' => 'simulasi.cek-lahan',
        ],
        [
            'nomor' => '05',
            'judul' => 'Pola Pengolahan Tanah',
            'slug' => 'pola-pengolahan-tanah',
            'simulasi' => 'simulasi.pola-pengolahan',
        ],
    ];

    $progresSemua = $user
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

    $nomorKuisAktif = request()->route('nomor');

    if (request()->routeIs('agroloka.soal.*') && $nomorKuisAktif) {
        $nomorKuisAktif = str_pad($nomorKuisAktif, 2, '0', STR_PAD_LEFT);

        foreach ($daftarBab as $bab) {
            if ($bab['nomor'] === $nomorKuisAktif) {
                $slugAktif = $bab['slug'];
            }
        }
    }

    $evaluasiTerbuka = collect($daftarBab)->every(function ($bab) use ($progresSemua) {
        $progres = $progresSemua->get($bab['slug']);

        return $progres
            && (bool) $progres->materi_selesai
            && (bool) $progres->video_selesai
            && (bool) $progres->simulasi_selesai
            && (bool) $progres->kuis_selesai;
    });
@endphp

@if(!$halamanTanpaSidebar && $user)

<style>
    .agro-sidebar {
        position: absolute;
        top: 0;
        left: 0;
        width: 270px;
        height: var(--agro-document-height, 100vh);
        min-height: 100vh;
        box-sizing: border-box;
        background: #244b32;
        color: white;
        z-index: 1000;
        overflow-y: visible;
        padding: 24px 17px;
        transition: transform .3s ease;
        font-family: 'Nunito', sans-serif;
    }

    .agro-sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .agro-sidebar::-webkit-scrollbar-thumb {
        background: #66836a;
        border-radius: 10px;
    }

    .agro-sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 5px 10px 25px;
        border-bottom: 1px solid rgba(255,255,255,.15);
        margin-bottom: 22px;
    }

    .agro-sidebar-logo {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8dcb9;
        color: #244b32;
        border-radius: 13px;
        font-size: 23px;
    }

    .agro-sidebar-brand h2 {
        margin: 0;
        font-size: 21px;
        font-weight: 900;
    }

    .agro-sidebar-brand span {
        display: block;
        font-size: 11px;
        color: #d3dfd1;
        margin-top: 2px;
    }

    .agro-sidebar-user {
        padding: 13px;
        border-radius: 13px;
        background: rgba(255,255,255,.09);
        margin-bottom: 22px;
    }

    .agro-sidebar-user small {
        display: block;
        color: #cbd9c9;
        font-size: 11px;
        margin-bottom: 4px;
    }

    .agro-sidebar-user strong {
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .agro-sidebar-label {
        color: #b8cbb6;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: 1.4px;
        padding: 0 11px;
        margin: 18px 0 9px;
    }

    .agro-sidebar-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 13px;
        border-radius: 11px;
        color: #e5eee3;
        text-decoration: none;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
        transition: .2s;
    }

    .agro-sidebar-link:hover,
    .agro-sidebar-link.active {
        background: #e7edda;
        color: #244b32;
    }

    .agro-sidebar-link.locked {
        opacity: .55;
        cursor: not-allowed;
    }

    .agro-sidebar-link.locked:hover {
        background: transparent;
        color: #e5eee3;
    }

    .side-icon {
        width: 23px;
        text-align: center;
        font-size: 17px;
    }

    .agro-bab {
        margin-bottom: 7px;
    }

    .agro-bab-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        color: #e5eee3;
        text-decoration: none;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 800;
        transition: .2s;
    }

    .agro-bab-link:hover,
    .agro-bab-link.active {
        background: #e7edda;
        color: #244b32;
    }

    .agro-bab-number {
        width: 29px;
        height: 29px;
        min-width: 29px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: rgba(255,255,255,.14);
        border-radius: 8px;
        font-size: 11px;
    }

    .agro-bab-link.active .agro-bab-number {
        background: #c8d9bd;
        color: #244b32;
    }

    .agro-bab-title {
        flex: 1;
        line-height: 1.4;
    }

    .agro-submenu {
        margin: 5px 0 10px 28px;
        padding-left: 12px;
        border-left: 1px solid rgba(255,255,255,.25);
    }

    .agro-submenu a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 10px;
        color: #d5e2d2;
        text-decoration: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        margin: 3px 0;
    }

    .agro-submenu a:hover,
    .agro-submenu a.active {
        color: white;
        background: rgba(255,255,255,.12);
    }

    .agro-submenu a.locked {
        opacity: .4;
        cursor: not-allowed;
        pointer-events: none;
    }

    .stage-check {
        color: #b9e5a9;
        font-size: 12px;
    }

    .agro-sidebar-bottom {
        margin-top: 25px;
        padding-top: 15px;
        border-top: 1px solid rgba(255,255,255,.15);
    }

    .agro-logout {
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

    .agro-logout:hover {
        background: rgba(255,255,255,.1);
    }

    .agro-mobile-header,
    .agro-sidebar-overlay {
        display: none;
    }

    @media(max-width: 900px) {
        .agro-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 270px;
            height: 100vh;
            min-height: 100vh;
            overflow-y: auto;
            transform: translateX(-100%);
        }

        .agro-sidebar.open {
            transform: translateX(0);
        }

        .agro-mobile-header {
            display: flex;
            position: sticky;
            top: 0;
            z-index: 900;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: #244b32;
            color: white;
        }

        .agro-mobile-header button {
            border: none;
            background: transparent;
            color: white;
            font-size: 25px;
            cursor: pointer;
        }

        .agro-sidebar-overlay.show {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 999;
            background: rgba(0,0,0,.45);
        }
    }
</style>

<div class="agro-mobile-header">
    <button type="button" onclick="agroToggleSidebar()">☰</button>
    <strong>🌱 AgroLoka</strong>
</div>

<div class="agro-sidebar-overlay" id="agroSidebarOverlay" onclick="agroToggleSidebar()"></div>

<aside class="agro-sidebar" id="agroSidebar">

    <div class="agro-sidebar-brand">
        <div class="agro-sidebar-logo">🌱</div>
        <div>
            <h2>AgroLoka</h2>
            <span>Media Pembelajaran Pertanian</span>
        </div>
    </div>

    <div class="agro-sidebar-user">
        <small>Selamat datang,</small>
        <strong>{{ $user->name }}</strong>
    </div>

    <div class="agro-sidebar-label">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}"
       class="agro-sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="side-icon">🏠</span>
        Dashboard
    </a>

    <div class="agro-sidebar-label">PEMBELAJARAN</div>

    @foreach($daftarBab as $bab)
        @php
            $progresBab = $progresSemua->get($bab['slug']);

            $babAktif = $slugAktif === $bab['slug'];

            $materiSelesai = $progresBab && (bool) $progresBab->materi_selesai;
            $videoSelesai = $progresBab && (bool) $progresBab->video_selesai;
            $simulasiSelesai = $progresBab && (bool) $progresBab->simulasi_selesai;
            $kuisSelesai = $progresBab && (bool) $progresBab->kuis_selesai;

            $videoTerbuka = (bool) $materiSelesai;
            $simulasiTerbuka = $videoTerbuka && (bool) $videoSelesai;
            $latihanTerbuka = $simulasiTerbuka && (bool) $simulasiSelesai;
        @endphp

        <div class="agro-bab">

            <a href="{{ route('materi.show', $bab['slug']) }}"
               class="agro-bab-link {{ $babAktif ? 'active' : '' }}">

                <span class="agro-bab-number">{{ $bab['nomor'] }}</span>
                <span class="agro-bab-title">{{ $bab['judul'] }}</span>
                <span>{{ $babAktif ? '▼' : '›' }}</span>
            </a>

            @if($babAktif)
                <div class="agro-submenu">

                    <a href="{{ route('materi.show', $bab['slug']) }}#materi">
                        <span>📖 Materi</span>
                        @if($materiSelesai)
                            <span class="stage-check">✓</span>
                        @endif
                    </a>

                    @if($videoTerbuka)
                        <a href="{{ route('materi.show', $bab['slug']) }}#video">
                            <span>🎬 Video</span>
                            @if($videoSelesai)
                                <span class="stage-check">✓</span>
                            @endif
                        </a>
                    @else
                        <a href="javascript:void(0)" class="locked" aria-disabled="true" title="Selesaikan materi terlebih dahulu">
                            <span>🔒 Video</span>
                        </a>
                    @endif

                    @if($simulasiTerbuka && \Illuminate\Support\Facades\Route::has($bab['simulasi']))
                        <a href="{{ route($bab['simulasi']) }}">
                            <span>🚜 Simulasi</span>
                            @if($simulasiSelesai)
                                <span class="stage-check">✓</span>
                            @endif
                        </a>
                    @else
                        <a href="javascript:void(0)" class="locked" aria-disabled="true" title="Selesaikan materi dan video terlebih dahulu">
                            <span>🔒 Simulasi</span>
                        </a>
                    @endif

                    @if($latihanTerbuka)
                        <a href="{{ route('agroloka.soal.mulai', $bab['nomor']) }}">
                            <span>✏️ Latihan</span>
                            @if($kuisSelesai)
                                <span class="stage-check">✓</span>
                            @endif
                        </a>
                    @else
                        <a href="javascript:void(0)" class="locked" aria-disabled="true" title="Selesaikan materi, video, dan simulasi terlebih dahulu">
                            <span>🔒 Latihan</span>
                        </a>
                    @endif

                </div>
            @endif

        </div>
    @endforeach

    <div class="agro-sidebar-label">LAINNYA</div>

    @if($evaluasiTerbuka)
        <a href="{{ route('evaluasi.index') }}"
           class="agro-sidebar-link {{ request()->routeIs('evaluasi.*') ? 'active' : '' }}">
            <span class="side-icon">📊</span>
            Evaluasi
        </a>
    @else
        <a href="javascript:void(0)"
           class="agro-sidebar-link locked"
           aria-disabled="true"
           title="Selesaikan materi, video, simulasi, dan latihan pada kelima bab terlebih dahulu">
            <span class="side-icon">🔒</span>
            Evaluasi
        </a>
    @endif

    <div class="agro-sidebar-bottom">
        <form action="{{ route('keluar') }}" method="POST">
            @csrf
            <button type="submit" class="agro-logout">
                <span class="side-icon">🚪</span>
                Keluar
            </button>
        </form>
    </div>

</aside>

<script>
    function agroToggleSidebar() {
        const sidebar = document.getElementById('agroSidebar');
        const overlay = document.getElementById('agroSidebarOverlay');

        if (!sidebar || !overlay) return;

        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    }

    function agroAturTinggiSidebar() {
        const sidebar = document.getElementById('agroSidebar');

        if (!sidebar || window.innerWidth <= 900) return;

        const tinggiDokumen = Math.max(
            document.body.scrollHeight,
            document.documentElement.scrollHeight,
            document.body.offsetHeight,
            document.documentElement.offsetHeight
        );

        sidebar.style.setProperty(
            '--agro-document-height',
            tinggiDokumen + 'px'
        );
    }

    document.addEventListener('DOMContentLoaded', function () {
        agroAturTinggiSidebar();

        window.addEventListener('resize', agroAturTinggiSidebar);
        window.addEventListener('load', agroAturTinggiSidebar);

        if ('ResizeObserver' in window) {
            const pengamat = new ResizeObserver(function () {
                agroAturTinggiSidebar();
            });

            pengamat.observe(document.body);
        }

        setTimeout(agroAturTinggiSidebar, 300);
        setTimeout(agroAturTinggiSidebar, 1000);
    });
</script>

@endif

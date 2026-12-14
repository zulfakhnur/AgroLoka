<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi 4: Cek Lahan Sebelum Traktor Masuk | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">

    <style>
        body {
            margin-left: 280px;
        }

        @media (max-width: 900px) {
            body {
                margin-left: 0;
            }
        }

        .grid-lahan { grid-template-columns: 1.6fr 1fr; align-items: start; }
        .tahap[hidden] { display: none; }
        .card + .card { margin-top: 14px; }

        /* Langkah di bagian atas */
        .langkah { display: flex; flex-wrap: wrap; gap: 8px; }
        .langkah .chip { color: #5d6b5f; }
        .langkah .chip.aktif { background: var(--hijau); border-color: var(--hijau); color: #fff; font-weight: 700; }
        .langkah .chip.sudah { background: var(--hijau-muda); border-color: var(--ok); color: var(--teks); }

        /* Kotak gambar */
        .kotak {
            position: relative;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 12px;
            background: var(--hijau-muda);
        }

        .kotak > img.dasar { display: block; width: 100%; height: 100%; object-fit: cover; }
        .kotak .cadangan { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 4rem; }

        .kosong {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            text-align: center;
            font-size: .95rem;
            color: #5d6b5f;
        }

        .kosong span { display: block; font-size: 3.6rem; }

        /* Tahap 1: bingkai lahan yang diukur */
        .bingkai { position: absolute; top: 0; bottom: 0; width: 50%; border: 4px solid; }
        .bingkai[hidden] { display: none; }
        .bingkai.kiri { left: 0; }
        .bingkai.kanan { right: 0; }
        .bingkai b { position: absolute; top: 8px; left: 8px; padding: 2px 10px; border-radius: 999px; color: #fff; font-size: .8rem; }
        .bingkai.merah { border-color: var(--bad); }
        .bingkai.merah b { background: var(--bad); }
        .bingkai.hijau { border-color: var(--ok); }
        .bingkai.hijau b { background: var(--ok); }

        .angka-ukur { margin: 12px 0 4px; font-size: 1.5rem; font-weight: 700; }

        /* Tahap 2: titik pembersihan, tambalan, dan lahan bersih */
        .titik-bersih {
            position: absolute;
            transform: translate(-50%, -50%);
            width: 44px;
            height: 44px;
            padding: 0;
            border: 3px solid #fff;
            border-radius: 50%;
            background: rgba(198, 90, 58, .92);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .4s, transform .2s;
        }

        .titik-bersih:hover { transform: translate(-50%, -50%) scale(1.1); }
        .titik-bersih[aria-pressed="true"] { background: var(--warn); transform: translate(-50%, -50%) scale(1.15); }
        .titik-bersih.selesai { opacity: 0; pointer-events: none; }

        .tambalan { position: absolute; height: auto; pointer-events: none; animation: muncul .5s; }
        .lahan-bersih { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity 1s; pointer-events: none; }
        .lahan-bersih.tampak { opacity: 1; }

        @keyframes muncul { from { opacity: 0; } to { opacity: 1; } }

        .progres { display: flex; align-items: center; margin-top: 10px; font-size: .88rem; }
        .progres-batang { flex: 1; height: 10px; margin-left: 12px; background: var(--hijau-muda); border-radius: 8px; overflow: hidden; }
        .progres-batang div { height: 100%; width: 0; background: var(--ok); transition: width .5s; }

        .daftar-alat { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 8px; }

        .alat {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 8px;
            border: 2px solid var(--hijau-muda);
            border-radius: 10px;
            background: #fff;
            font: inherit;
            font-size: .85rem;
            color: var(--teks);
            cursor: pointer;
        }

        .alat img { width: 56px; height: 56px; object-fit: contain; }
        .alat .cadangan { font-size: 2rem; line-height: 56px; }
        .alat:hover:not([disabled]) { border-color: var(--hijau); }
        .alat[disabled] { cursor: default; }
        .alat.salah { border-color: var(--bad); opacity: .55; }
        .alat.benar { border-color: var(--ok); background: var(--hijau-muda); }

        .jenis { display: inline-block; margin: 2px 0 8px; padding: 2px 10px; border-radius: 999px; background: var(--ok); color: #fff; font-size: .78rem; font-weight: 700; }
        .jenis.keras { background: var(--cokelat); }

        /* Tombol, pilihan, dan umpan balik (sama dengan Simulasi 3) */
        .pilihan { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-top: 10px; }
        .opsi { padding: 10px; border: 2px solid var(--hijau-muda); border-radius: 12px; background: #fff; font: inherit; font-size: .88rem; color: var(--teks); text-align: left; cursor: pointer; }
        .opsi:hover:not([disabled]) { border-color: var(--hijau); }
        .opsi.aktif { border-color: var(--ok); background: var(--hijau-muda); }
        .opsi.salah { border-color: var(--bad); opacity: .6; }
        .opsi[disabled] { cursor: default; }
        .opsi img { display: block; width: 100%; aspect-ratio: 16 / 9; object-fit: cover; border-radius: 8px; margin-bottom: 6px; }
        .opsi .cadangan { display: block; font-size: 2.6rem; text-align: center; }

        .umpan { margin-top: 10px; padding: 10px; border-radius: 10px; font-size: .9rem; }
        .umpan.ok { background: #E3F0E1; border-left: 5px solid var(--ok); }
        .umpan.warn { background: #FBEFD9; border-left: 5px solid var(--warn); }
        .umpan.salah { background: #F8E6DF; border-left: 5px solid var(--bad); }
        .umpan:empty { display: none; }

        .tombol { display: inline-block; margin-top: 12px; padding: 11px 22px; border: 0; border-radius: 10px; background: var(--hijau); color: #fff; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
        .tombol.kedua { background: var(--cokelat); font-weight: 400; }
        .tombol[hidden] { display: none; }
        .tombol[disabled] { opacity: .5; cursor: default; }

        .kosong-teks { color: #5d6b5f; font-size: .9rem; }
        .ringkasan { width: 100%; border-collapse: collapse; font-size: .9rem; }
        .ringkasan td { padding: 8px; border-bottom: 1px solid var(--hijau-muda); }
        .ringkasan td:first-child { width: 35%; font-weight: 700; }

        @media (max-width: 900px) {
            .grid-lahan { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
@include('layouts.partials.sidebar')

<div class="wrap">

    <header class="misi">
        <div>
            <b>🚜 Simulasi 4: Cek Lahan Sebelum Traktor Masuk</b>
            <p>Periksa lahan, bersihkan, uji tanah, lalu pilih alat pengolahan tanah yang tepat.</p>
            <a href="{{ route('materi.show', 'syarat-dan-alat-pengolahan-mekanis') }}" style="color:#fff">← Kembali ke materi</a>
        </div>
    </header>

    <details class="card tujuan" open style="margin-top:14px">
        <summary>Tujuan Simulasi</summary>
        <p>Membantu kamu memahami pemeriksaan lahan yang perlu dilakukan sebelum traktor masuk, dan memilih alat pengolahan tanah dengan urutan yang benar.</p>

        <h3>Setelah simulasi ini, kamu dapat:</h3>
        <ol>
            <li>Menentukan apakah lahan aman dilalui traktor berdasarkan kemiringannya.</li>
            <li>Memilih alat yang tepat untuk menyingkirkan semak, tunggul, ranting, dan ilalang.</li>
            <li>Menilai kondisi tanah dengan uji gulung, lalu memutuskan olah kering, olah basah, atau menunggu.</li>
            <li>Menyebutkan urutan alat pengolahan tanah: bajak (primer), lalu garu (sekunder).</li>
        </ol>

        <h3>Cara menggunakan</h3>
        <p>Kerjakan empat tahap secara berurutan. Baca gambar dan penjelasan, lalu pilih tindakan yang paling tepat.</p>
    </details>

    <section class="card" style="margin-top:14px">
        <div class="langkah" id="langkah"></div>
    </section>

    <main class="grid grid-lahan tahap" id="t1">
        <section class="card">
            <h2>Lahan yang akan diolah</h2>
            <div class="kotak" id="gambarT1"></div>
        </section>

        <section class="card" aria-live="polite">
            <h2>📐 1. Ukur kemiringan lahan</h2>
            <p style="font-size:.9rem;margin:0">Traktor sebaiknya tidak dipakai pada lahan dengan kemiringan lebih dari 30°. Ukur dulu kemiringan lahan ini sebelum traktor masuk.</p>
            <button class="tombol" id="ukur">📐 Ukur kemiringan</button>

            <div id="hasilUkur" hidden>
                <p class="angka-ukur" id="angkaUkur"></p>
                <p style="font-size:.9rem;font-weight:700;margin:0">Bandingkan dengan batas 30°. Apa tindakanmu?</p>
                <div class="pilihan" id="pilihanLereng"></div>
            </div>

            <div class="umpan" id="umpanT1"></div>
            <button class="tombol" id="keT2" hidden>Lanjut ke Pembersihan →</button>
        </section>
    </main>

    <main class="grid grid-lahan tahap" id="t2" hidden>
        <section class="card">
            <h2>Lahan sebelum traktor masuk</h2>
            <div class="kotak" id="gambarT2"></div>
            <div class="progres">
                <span id="teksProgres"></span>
                <div class="progres-batang"><div id="batangProgres"></div></div>
            </div>
        </section>

        <section class="card" id="panelT2" aria-live="polite">
            <h2>✂️ 2. Bersihkan lahan</h2>
            <div id="isiPanel"></div>
            <div class="umpan" id="umpanT2"></div>
            <button class="tombol" id="keT3" hidden>Lanjut ke Uji Tanah →</button>
        </section>
    </main>

    <main class="grid grid-lahan tahap" id="t3" hidden>
        <section class="card">
            <h2>Kondisi tanah</h2>
            <div class="kotak" id="gambarT3"></div>
        </section>

        <section class="card" aria-live="polite">
            <h2>✋ 3. Uji tanah</h2>
            <p style="font-size:.9rem;margin:0">Ambil segenggam tanah, lalu gulung di telapak tangan untuk mengetahui kondisinya.</p>
            <button class="tombol" id="uji">✋ Ambil dan gulung tanah</button>

            <div id="hasilUji" hidden>
                <p class="angka-ukur" id="namaTanah" style="font-size:1.2rem"></p>
                <p style="font-size:.9rem;margin:0" id="hasilGulung"></p>
                <p style="font-size:.9rem;font-weight:700;margin:12px 0 0">Berdasarkan hasil uji, apa keputusanmu?</p>
                <div class="pilihan" id="pilihanTanah"></div>
            </div>

            <div class="umpan" id="umpanT3"></div>
            <button class="tombol" id="keT4" hidden>Lanjut ke Pilih Alat →</button>
        </section>
    </main>

    <main class="grid grid-lahan tahap" id="t4" hidden>
        <section class="card">
            <h2>Alat pengolahan tanah</h2>
            <div class="kotak" id="gambarT4"></div>
        </section>

        <section class="card" aria-live="polite">
            <h2>🚜 4. Pilih alat pengolahan tanah</h2>
            <p style="font-size:.9rem;margin:0"><b>Alat 1:</b> <span id="alat1">—</span> &nbsp; <b>Alat 2:</b> <span id="alat2">—</span></p>
            <p style="font-size:.9rem;font-weight:700;margin:12px 0 0" id="tanyaAlat"></p>
            <div class="pilihan" id="pilihanAlat"></div>

            <div class="umpan" id="umpanT4"></div>
            <button class="tombol" id="keT5" hidden>Lihat Kesimpulan →</button>
        </section>
    </main>

    <section class="card tahap kesimpulan" id="t5" hidden>
        <h2>🚜 Hasil Pemeriksaan Lahan</h2>
        <table class="ringkasan" id="ringkasan"></table>
        <p id="teksAkhir"></p>

        <h3>Ingat saat memakai mesin</h3>
        <ul class="konsep">
            <li>Gunakan mesin sesuai kebutuhan. Pengolahan berlebihan memadatkan tanah dan mengganggu organisme tanah.</li>
            <li>Matikan mesin sebelum memeriksa atau membersihkan bagian yang bergerak.</li>
        </ul>

        <p class="sumber">Sumber: Materi 4, Syarat dan Alat Pengolahan Mekanis</p>
        <button class="tombol kedua" onclick="location.reload()">↻ Ulangi</button>
        <a class="tombol" href="{{ route('materi.show', 'syarat-dan-alat-pengolahan-mekanis') }}">Kembali ke Materi</a>
    </section>
</div>

<script>
    const FOLDER = "{{ asset('img/simulasi/simulasi4') }}";
    const FOLDER_ALAT = "{{ asset('img/simulasi/simulasi2/alat') }}";
    const EKSTENSI = 'webp';

    const $ = s => document.querySelector(s);

    // Nama di kode -> nama file sebenarnya di public/img/simulasi/simulasi4
    const BERKAS = {
        'lereng':       'lereng_curam_vs_lahan_berteras',
        'lahan-kotor':  'lahan_belum_dibersihkan_tanpa_traktor',
        'lahan-bersih': 'lahan_bersih_siap_diolah',
        'tanah-kering': 'bajak_tanah_kering_retak',
        'tanah-melunak':'bajak_tanah_lembap_gembur',
        'tanah-liat':   'bajak_tanah_liat_lengket',
        'tanah-lumpur': 'bajak_sawah_berlumpur_tergenang',
        'bajak':        'bajak_singkal_membalik_tanah',
        'garu':         'garu_piringan_menghaluskan_tanah',
        'cangkul':      'petani_mencangkul_lahan',
        'rollmeter':    'petani_mengukur_lahan_rollmeter'
    };

    const img = (nama, ikon, alt, folder = FOLDER, kelas = '') =>
        `<img class="${kelas}" src="${folder}/${(folder === FOLDER && BERKAS[nama]) || nama}.${EKSTENSI}" alt="${alt}" data-ikon="${ikon}" onerror="this.outerHTML='<span class=cadangan>'+this.dataset.ikon+'</span>'">`;

    // ===== DATA =====
    const LANGKAH = [
        ['t1', '📐', 'Ukur lahan'],
        ['t2', '✂️', 'Bersihkan'],
        ['t3', '✋', 'Uji tanah'],
        ['t4', '🚜', 'Pilih alat']
    ];

    // Alat untuk membersihkan lahan (gambar diambil dari folder Simulasi 2)
    const ALAT_BERSIH = {
        'parang':  { nama: 'Parang',  ikon: '🔪', gambar: 'parang',  fungsi: 'dipakai untuk membabat batang dan ranting yang keras' },
        'arit':    { nama: 'Arit',    ikon: '🌾', gambar: 'sabit',   fungsi: 'dipakai untuk membabat semak dan rumput' },
        'cangkul': { nama: 'Cangkul', ikon: '⛏️', gambar: 'cangkul', fungsi: 'dipakai untuk menggali dan membongkar tanah' },
        'linggis': { nama: 'Linggis', ikon: '🔧', url: "{{ asset('img/linggis.png') }}", gambar: 'linggis', fungsi: 'dipakai untuk mencongkel dan membongkar tunggul atau batu'
}
    };

    // Objek yang harus dibersihkan (posisi titik dan tambalan dalam persen)
    const OBJEK = [
        {
            id: 'semak', nama: 'Semak', ikon: '🌳', jenis: ['', 'Vegetasi pengganggu'], x: 11, y: 52,
            tambalan: { x: 0, y: 34.656, w: 25.818 },
            temuan: 'Semak lebat di tepi lahan. Batangnya lentur dan dapat melilit bagian mesin yang berputar.',
            tanya: 'Alat apa yang tepat untuk membabat semak ini?',
            benar: ['arit', 'parang'],
            berhasil: 'Semak dibabat dan disingkirkan dari lahan.'
        },
        {
            id: 'tunggul', nama: 'Tunggul', ikon: '🪵', jenis: ['keras', 'Perlu digali'], x: 27, y: 60,
            tambalan: { x: 13.542, y: 50.529, w: 24.33 },
            temuan: 'Tunggul dengan akar yang kuat. Tunggul dapat merusak mata bajak jika dibiarkan.',
            tanya: 'Alat apa yang tepat untuk menyingkirkan tunggul ini?',
            benar: ['cangkul', 'linggis'],
            berhasil: 'Tunggul digali dan dicongkel sampai terangkat dari lahan.'
        },
        {
            id: 'ranting', nama: 'Ranting tinggi', ikon: '🌿', jenis: ['', 'Vegetasi pengganggu'], x: 40.5, y: 52,
            tambalan: { x: 30.655, y: 34.656, w: 20.312 },
            temuan: 'Ranting dan batang kecil yang keras dan menjulang tinggi.',
            tanya: 'Alat apa yang tepat untuk memotong ranting ini?',
            benar: ['parang'],
            salahKhusus: {
                'arit': 'Arit cocok untuk rumput dan semak yang lunak. Ranting tinggi yang keras lebih tepat dipotong dengan parang.'
            },
            berhasil: 'Ranting dipotong dan disingkirkan dari lahan.'
        },
        {
            id: 'ilalang', nama: 'Ilalang tinggi', ikon: '🌾', jenis: ['', 'Vegetasi pengganggu'], x: 60, y: 56,
            tambalan: { x: 48.81, y: 41.27, w: 22.173 },
            temuan: 'Rumpun ilalang tinggi yang rapat. Ilalang dapat menghambat pengolahan tanah.',
            tanya: 'Alat apa yang tepat untuk membabat ilalang ini?',
            benar: ['arit'],
            salahKhusus: {
                'parang': 'Parang cocok untuk batang dan ranting yang keras. Ilalang berupa rumput tinggi yang lebih tepat dibabat dengan arit.'
            },
            berhasil: 'Ilalang dibabat sampai bersih dari lahan.'
        }
    ];

    // Kondisi tanah: 0 kering, 1 melunak, 2 liat, 3 lumpur
    const TANAH = [
        {
            nama: 'Terlalu kering', gambar: 'tanah-kering',
            gulung: 'Tanah keras, pecah menjadi bongkahan, dan tidak bisa digulung. Warnanya pucat.',
            penjelasan: 'Tanah terlalu kering sangat keras, butuh daya tarik sangat besar dan tidak efisien. Sebaiknya tunggu sampai kondisinya tepat.',
            benar: 2
        },
        {
            nama: 'Melunak', gambar: 'tanah-melunak',
            gulung: 'Tanah berwarna lebih gelap, bisa digulung tetapi tidak liat dan tidak lengket, lalu remah.',
            penjelasan: 'Tanah remah dan tidak lengket, tepat untuk pengolahan tanah kering.',
            benar: 0
        },
        {
            nama: 'Liat dan lengket', gambar: 'tanah-liat',
            gulung: 'Tanah liat dan lengket di tangan, menempel pada alat.',
            penjelasan: 'Tanah liat menempel pada roda dan alat, roda slip. Tunggu sampai agak mengering.',
            benar: 2
        },
        {
            nama: 'Lumpur', gambar: 'tanah-lumpur',
            gulung: 'Tanah sudah menjadi lumpur: tidak lengket lagi, tetapi mengalir.',
            penjelasan: 'Tanah berlumpur tidak lengket lagi, cocok untuk pengolahan tanah basah.',
            benar: 1
        }
    ];

    const KEPUTUSAN = ['Olah kering sekarang', 'Olah basah sekarang', 'Tunggu dulu'];

    // Alat pengolahan tanah
    const ALAT_MESIN = [
        { id: 'bajak',     nama: 'Bajak',     ikon: '🚜', info: 'Bajak adalah alat pengolahan tanah pertama (primer): membalik dan memecah tanah.' },
        { id: 'garu',      nama: 'Garu',      ikon: '🌾', info: 'Garu adalah alat pengolahan tanah kedua (sekunder): menghaluskan bongkahan tanah.' },
        { id: 'cangkul',   nama: 'Cangkul',   ikon: '⛏️', info: 'Cangkul adalah alat tangan, bukan alat pengolahan tanah mesin.' },
        { id: 'rollmeter', nama: 'Rollmeter', ikon: '📏', info: 'Rollmeter dipakai untuk mengukur lahan dan bedengan, bukan untuk mengolah tanah.' }
    ];

    // ===== KONDISI SIMULASI =====
    const curam = Math.random() < 0.45;

    const hasil = {
        curam: curam,
        derajat: curam ? 33 + Math.floor(Math.random() * 10) : 10 + Math.floor(Math.random() * 15),
        tanah: Math.floor(Math.random() * 4),
        salah: 0,
        pilihanLereng: null,
        pilihanTanah: null,
        alat: []
    };

    let terpilih = null;
    let selesai = {};
    let tahapAktif = 't1';

    // ===== PERPINDAHAN TAHAP =====
    function tampil(id) {
        tahapAktif = id;
        document.querySelectorAll('.tahap').forEach(t => t.hidden = t.id !== id);
        perbaruiLangkah();
        $('#' + id).scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function perbaruiLangkah() {
        const sekarang = LANGKAH.findIndex(l => l[0] === tahapAktif);

        $('#langkah').innerHTML = LANGKAH.map(([id, ikon, nama], i) => {
            const kelas = i === sekarang ? ' aktif' : (sekarang === -1 || i < sekarang ? ' sudah' : '');
            return `<span class="chip${kelas}">${ikon} ${i + 1}. ${nama}</span>`;
        }).join('');
    }

    // ===== TAHAP 1: UKUR LAHAN =====
    $('#gambarT1').innerHTML = img('lereng', '⛰️', 'Lereng curam dan lahan berteras', FOLDER, 'dasar')
        + `<div class="bingkai ${hasil.curam ? 'kiri merah' : 'kanan hijau'}" id="bingkaiLahan" hidden><b>Lahan ini</b></div>`;

    $('#pilihanLereng').innerHTML = `
        <button class="opsi" data-lereng="0"><b>✅ Lanjutkan pengolahan</b></button>
        <button class="opsi" data-lereng="1"><b>🪜 Buat teras dulu</b></button>`;

    $('#ukur').onclick = () => {
        $('#ukur').disabled = true;
        $('#bingkaiLahan').hidden = false;
        $('#angkaUkur').textContent = `Kemiringan lahan ini: ${hasil.derajat}°`;
        $('#hasilUkur').hidden = false;
    };

    document.querySelectorAll('[data-lereng]').forEach(b => b.onclick = () => {
        const pilih = Number(b.dataset.lereng);
        const benar = hasil.curam ? 1 : 0;

        if (pilih === benar) {
            hasil.pilihanLereng = pilih;
            b.classList.add('aktif');
            document.querySelectorAll('[data-lereng]').forEach(x => x.disabled = true);
            $('#umpanT1').className = 'umpan ok';
            $('#umpanT1').textContent = hasil.curam
                ? 'Tepat. Lahan lebih dari 30° berisiko membuat traktor terguling, jadi dibuat teras dulu.'
                : 'Tepat. Kemiringan masih aman untuk traktor.';
            $('#keT2').hidden = false;
        } else {
            hasil.salah++;
            b.classList.add('salah');
            b.disabled = true;
            $('#umpanT1').className = 'umpan salah';
            $('#umpanT1').textContent = hasil.curam
                ? 'Berbahaya. Lahan lebih dari 30° membuat traktor bisa terguling. Seharusnya dibuat teras dulu.'
                : 'Kurang tepat. Kemiringan masih aman, tidak perlu dibuat teras.';
        }
    });

    $('#keT2').onclick = () => tampil('t2');

    // ===== TAHAP 2: BERSIHKAN LAHAN =====
    const PANEL_AWAL = '<p class="kosong-teks">Tekan salah satu titik merah pada gambar untuk mulai membersihkan.</p>';

    function bangunLahan() {
        $('#gambarT2').innerHTML = img('lahan-kotor', '🌳', 'Lahan dengan semak, tunggul, ranting, dan ilalang', FOLDER, 'dasar')
            + `<img class="lahan-bersih" id="lahanBersih" src="${FOLDER}/${BERKAS['lahan-bersih']}.${EKSTENSI}" alt="Lahan bersih siap diolah">`
            + OBJEK.map(o => `
                <button class="titik-bersih" data-id="${o.id}" aria-pressed="false" aria-label="${o.nama}"
                        style="left:${o.x}%; top:${o.y}%">✂</button>`).join('');

        document.querySelectorAll('.titik-bersih').forEach(el => {
            el.onclick = () => pilihObjek(el.dataset.id);
        });

        $('#isiPanel').innerHTML = PANEL_AWAL;
        perbaruiProgres();
    }

    function pilihObjek(id) {
        terpilih = OBJEK.find(o => o.id === id);

        document.querySelectorAll('.titik-bersih').forEach(el => {
            el.setAttribute('aria-pressed', el.dataset.id === id);
        });

        $('#isiPanel').innerHTML = `
            <h2>${terpilih.ikon} ${terpilih.nama}</h2>
            <span class="jenis ${terpilih.jenis[0]}">${terpilih.jenis[1]}</span>
            <p style="font-size:.9rem;margin:0">${terpilih.temuan}</p>
            <p style="font-size:.9rem;font-weight:700;margin:12px 0 0">${terpilih.tanya}</p>
            <div class="daftar-alat">
                ${Object.entries(ALAT_BERSIH).map(([kode, a]) => `
                    <button class="alat" data-alat="${kode}">
                        ${a.url ? `<img src="${a.url}" alt="${a.nama}" data-ikon="${a.ikon}" onerror="this.outerHTML='<span class=cadangan>'+this.dataset.ikon+'</span>'">` : img(a.gambar, a.ikon, a.nama, FOLDER_ALAT)}
                        ${a.nama}
                    </button>`).join('')}
            </div>`;

        $('#umpanT2').className = 'umpan';
        $('#umpanT2').textContent = '';

        document.querySelectorAll('.alat').forEach(el => {
            el.onclick = () => pilihAlatBersih(el);
        });

        if (window.innerWidth <= 900) {
            $('#panelT2').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function pilihAlatBersih(tombol) {
        const kode = tombol.dataset.alat;
        const alat = ALAT_BERSIH[kode];

        if (terpilih.benar.includes(kode)) {
            tombol.classList.add('benar');
            document.querySelectorAll('.alat').forEach(el => el.disabled = true);

            selesai[terpilih.id] = alat.nama;
            $(`.titik-bersih[data-id="${terpilih.id}"]`).classList.add('selesai');

            const t = terpilih.tambalan;
            $('#gambarT2').insertAdjacentHTML('beforeend',
                `<img class="tambalan" src="${FOLDER}/tambal-${terpilih.id}.${EKSTENSI}" alt="" onerror="this.remove()"
                      style="left:${t.x}%; top:${t.y}%; width:${t.w}%">`);

            // Titik yang tersisa harus tetap berada di atas tambalan
            document.querySelectorAll('.titik-bersih:not(.selesai)').forEach(el => {
                $('#gambarT2').appendChild(el);
            });

            $('#umpanT2').className = 'umpan ok';
            $('#umpanT2').textContent = `✓ Tepat! ${terpilih.berhasil}`;
            terpilih = null;
            perbaruiProgres();
        } else {
            hasil.salah++;
            tombol.classList.add('salah');
            tombol.disabled = true;
            $('#umpanT2').className = 'umpan salah';
            $('#umpanT2').textContent = (terpilih.salahKhusus && terpilih.salahKhusus[kode])
                || `${alat.nama} ${alat.fungsi}, jadi kurang tepat untuk ${terpilih.nama.toLowerCase()}. Coba alat lain.`;
        }
    }

    function perbaruiProgres() {
        const jumlah = Object.keys(selesai).length;
        $('#teksProgres').textContent = `${jumlah} dari ${OBJEK.length} objek dibersihkan`;
        $('#batangProgres').style.width = (jumlah / OBJEK.length * 100) + '%';

        if (jumlah === OBJEK.length) {
            $('#lahanBersih').classList.add('tampak');
            $('#keT3').hidden = false;
            $('#isiPanel').innerHTML = '<p class="kosong-teks">Semua objek sudah disingkirkan. Lahan bersih dan siap diperiksa kondisi tanahnya.</p>';
            $('#umpanT2').textContent += ' Vegetasi yang mengganggu sudah dibabat, tunggul sudah disingkirkan.';
        }
    }

    $('#keT3').onclick = () => tampil('t3');

    // ===== TAHAP 3: UJI TANAH =====
    $('#gambarT3').innerHTML = '<div class="kosong"><span>🌾</span>Lahan siap diuji. Ambil segenggam tanah.</div>';

    $('#pilihanTanah').innerHTML = KEPUTUSAN.map((teks, i) =>
        `<button class="opsi" data-tanah="${i}"><b>${teks}</b></button>`
    ).join('');

    $('#uji').onclick = () => {
        const t = TANAH[hasil.tanah];

        $('#uji').disabled = true;
        $('#gambarT3').innerHTML = img(t.gambar, '🌱', t.nama, FOLDER, 'dasar');
        $('#namaTanah').textContent = `Kondisi tanah: ${t.nama}`;
        $('#hasilGulung').textContent = t.gulung;
        $('#hasilUji').hidden = false;
    };

    document.querySelectorAll('[data-tanah]').forEach(b => b.onclick = () => {
        const pilih = Number(b.dataset.tanah);
        const t = TANAH[hasil.tanah];

        if (pilih === t.benar) {
            hasil.pilihanTanah = pilih;
            b.classList.add('aktif');
            document.querySelectorAll('[data-tanah]').forEach(x => x.disabled = true);
            $('#umpanT3').className = 'umpan ok';
            $('#umpanT3').textContent = 'Tepat. ' + t.penjelasan;
            $('#keT4').hidden = false;
        } else {
            hasil.salah++;
            b.classList.add('salah');
            b.disabled = true;
            $('#umpanT3').className = 'umpan salah';
            $('#umpanT3').textContent = 'Kurang tepat. ' + t.penjelasan;
        }
    });

    $('#keT4').onclick = () => {
        bangunAlat();
        tampil('t4');
    };

    // ===== TAHAP 4: PILIH ALAT =====
    function bangunAlat() {
        $('#gambarT4').innerHTML = '<div class="kosong"><span>🚜</span>Pilih alat pengolahan tanah</div>';
        $('#tanyaAlat').textContent = 'Pilih alat pengolahan tanah yang pertama.';

        $('#pilihanAlat').innerHTML = ALAT_MESIN.map(a => `
            <button class="opsi" data-mesin="${a.id}">
                ${img(a.id, a.ikon, a.nama)}
                <b>${a.nama}</b>
            </button>`).join('');

        document.querySelectorAll('[data-mesin]').forEach(b => b.onclick = () => pilihMesin(b));
    }

    function pilihMesin(tombol) {
        const a = ALAT_MESIN.find(x => x.id === tombol.dataset.mesin);
        const urutan = hasil.alat.length;
        const dibutuhkan = urutan === 0 ? 'bajak' : 'garu';

        // Gambar alat yang dipilih ditampilkan, benar atau salah
        $('#gambarT4').innerHTML = img(a.id, a.ikon, a.nama, FOLDER, 'dasar');

        if (a.id === dibutuhkan) {
            hasil.alat.push(a.nama);
            tombol.classList.add('aktif');
            tombol.disabled = true;

            // Tanda salah dihapus, karena alat itu mungkin dibutuhkan di urutan berikutnya
            document.querySelectorAll('[data-mesin]').forEach(x => x.classList.remove('salah'));

            $('#alat1').textContent = hasil.alat[0] || '—';
            $('#alat2').textContent = hasil.alat[1] || '—';
            $('#umpanT4').className = 'umpan ok';
            $('#umpanT4').textContent = 'Tepat. ' + a.info;

            if (hasil.alat.length === 1) {
                $('#tanyaAlat').textContent = 'Sekarang pilih alat pengolahan tanah yang kedua.';
            } else {
                $('#tanyaAlat').textContent = 'Kedua alat sudah dipilih dengan urutan yang benar.';
                document.querySelectorAll('[data-mesin]').forEach(x => x.disabled = true);
                $('#keT5').hidden = false;
            }
        } else {
            hasil.salah++;
            tombol.classList.add('salah');
            tombol.disabled = true;

            let teks = a.info;

            if (a.id === 'garu' && urutan === 0) {
                teks += ' Urutannya terbalik: bajak (primer) dulu, baru garu (sekunder).';
            } else if (a.id === 'cangkul' || a.id === 'rollmeter') {
                teks += ' Pilih alat pengolahan tanah yang dipasang pada traktor.';
            }

            $('#umpanT4').className = 'umpan salah';
            $('#umpanT4').textContent = 'Kurang tepat. ' + teks;
        }
    }

    $('#keT5').onclick = () => {
        const t = TANAH[hasil.tanah];

        $('#ringkasan').innerHTML = [
            ['Kemiringan lahan', `${hasil.derajat}° — ${hasil.curam ? 'dibuat teras dulu' : 'aman, pengolahan dilanjutkan'}`],
            ['Pembersihan lahan', OBJEK.map(o => `${o.nama} (${selesai[o.id]})`).join(', ')],
            ['Kondisi tanah', `${t.nama} — ${KEPUTUSAN[t.benar].toLowerCase()}`],
            ['Alat pengolahan', `${hasil.alat[0]} (primer) → ${hasil.alat[1]} (sekunder)`],
            ['Pilihan kurang tepat', hasil.salah === 0 ? 'Tidak ada' : `${hasil.salah} kali`]
        ].map(r => `<tr><td>${r[0]}</td><td>${r[1]}</td></tr>`).join('');

        $('#teksAkhir').textContent = hasil.salah === 0
            ? 'Semua pemeriksaan kamu lakukan dengan tepat. Lahan aman, bersih, tanahnya sesuai, dan alat dipilih dengan urutan yang benar, sehingga traktor siap masuk.'
            : 'Lahan sudah siap diolah. Beberapa pilihan sempat kurang tepat, jadi coba ulangi simulasi untuk melatih pemeriksaan lahan sebelum traktor masuk.';

        tampil('t5');
    };

    // ===== MULAI =====
    bangunLahan();
    perbaruiLangkah();
</script>
</body>
</html>
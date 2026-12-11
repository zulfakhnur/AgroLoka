<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi Kondisi Tanah | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">
</head>

<body>
<div class="wrap">

    <!-- ===== JUDUL DAN TUJUAN SIMULASI ===== -->
    <header class="misi">
        <div>
            <b>🌱 Simulasi Kondisi Tanah</b>
            <p>Geser tombol untuk melihat bagaimana perubahan kondisi tanah memengaruhi tanaman.</p>
            <a href="{{ route('materi.show', 'pengenalan-pengolahan-tanah') }}" style="color:#fff">← Kembali ke materi</a>
        </div>
    </header>

    <details class="card tujuan" open style="margin-top:14px">
        <summary>Tujuan Simulasi</summary>
        <p>Membantu kamu memahami bahwa kondisi tanah yang berbeda memengaruhi ketersediaan air, udara, perkembangan akar, dan kehidupan organisme di dalam tanah.</p>

        <h3>Setelah simulasi ini, kamu dapat:</h3>
        <ol>
            <li>Menjelaskan pengaruh kondisi tanah dari sangat kering hingga terlalu basah.</li>
            <li>Menyebutkan komponen penyusun tanah.</li>
            <li>Menjelaskan bahwa tanah yang baik memiliki keseimbangan air dan udara.</li>
        </ol>

        <h3>Cara menggunakan</h3>
        <p>Geser slider, amati gambar, indikator, dan penjelasan. Lalu tekan "Lihat Isi Tanah" untuk mempelajari komponen tanah.</p>
    </details>

    <main class="grid grid-tanah">

        <!-- ===== KIRI: GAMBAR DAN SLIDER ===== -->
        <section class="card">
            <div class="kotak-gambar" id="kotakGambar"></div>

            <div class="slider-tanah">
                <h2><label for="slider">Kondisi tanah</label></h2>
                <input type="range" id="slider" min="1" max="5" step="1" value="3">
                <div class="tanda" id="tanda"></div>
            </div>
        </section>

        <!-- ===== KANAN: INDIKATOR DAN PENJELASAN ===== -->
        <section class="card">
            <h2 id="namaKondisi"></h2>
            <div id="indikator"></div>

            <div class="bubble" aria-live="polite">
                <span>🧑‍🌾</span>
                <p id="penjelasan"></p>
            </div>

            <h3 class="judul-konsep">Konsep yang dipelajari</h3>
            <ul class="konsep" id="konsep"></ul>
            <p class="sumber">Sumber: Materi 1, Pengenalan Pengolahan Tanah</p>

            <button class="btn-isi" id="bukaIsi">🔍 Lihat Isi Tanah</button>
        </section>
    </main>

    <!-- ===== KESIMPULAN ===== -->
    <section class="card kesimpulan">
        <h2>🌱 Kesimpulan</h2>
        <p class="inti">Tanah yang baik memiliki keseimbangan antara air, udara, mineral, bahan organik, dan kehidupan organisme tanah. Kondisi tanah perlu dijaga agar dapat mendukung pertumbuhan akar dan tanaman.</p>

        <h3>Ringkasan tiga keadaan tanah</h3>
        <div class="ringkas-3">
            <div class="r-kering"><b>☀️ Terlalu kering</b>Air yang tersedia sangat sedikit, sehingga akar kesulitan mendapatkan air.</div>
            <div class="r-ideal"><b>🌱 Ideal</b>Air dan udara seimbang, sehingga akar dan organisme tanah dapat berkembang.</div>
            <div class="r-basah"><b>🌊 Terlalu basah</b>Air memenuhi ruang tanah dan udara berkurang, sehingga perkembangan tanaman terganggu.</div>
        </div>

        <h3>Lima komponen tanah</h3>
        <div class="chips">
            <span class="chip">🪨 Mineral</span>
            <span class="chip">🍂 Bahan Organik</span>
            <span class="chip">💧 Air</span>
            <span class="chip">💨 Udara</span>
            <span class="chip">🪱 Organisme Tanah</span>
        </div>

        <h3>Kondisi yang sudah kamu amati: <span id="jumlahDiamati">0</span> dari 5</h3>
        <div class="chips" id="diamati"></div>

        <a class="kembali-materi" href="{{ route('materi.show', 'pengenalan-pengolahan-tanah') }}">Kembali ke Materi</a>
    </section>
</div>

<!-- ===== DIALOG "LIHAT ISI TANAH" ===== -->
<dialog class="dialog-isi" id="dialogIsi">
    <h2>Isi Tanah</h2>
    <div class="isi-grid">
        <div>
            <div class="peta-isi" id="petaIsi"></div>
            <p class="sumber">Gambar diperbesar untuk menunjukkan isi tanah. Tekan nomor untuk melihat penjelasannya.</p>
        </div>
        <div id="daftarKomp"></div>
    </div>
    <div class="tutup-isi"><button id="tutupIsi" style="width:auto;display:inline-block">Tutup</button></div>
</dialog>

<script>
    /* ========== 1. DATA ========== */
    const FOLDER = "{{ asset('img/simulasi/simulasi1') }}";
    const EKSTENSI = 'webp';

    // Lima kondisi tanah. Pill: ok = hijau, warn = kuning, bad = merah, netral = abu-biru
    const KONDISI = [
        {
            nama: 'Sangat Kering', ikon: '☀️', alt: 'Tanah sangat kering dengan retakan dan tanaman layu',
            penjelasan: 'Air yang tersedia di dalam tanah sangat sedikit. Akar kesulitan mendapatkan air untuk mendukung pertumbuhan tanaman.',
            konsep: ['Tanah menyimpan air, dan air dibutuhkan oleh tanaman.', 'Jika air terlalu sedikit, akar kesulitan menyerap air.'],
            air: ['Sangat sedikit', 'bad'], udara: ['Banyak', 'netral'], akar: ['Kesulitan', 'bad'], organisme: ['Kurang optimal', 'warn']
        },
        {
            nama: 'Kering', ikon: '🏜️', alt: 'Tanah kering dengan sedikit air',
            penjelasan: 'Tanah masih memiliki air, tetapi jumlahnya terbatas. Tanaman dapat mengalami kesulitan mendapatkan air jika kondisi ini berlangsung terlalu lama.',
            konsep: ['Kekurangan air yang berlangsung lama dapat menghambat pertumbuhan tanaman.'],
            air: ['Terbatas', 'warn'], udara: ['Banyak', 'netral'], akar: ['Kurang optimal', 'warn'], organisme: ['Kurang optimal', 'warn']
        },
        {
            nama: 'Ideal', ikon: '🌱', alt: 'Tanah gembur dengan air dan udara seimbang, akar sehat',
            penjelasan: 'Tanah memiliki keseimbangan air dan udara yang baik. Kondisi ini mendukung perkembangan akar dan kehidupan organisme di dalam tanah.',
            konsep: ['Tanah yang baik memiliki keseimbangan air dan udara.', 'Akar dan organisme tanah dapat berkembang dengan baik.'],
            air: ['Cukup', 'ok'], udara: ['Cukup', 'ok'], akar: ['Berkembang baik', 'ok'], organisme: ['Terdukung', 'ok']
        },
        {
            nama: 'Basah', ikon: '💧', alt: 'Tanah basah dengan banyak air',
            penjelasan: 'Air dalam tanah cukup banyak. Jika berlebihan, ruang udara di dalam tanah dapat berkurang sehingga kondisi akar menjadi kurang optimal.',
            konsep: ['Air dan udara berbagi ruang di antara partikel tanah.', 'Semakin banyak air, semakin sedikit ruang untuk udara.'],
            air: ['Banyak', 'warn'], udara: ['Mulai berkurang', 'warn'], akar: ['Kurang optimal', 'warn'], organisme: ['Kurang optimal', 'warn']
        },
        {
            nama: 'Terlalu Basah', ikon: '🌊', alt: 'Tanah terlalu basah dengan genangan',
            penjelasan: 'Air yang berlebihan dapat memenuhi ruang tanah sehingga udara yang tersedia bagi akar berkurang. Kondisi ini dapat mengganggu perkembangan tanaman.',
            konsep: ['Genangan membuat akar kekurangan udara.', 'Drainase yang baik membantu membuang kelebihan air.'],
            air: ['Berlebihan', 'bad'], udara: ['Sangat sedikit', 'bad'], akar: ['Terganggu', 'bad'], organisme: ['Terganggu', 'bad']
        }
    ];

    const INDIKATOR = [
        ['air', '💧', 'Ketersediaan air'],
        ['udara', '💨', 'Ketersediaan udara'],
        ['akar', '🌱', 'Kondisi akar'],
        ['organisme', '🪱', 'Kondisi organisme tanah']
    ];

    // Komponen tanah. x dan y = posisi nomor penanda di gambar (dalam persen).
    const KOMPONEN = [
        { id: 'mineral', ikon: '🪨', nama: 'Mineral', x: 16, y: 20,
            teks: 'Berasal dari bahan anorganik seperti pasir, debu, liat, dan mineral hasil pelapukan batuan.' },
        { id: 'organik', ikon: '🍂', nama: 'Bahan Organik', x: 61, y: 31,
            teks: 'Berasal dari sisa tumbuhan, hewan, dan organisme yang mengalami penguraian.' },
        { id: 'air', ikon: '💧', nama: 'Air', x: 42, y: 38,
            teks: 'Mengisi sebagian ruang di antara partikel tanah dan dibutuhkan oleh tanaman.' },
        { id: 'udara', ikon: '💨', nama: 'Udara', x: 59, y: 79,
            teks: 'Mengisi ruang tanah yang tidak ditempati air (bagian putih pada gambar) dan dibutuhkan oleh akar serta organisme tanah.' },
        { id: 'organisme', ikon: '🪱', nama: 'Organisme Tanah', x: 72, y: 60,
            teks: 'Cacing dan mikroorganisme membantu proses penguraian bahan organik.' }
    ];

    const $ = selector => document.querySelector(selector);
    const diamati = new Set();   // nomor kondisi yang sudah dilihat siswa


    /* ========== 2. BANGUN TAMPILAN AWAL ========== */

    // Lima gambar ditumpuk di kotak yang sama
    $('#kotakGambar').innerHTML = KONDISI.map((k, i) =>
        `<img src="${FOLDER}/kondisi-${i + 1}.${EKSTENSI}" alt="${k.alt}">`).join('');

    // Daftar kondisi yang sudah diamati (di bagian kesimpulan)
    $('#diamati').innerHTML = KONDISI.map((k, i) =>
        `<span class="chip" data-n="${i + 1}">${k.ikon} ${k.nama}</span>`).join('');

    // Tanda di bawah slider (bisa diklik)
    $('#tanda').innerHTML = KONDISI.map((k, i) =>
        `<button data-nilai="${i + 1}" aria-pressed="false"><span>${k.ikon}</span>${k.nama}</button>`).join('');


    /* ========== 3. UBAH TAMPILAN SESUAI POSISI SLIDER ========== */
    function tampil(nomor) {
        const k = KONDISI[nomor - 1];

        // Gambar: hanya satu yang terlihat (yang lain memudar lewat CSS)
        document.querySelectorAll('#kotakGambar img').forEach((gambar, i) => {
            gambar.classList.toggle('aktif', i === nomor - 1);
        });

        // Tanda di bawah slider
        document.querySelectorAll('#tanda button').forEach(tombol => {
            tombol.setAttribute('aria-pressed', Number(tombol.dataset.nilai) === nomor);
        });

        // Nama kondisi, indikator, penjelasan, dan konsep
        $('#namaKondisi').textContent = k.ikon + ' ' + k.nama;

        $('#indikator').innerHTML = INDIKATOR.map(([kunci, ikon, nama]) => `
            <div class="indikator">
                <span>${ikon} ${nama}</span>
                <span class="pill ${k[kunci][1]}">${k[kunci][0]}</span>
            </div>`).join('');

        $('#penjelasan').textContent = k.penjelasan;

        // Catat kondisi yang sudah diamati
        diamati.add(nomor);
        document.querySelector(`#diamati [data-n="${nomor}"]`).classList.add('sudah');
        $('#jumlahDiamati').textContent = diamati.size;

        $('#konsep').innerHTML = k.konsep.length
            ? k.konsep.map(teks => `<li>${teks}</li>`).join('')
            : '';
    }

    $('#slider').oninput = e => tampil(Number(e.target.value));

    document.querySelectorAll('#tanda button').forEach(tombol => {
        tombol.onclick = () => {
            $('#slider').value = tombol.dataset.nilai;
            tampil(Number(tombol.dataset.nilai));
        };
    });


    /* ========== 4. LIHAT ISI TANAH ========== */
    $('#petaIsi').innerHTML = `<img src="${FOLDER}/isi-tanah.${EKSTENSI}" alt="Penampang diperbesar yang menunjukkan isi tanah">`
        + KOMPONEN.map((m, i) =>
            `<button class="titik" data-id="${m.id}" aria-pressed="false" aria-label="${m.nama}"
                    style="left:${m.x}%; top:${m.y}%">${i + 1}</button>`).join('');

    $('#daftarKomp').innerHTML = KOMPONEN.map((m, i) =>
        `<button class="kartu-komp" data-id="${m.id}" aria-pressed="false">
            <b>${i + 1}. ${m.ikon} ${m.nama}</b>${m.teks}
        </button>`).join('');

    // Menyorot satu komponen: nomor di gambar dan kartu di samping menyala bersamaan
    function sorot(id) {
        document.querySelectorAll('#dialogIsi [data-id]').forEach(el => {
            el.setAttribute('aria-pressed', el.dataset.id === id);
        });
    }

    document.querySelectorAll('#dialogIsi [data-id]').forEach(el => {
        el.onclick = () => sorot(el.dataset.id);
    });

    $('#bukaIsi').onclick = () => $('#dialogIsi').showModal();
    $('#tutupIsi').onclick = () => $('#dialogIsi').close();

    // Klik area gelap di luar kotak dialog juga menutup dialog
    $('#dialogIsi').addEventListener('click', e => {
        if (e.target === e.currentTarget) e.currentTarget.close();
    });


    /* Tampilan awal: kondisi Ideal */
    tampil(3);
</script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi 2: Bersihkan Lahan | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">

    <style>
        /* Benda di lahan memudar pelan-pelan saat dibersihkan */
        .obj { transition: opacity .6s; }
    </style>
</head>

<body>
<div class="wrap">

    <!-- ===== KARTU MISI ===== -->
    <header class="misi">
        <div>
            <b>Simulasi 2: Bersihkan Lahan</b>
            <p>Misi: bersihkan sumber gangguan sampai lahan bebas hama, penyakit, dan sampah.</p>
            <a href="{{ route('materi.show', 'sanitasi-dan-syarat-lahan') }}" style="color:#fff">← Kembali ke materi</a>
        </div>

        <div class="status">
            Percobaan: <b id="percobaan">0</b>
            <span class="bintang" id="bintang">☆☆☆</span>
        </div>
    </header>

    <main class="grid">

        <!-- ===== KIRI: TINDAKAN DAN ALAT (dibuat oleh JavaScript) ===== -->
        <section class="card">
            <h2>Atur tindakan</h2>
            <div id="daftarObjek"></div>
        </section>

        <!-- ===== TENGAH: GAMBAR LAHAN ===== -->
        <section class="card scene">
            <svg viewBox="0 0 520 380" role="img" aria-label="Lahan yang perlu dibersihkan">

                <!-- Langit, matahari, bukit -->
                <rect width="520" height="130" fill="#BFE0EE"/>
                <circle cx="450" cy="55" r="24" fill="#F2B84B"/>
                <path d="M0 110Q120 70 240 105T520 100V140H0Z" fill="#B9A9C9" opacity=".6"/>

                <!-- Tanah dan rumput -->
                <rect y="120" width="520" height="260" fill="#8B6245"/>
                <path d="M0 120Q130 112 260 122T520 118V150H0Z" fill="#4C8C4A"/>

                <!-- Gulma -->
                <g class="obj" id="o-gulma" fill="#3F8F3A">
                    <circle cx="70" cy="210" r="18"/>
                    <circle cx="95" cy="222" r="14"/>
                    <circle cx="50" cy="228" r="13"/>
                </g>

                <!-- Sisa tanaman sakit -->
                <g class="obj" id="o-sakit" stroke="#B08A2E" stroke-width="5" fill="none" stroke-linecap="round">
                    <path d="M230 250q-14-30 6-50"/>
                    <path d="M252 252q4-34 22-46"/>
                    <path d="M270 254q20-24 34-24"/>
                </g>

                <!-- Sampah anorganik (botol dan kaleng) -->
                <g class="obj" id="o-anorganik">
                    <rect x="390" y="215" width="30" height="42" rx="6" fill="#5B8FB9"/>
                    <rect x="430" y="240" width="38" height="20" rx="4" fill="#9AA3AB"/>
                </g>

                <!-- Baterai bekas -->
                <g class="obj" id="o-baterai">
                    <rect x="150" y="305" width="34" height="18" rx="3" fill="#2B2B2B"/>
                    <rect x="184" y="310" width="5" height="8" fill="#C65A3A"/>
                </g>

                <!-- Daun dan sisa sayuran sehat -->
                <g class="obj" id="o-organik" fill="#A8C94B">
                    <ellipse cx="330" cy="320" rx="16" ry="7"/>
                    <ellipse cx="360" cy="335" rx="14" ry="6"/>
                </g>

                <!-- Label nama benda -->
                <g font-size="12" fill="#fff">
                    <text x="40"  y="262">Gulma</text>
                    <text x="222" y="278">Sisa tanaman sakit</text>
                    <text x="395" y="282">Sampah anorganik</text>
                    <text x="140" y="342">Baterai bekas</text>
                    <text x="320" y="352">Sisa sayuran</text>
                </g>
            </svg>
        </section>

        <!-- ===== KANAN: HASIL ===== -->
        <section class="card">
            <h2>Hasil</h2>
            <div id="meter"></div>

            <div class="bubble" aria-live="polite">
                <span>🧑‍🌾</span>
                <p id="pesan">Halo, aku Pak Tani. Pilih tindakan dan alat untuk tiap benda di lahan, lalu tekan Jalankan.</p>
            </div>
        </section>
    </main>

    <!-- ===== TOMBOL AKSI ===== -->
    <div class="aksi">
        <button class="utama" id="jalan">Jalankan</button>
        <button id="ulang">Ulangi kondisi</button>
    </div>
</div>

<!-- ===== DIALOG "TEBAK DULU" ===== -->
<dialog id="tebak">
    <h2>Tebak dulu</h2>
    <p>Menurutmu, bagaimana kondisi lahan setelah tindakanmu?</p>
    <button data-tebak="bersih">Lahan bersih dan aman</button>
    <button data-tebak="sebagian">Masih ada sumber gangguan</button>
    <button data-tebak="belum">Hampir tidak berubah</button>
</dialog>

<script>
    /* ========== 1. DATA: tindakan, alat, dan benda di lahan ==========
       Isi mengikuti materi 2. Angka meter hanya contoh (validasi ke guru). */
    const TINDAKAN = {
        biar:   'Dibiarkan',
        bersih: 'Dibersihkan',
        buang:  'Dibuang dengan tepat',
        pilah:  'Dikumpulkan dan dipilah',
        khusus: 'Penanganan khusus',
        kompos: 'Dibiarkan terurai / dikomposkan'
    };

    const ALAT = {
        kored:   'Kored',
        sekop:   'Sekop',
        sabit:   'Sabit / parang',
        cangkul: 'Cangkul',
        ember:   'Ember / karung'
    };

    /* benar          = tindakan yang tepat
       alat           = alat yang tepat (null = tanpa alat)
       hama / bersih  = seberapa besar benda ini mempengaruhi meter */
    const OBJEK = [
        {
            id: 'gulma', nama: 'Gulma lebat',
            benar: 'bersih', alat: 'kored', hama: 30, bersih: 20,
            pesan: 'Gulma harus dibersihkan karena dapat menjadi tempat hidup hama.'
        },
        {
            id: 'sakit', nama: 'Sisa tanaman sakit',
            benar: 'buang', alat: 'sabit', hama: 40, bersih: 15,
            pesan: 'Sisa tanaman sakit menjadi tempat bertahan penyakit, jadi perlu dibuang dengan tepat.'
        },
        {
            id: 'anorganik', nama: 'Plastik dan kaleng',
            benar: 'pilah', alat: 'sekop', hama: 0, bersih: 25,
            pesan: 'Sampah anorganik tidak boleh dibiarkan mencemari lahan. Kumpulkan dan pilah.'
        },
        {
            id: 'baterai', nama: 'Baterai bekas',
            benar: 'khusus', alat: null, hama: 0, bersih: 10,
            pesan: 'Baterai termasuk limbah khusus yang perlu penanganan khusus.'
        },
        {
            id: 'organik', nama: 'Daun dan sisa sayuran',
            benar: 'kompos', alat: null, hama: 0, bersih: 10,
            pesan: 'Sampah organik dapat terurai secara alami.'
        }
    ];

    const METER = [
        ['hama',   'Bebas hama dan penyakit'],
        ['bersih', 'Kebersihan lahan'],
        ['siap',   'Kesiapan sanitasi']
    ];

    const AWAL = { hama: 30, bersih: 20, siap: 25 };
    const pilihan = {};      // pilihan siswa, contoh: { gulma: { tindakan: 'biar', alat: 'kored' } }
    let percobaan = 0;

    const $ = selector => document.querySelector(selector);

    // Mengubah daftar { kunci: 'teks' } menjadi tag <option>
    const opsi = (daftar, terpilih) => Object.entries(daftar)
        .map(([kunci, teks]) => `<option value="${kunci}" ${kunci === terpilih ? 'selected' : ''}>${teks}</option>`)
        .join('');


    /* ========== 2. BANGUN PANEL KIRI DAN METER ========== */
    function resetPilihan() {
        OBJEK.forEach(o => {
            pilihan[o.id] = { tindakan: 'biar', alat: 'kored' };
        });
    }

    function gambarPanel() {
        $('#daftarObjek').innerHTML = OBJEK.map(o => `
            <div class="objek">
                <b>${o.nama}</b>

                <select data-id="${o.id}" data-jenis="tindakan" aria-label="Tindakan untuk ${o.nama}">
                    ${opsi(TINDAKAN, pilihan[o.id].tindakan)}
                </select>

                ${o.alat ? `
                <select data-id="${o.id}" data-jenis="alat" aria-label="Alat untuk ${o.nama}">
                    ${opsi(ALAT, pilihan[o.id].alat)}
                </select>` : ''}
            </div>
        `).join('');

        // Simpan pilihan siswa setiap kali dropdown diganti
        document.querySelectorAll('#daftarObjek select').forEach(dropdown => {
            dropdown.onchange = () => {
                pilihan[dropdown.dataset.id][dropdown.dataset.jenis] = dropdown.value;
            };
        });
    }

    $('#meter').innerHTML = METER.map(([id, nama]) => `
        <div class="meter">
            <div class="nama"><span>${nama}</span><b id="n-${id}">0</b></div>
            <div class="batang"><div class="isi" id="m-${id}"></div></div>
        </div>
    `).join('');


    /* ========== 3. HITUNG HASIL ==========
       Tindakan benar = nilai penuh. Kalau alat salah, nilainya hanya 60%. */
    function hitung() {
        const h = { hama: 30, bersih: 20 };
        const catatan = [];

        OBJEK.forEach(o => {
            const p = pilihan[o.id];

            // Tindakan salah: tidak ada tambahan nilai
            if (p.tindakan !== o.benar) {
                if (p.tindakan !== 'biar') catatan.push(o.pesan);
                return;
            }

            // Tindakan benar: cek alatnya
            const alatBenar = !o.alat || p.alat === o.alat;
            const faktor = alatBenar ? 1 : 0.6;

            if (!alatBenar) catatan.push('Alat untuk ' + o.nama.toLowerCase() + ' kurang tepat.');

            h.hama   += o.hama * faktor;
            h.bersih += o.bersih * faktor;
        });

        h.hama   = Math.round(h.hama);
        h.bersih = Math.round(h.bersih);
        h.siap   = Math.round((h.hama + h.bersih) / 2);

        return { h, catatan };
    }


    /* ========== 4. TAMPILKAN HASIL ========== */
    const zona = nilai => nilai >= 70 ? 'ok' : nilai >= 40 ? 'warn' : 'bad';

    function tampil(h) {
        // Meter
        METER.forEach(([id]) => {
            $('#m-' + id).style.width = h[id] + '%';
            $('#m-' + id).className = 'isi ' + zona(h[id]);
            $('#n-' + id).textContent = h[id];
        });

        // Benda di lahan: hilang kalau benar, setengah pudar kalau salah, utuh kalau dibiarkan
        OBJEK.forEach(o => {
            const tindakan = pilihan[o.id].tindakan;
            const benda = $('#o-' + o.id);

            if (tindakan === o.benar)      benda.style.opacity = 0.08;
            else if (tindakan === 'biar')  benda.style.opacity = 1;
            else                           benda.style.opacity = 0.6;
        });
    }


    /* ========== 5. ALUR: JALANKAN -> TEBAK -> HASIL -> CEK MISI ========== */
    $('#jalan').onclick = () => $('#tebak').showModal();

    document.querySelectorAll('[data-tebak]').forEach(tombol => {
        tombol.onclick = () => {
            $('#tebak').close();

            percobaan++;
            $('#percobaan').textContent = percobaan;

            const { h, catatan } = hitung();
            tampil(h);

            // Kondisi lahan yang sebenarnya, untuk dicocokkan dengan tebakan siswa
            let kunci = 'belum';
            if (h.hama >= 80 && h.bersih >= 80)      kunci = 'bersih';
            else if (h.hama > 30 || h.bersih > 20)   kunci = 'sebagian';

            const tepat = tombol.dataset.tebak === kunci;
            let pesan = (tepat ? 'Tebakanmu tepat! ' : 'Belum tepat. ') + catatan.join(' ');

            // Misi selesai: hitung bintang dari jumlah percobaan
            if (kunci === 'bersih') {
                const bintang = percobaan <= 2 ? 3 : percobaan <= 4 ? 2 : 1;
                $('#bintang').textContent = '★'.repeat(bintang) + '☆'.repeat(3 - bintang);
                pesan += ' Misi selesai! Skor simulasi tidak masuk nilai.';
            }

            $('#pesan').textContent = pesan.trim();
        };
    });


    /* ========== 6. ULANGI KONDISI ========== */
    $('#ulang').onclick = () => {
        resetPilihan();
        gambarPanel();
        tampil(AWAL);
        $('#pesan').textContent = 'Kondisi dikembalikan. Coba kombinasi yang lain!';
    };


    /* Tampilan awal saat halaman dibuka */
    resetPilihan();
    gambarPanel();
    tampil(AWAL);
</script>
</body>
</html>
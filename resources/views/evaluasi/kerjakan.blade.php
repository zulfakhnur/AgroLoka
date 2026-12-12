<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Evaluasi sedang berlangsung | AgroLoka</title>
    <link rel="stylesheet" href="{{ asset('css/evaluasi.css') }}?v={{ filemtime(public_path('css/evaluasi.css')) }}">
</head>
<body class="halaman-kerjakan" data-id="{{ $percobaan->id }}" data-sisa="{{ $sisaDetik }}" data-url-simpan="{{ route('evaluasi.jawab', $percobaan) }}">

<header class="atas">
    <b>🌱 AgroLoka</b>
    <span class="nama">{{ auth()->user()->name }}</span>
    <span class="waktu" id="waktu" aria-live="off" title="Sisa waktu">--:--</span>
</header>

<main class="isi">
    <section class="kartu kartu-soal">
        <div class="nomor-soal" id="nomorSoal"></div>
        <div class="teks-soal" id="teksSoal"></div>
        <div id="daftarOpsi" role="radiogroup" aria-labelledby="teksSoal"></div>

        <div class="bawah">
            <button class="tombol kedua" id="sebelum">← Sebelumnya</button>
            <button class="tombol kedua buka-peta" id="bukaPeta">Daftar Soal</button>
            <button class="tombol" id="sesudah">Selanjutnya →</button>
        </div>
        <div class="simpan" id="statusSimpan" aria-live="polite"></div>
    </section>

    <aside class="kartu panel-peta" id="panelPeta">
        <b>Nomor Soal</b>
        <div class="peta" id="peta"></div>
        <div class="keterangan">
            <span class="k-ok">Sudah dijawab</span>
            <span>Belum dijawab</span>
        </div>
        <button class="tombol" id="tombolKirim" style="width:100%;margin-top:14px">Kirim Jawaban</button>
        <button class="tombol kedua tutup-peta" id="tutupPeta" style="width:100%;margin-top:8px">Tutup</button>
    </aside>
</main>

<!-- Konfirmasi kirim -->
<dialog id="dialogKirim">
    <h2 style="margin-top:0">Kirim jawaban?</h2>
    <p id="ringkasanKirim"></p>
    <p style="font-size:.9rem">Setelah dikirim, jawaban tidak dapat diubah lagi.</p>
    <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap">
        <button class="tombol kedua" id="batalKirim">Periksa Lagi</button>
        <button class="tombol" id="yakinKirim">Ya, Kirim</button>
    </div>
</dialog>

<!-- Layar menunggu saat mengirim -->
<div class="layar-kirim" id="layarKirim" hidden><div class="putar"></div><p>Mengirim jawaban…</p></div>

<form id="formKirim" method="POST" action="{{ route('evaluasi.kirim', $percobaan) }}">@csrf</form>

<script id="data-soal" type="application/json">@json($daftarSoal, JSON_HEX_TAG | JSON_HEX_AMP)</script>
<script id="data-jawaban" type="application/json">@json($jawaban, JSON_HEX_TAG | JSON_HEX_AMP)</script>
<script>
    const SOAL = JSON.parse(document.getElementById('data-soal').textContent);
    const tersimpan = JSON.parse(document.getElementById('data-jawaban').textContent);
    const URL_SIMPAN = document.body.dataset.urlSimpan;
    const CSRF = document.querySelector('meta[name=csrf-token]').content;
    const KUNCI_SIMPAN = 'evaluasi-' + document.body.dataset.id + '-nomor';
    let sisa = Number(document.body.dataset.sisa);

    const $ = s => document.querySelector(s);
    const jawab = {};
    SOAL.forEach(s => {
        const j = tersimpan[s.id];
        jawab[s.id] = j ? j.jawaban : null;
    });

    let sekarang = 0;
    try { sekarang = Math.min(SOAL.length - 1, Number(sessionStorage.getItem(KUNCI_SIMPAN)) || 0); } catch (e) {}
    let sedangKirim = false;


    /* ===== Tampilkan soal ===== */
    function tampilSoal(i) {
        sekarang = i;
        try { sessionStorage.setItem(KUNCI_SIMPAN, i); } catch (e) {}
        const s = SOAL[i];

        $('#nomorSoal').textContent = `Soal ${i + 1} dari ${SOAL.length}`;
        $('#teksSoal').textContent = s.teks;
        $('#daftarOpsi').innerHTML = Object.entries(s.opsi).map(([huruf]) => `
            <label class="opsi">
                <input type="radio" name="opsi" value="${huruf}" ${jawab[s.id] === huruf ? 'checked' : ''}>
                <span class="huruf">${huruf}</span><span></span>
            </label>`).join('');
        // Teks opsi diisi lewat textContent agar aman
        document.querySelectorAll('.opsi').forEach((el, k) => el.lastElementChild.textContent = Object.values(s.opsi)[k]);
        document.querySelectorAll('.opsi input').forEach(r => r.onchange = () => { jawab[s.id] = r.value; simpan(s.id); });

        $('#sebelum').style.visibility = i === 0 ? 'hidden' : 'visible';
        $('#sesudah').textContent = i === SOAL.length - 1 ? 'Selesai →' : 'Selanjutnya →';
        perbaruiPeta();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function perbaruiPeta() {
        $('#peta').innerHTML = SOAL.map((s, i) => {
            const kelas = [jawab[s.id] ? 'dijawab' : '', i === sekarang ? 'sekarang' : ''].join(' ');
            return `<button class="${kelas}" data-i="${i}" aria-label="Soal ${i + 1}">${i + 1}</button>`;
        }).join('');
        document.querySelectorAll('#peta button').forEach(b => b.onclick = () => { tampilSoal(Number(b.dataset.i)); $('#panelPeta').classList.remove('buka'); });
    }

    $('#sebelum').onclick = () => sekarang > 0 && tampilSoal(sekarang - 1);
    $('#sesudah').onclick = () => sekarang < SOAL.length - 1 ? tampilSoal(sekarang + 1) : bukaKonfirmasi();
    $('#bukaPeta').onclick = () => $('#panelPeta').classList.add('buka');
    $('#tutupPeta').onclick = () => $('#panelPeta').classList.remove('buka');


    /* ===== Simpan otomatis ke server ===== */
    // Penyimpanan dirangkai berurutan; saat kirim, tunggu yang terakhir selesai dulu
    let terakhir = Promise.resolve();

    function simpan(id) {
        terakhir = terakhir.then(() => kirimJawaban(id));
        return terakhir;
    }

    async function kirimJawaban(id) {
        $('#statusSimpan').textContent = 'Menyimpan…';
        perbaruiPeta();
        try {
            const res = await fetch(URL_SIMPAN, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ pertanyaan_id: id, jawaban: jawab[id] })
            });
            if (res.status === 409) return kirimSekarang();   // waktu sudah habis menurut server
            if (!res.ok) throw new Error(res.status);
            $('#statusSimpan').textContent = '✓ Jawaban tersimpan';
        } catch (e) {
            $('#statusSimpan').textContent = '⚠️ Gagal menyimpan jawaban. Periksa koneksi internet.';
        }
    }


    /* ===== Kirim ===== */
    function bukaKonfirmasi() {
        const dijawab = SOAL.filter(s => jawab[s.id]).length;
        const belum = SOAL.length - dijawab;
        $('#ringkasanKirim').innerHTML = `Sudah dijawab: <b>${dijawab}</b> dari ${SOAL.length} soal.`
            + (belum ? `<br><span style="color:var(--bad)">Belum dijawab: <b>${belum}</b> soal.</span>` : '');
        $('#dialogKirim').showModal();
    }

    function kirimSekarang() {
        if (sedangKirim) return;
        sedangKirim = true;
        $('#dialogKirim').close();
        $('#layarKirim').hidden = false;
        $('#formKirim').submit();
    }

    async function kirim() {
        await terakhir;   // pastikan jawaban terakhir sudah tersimpan sebelum dinilai
        kirimSekarang();
    }

    $('#tombolKirim').onclick = bukaKonfirmasi;
    $('#batalKirim').onclick = () => $('#dialogKirim').close();
    $('#yakinKirim').onclick = kirim;


    /* ===== Waktu ===== */
    // Hitung dari jam selesai, bukan menghitung mundur, agar tetap tepat walau tab sempat ditinggal
    const JAM_SELESAI = Date.now() + sisa * 1000;
    function jalankanWaktu() {
        sisa = Math.max(0, Math.round((JAM_SELESAI - Date.now()) / 1000));
        const m = String(Math.floor(sisa / 60)).padStart(2, '0');
        const d = String(sisa % 60).padStart(2, '0');
        $('#waktu').textContent = `${m}:${d}`;
        $('#waktu').classList.toggle('kritis', sisa <= 300);
        if (sisa === 300) $('#statusSimpan').textContent = '⏰ Sisa waktu 5 menit.';
        if (sisa <= 0) kirim();
    }
    jalankanWaktu();
    setInterval(jalankanWaktu, 1000);

    tampilSoal(sekarang);
</script>
</body>
</html>

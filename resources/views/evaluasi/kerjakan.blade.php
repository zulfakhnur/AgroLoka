<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Evaluasi sedang berlangsung | AgroLoka</title>
    @include('evaluasi._gaya')
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .atas { display: flex; align-items: center; gap: 16px; padding: 10px 20px; background: var(--hijau); color: #fff; position: sticky; top: 0; z-index: 5; }
        .atas .nama { flex: 1; font-size: .9rem; }
        .waktu { font-size: 1.3rem; font-weight: 800; font-variant-numeric: tabular-nums; padding: 4px 14px; border-radius: 8px; background: rgba(255,255,255,.15); }
        .waktu.kritis { background: var(--bad); animation: kedip 1s infinite; }
        @keyframes kedip { 50% { opacity: .6; } }

        .isi { flex: 1; display: grid; grid-template-columns: 1fr 260px; gap: 16px; max-width: 1100px; width: 100%; margin: 16px auto; padding: 0 16px; align-items: start; }
        .nomor-soal { font-size: .85rem; font-weight: 700; color: var(--hijau); }
        .teks-soal { font-size: 1.1rem; line-height: 1.6; margin: 10px 0 18px; }
        .opsi { display: flex; gap: 12px; align-items: flex-start; padding: 12px 14px; margin-bottom: 10px; border: 2px solid var(--hijau-muda); border-radius: 12px; background: #fff; cursor: pointer; font-size: 1rem; }
        .opsi:hover { border-color: var(--hijau); }
        .opsi input { position: absolute; opacity: 0; }
        .huruf { flex: none; width: 30px; height: 30px; border-radius: 50%; display: grid; place-items: center; border: 2px solid var(--hijau); font-weight: 800; color: var(--hijau); }
        .opsi:has(input:checked) { border-color: var(--hijau); background: var(--hijau-muda); }
        .opsi:has(input:checked) .huruf { background: var(--hijau); color: #fff; }
        .opsi:has(input:focus-visible) { outline: 3px solid var(--warn); }

        .bawah { display: flex; gap: 10px; align-items: center; justify-content: space-between; flex-wrap: wrap; margin-top: 18px; }
        .ragu { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 10px; background: #FBEFD9; font-weight: 700; cursor: pointer; }
        .ragu input { width: 18px; height: 18px; accent-color: var(--warn); }
        .simpan { font-size: .8rem; color: #5d6b5f; min-height: 1em; }

        .peta { display: grid; grid-template-columns: repeat(5, 1fr); gap: 6px; margin: 12px 0; }
        .peta button { aspect-ratio: 1; border: 2px solid #CBD5C6; border-radius: 8px; background: #fff; font: inherit; font-weight: 700; cursor: pointer; }
        .peta button.dijawab { background: var(--ok); border-color: var(--ok); color: #fff; }
        .peta button.ragu-ragu { background: var(--warn); border-color: var(--warn); color: #fff; }
        .peta button.sekarang { outline: 3px solid var(--teks); outline-offset: 1px; }
        .keterangan { font-size: .78rem; display: grid; gap: 4px; }
        .keterangan span::before { content: ''; display: inline-block; width: 12px; height: 12px; border-radius: 3px; margin-right: 6px; vertical-align: -1px; border: 2px solid #CBD5C6; }
        .keterangan .k-ok::before { background: var(--ok); border-color: var(--ok); }
        .keterangan .k-ragu::before { background: var(--warn); border-color: var(--warn); }

        .tutup-peta { display: none; }
        dialog { border: 0; border-radius: 16px; padding: 24px; max-width: 420px; width: 92%; }
        dialog::backdrop { background: rgba(25, 45, 32, .6); }

        @media (max-width: 800px) {
            .isi { grid-template-columns: 1fr; }
            .panel-peta { position: fixed; inset: auto 0 0 0; z-index: 10; border-radius: 16px 16px 0 0; transform: translateY(100%); transition: transform .3s; max-height: 70vh; overflow: auto; }
            .panel-peta.buka { transform: none; }
            .tutup-peta { display: inline-block; }
        }
        @media (min-width: 801px) { .buka-peta { display: none; } }
    </style>
</head>
<body data-id="{{ $percobaan->id }}" data-sisa="{{ $sisaDetik }}" data-url-simpan="{{ route('evaluasi.jawab', $percobaan) }}">

<header class="atas">
    <b>🌱 AgroLoka</b>
    <span class="nama">{{ auth()->user()->name }}</span>
    <span class="waktu" id="waktu" aria-live="off" title="Sisa waktu">--:--</span>
</header>

<main class="isi">
    <section class="kartu">
        <div class="nomor-soal" id="nomorSoal"></div>
        <div class="teks-soal" id="teksSoal"></div>
        <div id="daftarOpsi" role="radiogroup" aria-labelledby="teksSoal"></div>

        <div class="bawah">
            <button class="tombol kedua" id="sebelum">← Sebelumnya</button>
            <label class="ragu"><input type="checkbox" id="cekRagu"> Ragu-ragu</label>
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
            <span class="k-ragu">Ragu-ragu</span>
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
    const jawab = {}, ragu = {};
    SOAL.forEach(s => {
        const j = tersimpan[s.id];
        jawab[s.id] = j ? j.jawaban : null;
        ragu[s.id] = j ? !!j.ragu : false;
    });

    let sekarang = 0;
    try { sekarang = Math.min(SOAL.length - 1, Number(sessionStorage.getItem(KUNCI_SIMPAN)) || 0); } catch (e) {}
    let sedangKirim = false;
    let waktuHabis = false;


    /* ===== Tampilkan soal ===== */
    function tampilSoal(i) {
        sekarang = i;
        try { sessionStorage.setItem(KUNCI_SIMPAN, i); } catch (e) {}
        const s = SOAL[i];

        $('#nomorSoal').textContent = `Soal ${i + 1} dari ${SOAL.length}`;
        $('#teksSoal').textContent = s.teks;
        $('#daftarOpsi').innerHTML = Object.entries(s.opsi).map(([huruf, teks]) => `
            <label class="opsi">
                <input type="radio" name="opsi" value="${huruf}" ${jawab[s.id] === huruf ? 'checked' : ''}>
                <span class="huruf">${huruf}</span><span></span>
            </label>`).join('');
        // Teks opsi diisi lewat textContent agar aman
        document.querySelectorAll('.opsi').forEach((el, k) => el.lastElementChild.textContent = Object.values(s.opsi)[k]);
        document.querySelectorAll('.opsi input').forEach(r => r.onchange = () => { jawab[s.id] = r.value; simpan(s.id); });

        $('#cekRagu').checked = ragu[s.id];
        $('#sebelum').disabled = i === 0;
        $('#sebelum').style.visibility = i === 0 ? 'hidden' : 'visible';
        $('#sesudah').textContent = i === SOAL.length - 1 ? 'Selesai →' : 'Selanjutnya →';
        perbaruiPeta();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function perbaruiPeta() {
        $('#peta').innerHTML = SOAL.map((s, i) => {
            const kelas = [ragu[s.id] ? 'ragu-ragu' : jawab[s.id] ? 'dijawab' : '', i === sekarang ? 'sekarang' : ''].join(' ');
            return `<button class="${kelas}" data-i="${i}" aria-label="Soal ${i + 1}">${i + 1}</button>`;
        }).join('');
        document.querySelectorAll('#peta button').forEach(b => b.onclick = () => { tampilSoal(Number(b.dataset.i)); $('#panelPeta').classList.remove('buka'); });
    }

    $('#sebelum').onclick = () => sekarang > 0 && tampilSoal(sekarang - 1);
    $('#sesudah').onclick = () => sekarang < SOAL.length - 1 ? tampilSoal(sekarang + 1) : bukaKonfirmasi();
    $('#cekRagu').onchange = e => { ragu[SOAL[sekarang].id] = e.target.checked; perbaruiPeta(); simpan(SOAL[sekarang].id); };
    $('#bukaPeta').onclick = () => $('#panelPeta').classList.add('buka');
    $('#tutupPeta').onclick = () => $('#panelPeta').classList.remove('buka');


    /* ===== Simpan otomatis ke server ===== */
    const antrean = new Set();   // soal yang belum berhasil tersimpan

    async function simpan(id) {
        antrean.add(id);
        $('#statusSimpan').textContent = 'Menyimpan…';
        perbaruiPeta();
        try {
            const res = await fetch(URL_SIMPAN, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ pertanyaan_id: id, jawaban: jawab[id], ragu: ragu[id] })
            });
            if (res.status === 409) { waktuHabis = true; antrean.delete(id); return kirim(); }
            if (!res.ok) throw new Error(res.status);
            antrean.delete(id);
            $('#statusSimpan').textContent = antrean.size ? 'Menyimpan…' : '✓ Jawaban tersimpan';
        } catch (e) {
            $('#statusSimpan').textContent = '⚠️ Gagal menyimpan. Periksa koneksi, akan dicoba lagi.';
        }
    }

    // Coba ulang jawaban yang gagal tersimpan setiap 5 detik
    setInterval(() => antrean.forEach(id => simpan(id)), 5000);


    /* ===== Kirim ===== */
    function bukaKonfirmasi() {
        const dijawab = SOAL.filter(s => jawab[s.id]).length;
        const raguRagu = SOAL.filter(s => ragu[s.id]).length;
        const belum = SOAL.length - dijawab;
        $('#ringkasanKirim').innerHTML = `Sudah dijawab: <b>${dijawab}</b> dari ${SOAL.length} soal.`
            + (belum ? `<br><span style="color:var(--bad)">Belum dijawab: <b>${belum}</b> soal.</span>` : '')
            + (raguRagu ? `<br><span style="color:#A06C10">Ditandai ragu-ragu: <b>${raguRagu}</b> soal.</span>` : '');
        $('#dialogKirim').showModal();
    }

    async function kirim() {
        if (sedangKirim) return;
        sedangKirim = true;
        $('#yakinKirim').disabled = true;
        $('#yakinKirim').textContent = 'Mengirim…';

        // Coba simpan ulang jawaban yang tertunda, maksimal 3 kali
        for (let i = 0; i < 3 && antrean.size; i++) {
            await Promise.all([...antrean].map(id => simpan(id)));
        }

        // Masih ada yang belum tersimpan dan waktu belum habis: jangan kirim dulu
        if (antrean.size && !waktuHabis && sisa > 0) {
            sedangKirim = false;
            $('#yakinKirim').disabled = false;
            $('#yakinKirim').textContent = 'Ya, Kirim';
            $('#ringkasanKirim').innerHTML = '<span style="color:var(--bad)"><b>Sebagian jawaban belum tersimpan.</b> Periksa koneksi internet, lalu tekan Kirim lagi.</span>';
            return;
        }

        $('#formKirim').submit();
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

    // Peringatan kalau halaman ditutup sebelum dikirim
    window.addEventListener('beforeunload', e => { if (!sedangKirim) { e.preventDefault(); e.returnValue = ''; } });

    tampilSoal(sekarang);
</script>
</body>
</html>

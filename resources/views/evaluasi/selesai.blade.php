<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Evaluasi Terkirim | AgroLoka</title>
    <link rel="stylesheet" href="{{ asset('css/evaluasi.css') }}?v={{ filemtime(public_path('css/evaluasi.css')) }}">
</head>
<body>
@php $lulus = $percobaan->nilai >= $percobaan->evaluasi->batas_lulus; @endphp
<div class="tengah">
    <div class="kartu" style="text-align:center">
        <div style="font-size:3.5rem">✅</div>
        <h1 style="margin:8px 0">Evaluasi berhasil dikirim</h1>
        <p>Terima kasih, <b>{{ $percobaan->user->name }}</b>. Jawabanmu sudah tersimpan dan nilainya sudah tercatat.</p>

        <div style="display:flex;gap:12px;justify-content:center;margin:24px 0;flex-wrap:wrap">
            <div class="kartu" style="padding:16px 24px;background:var(--hijau-muda)">
                <div style="font-size:.85rem">Nilai</div>
                <div style="font-size:2.4rem;font-weight:800">{{ rtrim(rtrim(number_format($percobaan->nilai, 2, ',', ''), '0'), ',') }}</div>
            </div>
            <div class="kartu" style="padding:16px 24px;background:var(--hijau-muda)">
                <div style="font-size:.85rem">Jawaban benar</div>
                <div style="font-size:2.4rem;font-weight:800">{{ $percobaan->jumlah_benar }}/{{ $percobaan->jumlah_soal }}</div>
            </div>
        </div>

        <p class="status {{ $lulus ? 'lulus' : 'gagal' }}">
            {{ $lulus ? 'Selamat, kamu mencapai batas lulus.' : 'Nilai belum mencapai batas lulus (' . $percobaan->evaluasi->batas_lulus . ').' }}
        </p>
        <p style="font-size:.85rem;color:#5d6b5f">Dikirim {{ $percobaan->waktu_selesai->translatedFormat('d F Y, H:i') }}</p>

        <a class="tombol" href="{{ route('dashboard') }}">🏠 Kembali ke Dashboard</a>
    </div>
</div>
</body>
</html>

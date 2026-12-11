<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Evaluasi | AgroLoka</title>
    @include('evaluasi._gaya')
</head>
<body>
<div class="tengah">
    <div class="kartu">
        <h1 style="margin-top:0">📝 {{ $evaluasi->judul ?? 'Evaluasi Akhir' }}</h1>
        <p>Peserta: <b>{{ auth()->user()->name }}</b></p>

        <table style="width:100%;border-collapse:collapse;margin:12px 0">
            <tr><td style="padding:6px 0">Jumlah soal</td><td><b>{{ $jumlahSoal }} soal pilihan ganda</b></td></tr>
            <tr><td style="padding:6px 0">Waktu</td><td><b>{{ $evaluasi->durasi_menit }} menit</b></td></tr>
            <tr><td style="padding:6px 0">Batas lulus</td><td><b>{{ $evaluasi->batas_lulus }}</b></td></tr>
        </table>

        <h3>Petunjuk</h3>
        @if ($evaluasi->petunjuk)
            <p>{!! nl2br(e($evaluasi->petunjuk)) !!}</p>
        @else
            <ol>
                <li>Evaluasi hanya dapat dikerjakan <b>satu kali</b>.</li>
                <li>Waktu mulai berjalan saat kamu menekan <b>Mulai Evaluasi</b> dan tetap berjalan walaupun halaman ditutup.</li>
                <li>Jawaban tersimpan otomatis setiap kali kamu memilih.</li>
                <li>Tandai <b>Ragu-ragu</b> untuk soal yang ingin kamu periksa lagi.</li>
                <li>Saat waktu habis, jawaban yang sudah tersimpan akan dikirim otomatis.</li>
            </ol>
        @endif

        <form method="POST" action="{{ route('evaluasi.mulai') }}" style="margin-top:20px">
            @csrf
            <button class="tombol" type="submit">{{ $sedangBerjalan ? '▶ Lanjutkan Evaluasi' : '▶ Mulai Evaluasi' }}</button>
            <a class="tombol kedua" href="{{ route('beranda') }}">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>

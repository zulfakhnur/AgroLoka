@extends('guru.layout')

@section('judul', 'Kelola Soal Evaluasi')

@push('gaya')
<style>
    .alert.peringatan { background: #fdf1de; color: #9a6410; }
</style>
@endpush

@section('isi')
    <h1>Kelola Soal Evaluasi</h1>
    <p class="sub">Ubah isi soal evaluasi akhir ({{ $jumlah }} soal). Menambah dan menghapus soal dikunci agar nilai siswa tetap konsisten.</p>

    @if(session('sukses')) <div class="alert ok">{{ session('sukses') }}</div> @endif
    @if(session('catatan')) <div class="alert peringatan">{{ session('catatan') }}</div> @endif

    @if($info['berjalan'] > 0)
        <div class="alert peringatan">{{ $info['berjalan'] }} siswa sedang mengerjakan evaluasi. Sebaiknya ubah soal di luar jam pengerjaan.</div>
    @endif
    @if($info['selesai'] > 0)
        <div class="alert peringatan">{{ $info['selesai'] }} siswa sudah menyelesaikan evaluasi. Mengubah kunci jawaban tidak menghitung ulang nilai yang sudah tersimpan.</div>
    @endif

    {{-- Tab bab --}}
    <div class="tabs">
        @for($i = 1; $i <= 5; $i++)
            <a href="{{ route('guru.soal-evaluasi.index', ['bab' => $i]) }}" class="{{ $bab === $i ? 'aktif' : '' }}">
                Bab {{ $i }}
            </a>
        @endfor
    </div>

    <p class="petunjuk" style="margin:-8px 0 14px">
        Bab {{ $bab }}: {{ $babAll[sprintf('%02d', $bab)]['judul'] ?? '-' }}
    </p>

    <div class="card">
        <table>
            <thead>
                <tr><th>No</th><th>Pertanyaan</th><th>Kunci</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($daftar as $s)
                    <tr>
                        <td>{{ $s->urutan }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($s->pertanyaan, 150) }}</td>
                        <td><span class="badge pg">{{ $s->kunci_jawaban }}</span></td>
                        <td class="aksi">
                            <a class="btn terang kecil" href="{{ route('guru.soal-evaluasi.edit', $s) }}">Ubah</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="kosong">Belum ada soal pada bab ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
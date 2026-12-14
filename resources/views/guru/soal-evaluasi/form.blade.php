@extends('guru.layout')

@section('judul', 'Ubah Soal Evaluasi')

@push('gaya')
<style>
    .alert.peringatan { background: #fdf1de; color: #9a6410; }
</style>
@endpush

@section('isi')
    <h1>Ubah Soal Evaluasi</h1>
    <p class="sub">Bab {{ $bab }} · Soal nomor {{ $soal->urutan }}</p>

    @if($errors->any())
        <div class="alert err">
            <ul>
                @foreach($errors->all() as $galat)
                    <li>{{ $galat }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($info['berjalan'] > 0)
        <div class="alert peringatan">{{ $info['berjalan'] }} siswa sedang mengerjakan evaluasi. Sebaiknya ubah soal di luar jam pengerjaan.</div>
    @endif
    @if($info['selesai'] > 0)
        <div class="alert peringatan">{{ $info['selesai'] }} siswa sudah menyelesaikan evaluasi. Mengubah kunci jawaban tidak menghitung ulang nilai yang sudah tersimpan.</div>
    @endif

    <form method="POST" action="{{ route('guru.soal-evaluasi.update', $soal) }}" class="form-card">
        @csrf
        @method('PUT')

        <label class="judul" for="pertanyaan">Pertanyaan</label>
        <textarea name="pertanyaan" id="pertanyaan" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>

        <label class="judul">Pilihan jawaban <small>(pilih lingkaran di kanan untuk menandai kunci jawaban yang benar)</small></label>
        @foreach($soal->opsi as $huruf => $teks)
            <div class="opsi">
                <span class="huruf">{{ $huruf }}</span>
                <input type="text" name="opsi[{{ $huruf }}]" value="{{ old('opsi.' . $huruf, $teks) }}" required>
                <input type="radio" name="kunci" value="{{ $huruf }}" title="Kunci jawaban"
                        {{ old('kunci', $soal->kunci_jawaban) === $huruf ? 'checked' : '' }}>
            </div>
        @endforeach
        <p class="petunjuk">Jumlah pilihan ({{ count($soal->opsi) }}) tidak dapat diubah.</p>

        <div class="form-aksi">
            <button type="submit" class="btn">Simpan perubahan</button>
            <a class="btn terang" href="{{ route('guru.soal-evaluasi.index', ['bab' => $bab]) }}">Batal</a>
        </div>
    </form>
@endsection
@extends('guru.layout')

@section('judul', $soal->exists ? 'Ubah Soal' : 'Tambah Soal')

@section('isi')
    @php
        $huruf   = ['A', 'B', 'C', 'D'];
        $jenis   = old('jenis', $soal->exists ? $soal->jenis : 'pilihan_ganda');
        $pilihan = old('pilihan', $soal->pilihan ?? []);
        $kata    = old('kata_kunci', implode(', ', $soal->kata_kunci ?? []));
        $benar   = old('jawaban_benar', $soal->jawaban_benar);
    @endphp

    <h1>{{ $soal->exists ? 'Ubah Soal' : 'Tambah Soal' }}</h1>
    <p class="sub">Bab {{ $soal->bab }}: {{ $judulBab }}</p>

    @if($errors->any())
        <div class="alert err">
            <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="form-card" method="POST"
          action="{{ $soal->exists ? route('guru.soal.update', $soal) : route('guru.soal.store') }}">
        @csrf
        @if($soal->exists) @method('PUT') @endif

        <input type="hidden" name="bab" value="{{ old('bab', $soal->bab) }}">

        <label class="judul" for="jenis">Jenis soal</label>
        <select name="jenis" id="jenis">
            <option value="pilihan_ganda" @selected($jenis === 'pilihan_ganda')>Pilihan ganda (4 pilihan)</option>
            <option value="essay" @selected($jenis === 'essay')>Essay singkat (isian)</option>
        </select>

        <label class="judul" for="pertanyaan">Pertanyaan</label>
        <textarea name="pertanyaan" id="pertanyaan" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>

        <div id="blok-pg">
            <label class="judul">Pilihan jawaban
                <small>(pilih bulatan di sebelah kiri untuk menandai jawaban yang benar)</small>
            </label>
            @foreach($huruf as $i => $h)
                <div class="opsi">
                    <input type="radio" name="jawaban_benar" value="{{ $i }}" title="Jawaban benar"
                           @checked((string) $benar === (string) $i)>
                    <span class="huruf">{{ $h }}</span>
                    <input type="text" name="pilihan[{{ $i }}]" value="{{ $pilihan[$i] ?? '' }}"
                           placeholder="Isi pilihan {{ $h }}" maxlength="300">
                </div>
            @endforeach
        </div>

        <div id="blok-essay">
            <label class="judul" for="jawaban_essay">Kunci jawaban
                <small>(ditampilkan ke siswa saat pembahasan)</small>
            </label>
            <input type="text" name="jawaban_essay" id="jawaban_essay" maxlength="200"
                   value="{{ old('jawaban_essay', $soal->jawaban_essay) }}" placeholder="Contoh: 30 cm">

            <label class="judul" for="kata_kunci">Kata kunci yang dianggap benar
                <small>(pisahkan dengan koma)</small>
            </label>
            <input type="text" name="kata_kunci" id="kata_kunci" maxlength="300"
                   value="{{ $kata }}" placeholder="Contoh: 30, tiga puluh">
            <p class="petunjuk">
                Jawaban siswa dianggap benar bila memuat salah satu kata kunci. Huruf besar/kecil diabaikan.
                Pilih kata kunci yang spesifik (misalnya "gulma", bukan "tidak").
            </p>
        </div>

        <label class="judul" for="pembahasan">Pembahasan <small>(opsional, tampil setelah siswa menjawab)</small></label>
        <textarea name="pembahasan" id="pembahasan">{{ old('pembahasan', $soal->pembahasan) }}</textarea>

        <div class="form-aksi">
            <button type="submit" class="btn">Simpan</button>
            <a class="btn terang" href="{{ route('guru.soal.index', ['bab' => $soal->bab]) }}">Batal</a>
        </div>
    </form>
@endsection

@push('skrip')
<script>
    const jenis = document.getElementById('jenis');
    const blokPg = document.getElementById('blok-pg');
    const blokEssay = document.getElementById('blok-essay');

    function tampil() {
        const pg = jenis.value === 'pilihan_ganda';
        blokPg.style.display = pg ? '' : 'none';
        blokEssay.style.display = pg ? 'none' : '';
    }

    jenis.addEventListener('change', tampil);
    tampil();
</script>
@endpush
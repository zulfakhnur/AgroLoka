@extends('guru.layout')

@section('judul', 'Kelola Soal Latihan')

@section('isi')
    @php $huruf = ['A', 'B', 'C', 'D']; @endphp

    <h1>Kelola Soal Latihan</h1>
    <p class="sub">Perubahan di sini langsung dipakai siswa pada latihan soal. Tidak perlu mengubah kode.</p>
    <p class="petunjuk" style="margin:-14px 0 18px">Tombol "Pratinjau tampilan siswa" membuka latihan seperti yang dilihat siswa. Kamu tetap login sebagai guru,dan nilai dari pratinjau tidak ikut direkap.</p>
    @if(session('sukses')) <div class="alert ok">{{ session('sukses') }}</div> @endif
    @if(session('galat'))  <div class="alert err">{{ session('galat') }}</div> @endif

    <div class="tabs">
        @foreach($babAll as $kode => $b)
            <a href="{{ route('guru.soal.index', ['bab' => $kode]) }}" class="{{ $kode === $bab ? 'aktif' : '' }}">
                Bab {{ $kode }}: {{ $b['judul'] }}
                <small>{{ $jumlah[$kode] ?? 0 }} soal</small>
            </a>
        @endforeach
    </div>

    <div class="bar">
        <strong>{{ $babAll[$bab]['judul'] }} ({{ $daftar->count() }} soal)</strong>
        <div>
            <a class="btn terang" href="{{ route('agroloka.soal.mulai', $bab) }}" target="_blank" title="Membuka latihan dengan tampilan siswa. Nilai guru tidak disimpan.">▶ Pratinjau tampilan siswa</a>
            <a class="btn" href="{{ route('guru.soal.create', ['bab' => $bab]) }}">+ Tambah soal</a>
        </div>
    </div>

    <div class="card">
        @if($daftar->isEmpty())
            <div class="kosong">Belum ada soal di bab ini. Siswa akan memakai soal cadangan dari config.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Pertanyaan</th>
                        <th style="width:130px">Jenis</th>
                        <th style="width:190px">Jawaban benar</th>
                        <th style="width:150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftar as $i => $s)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($s->pertanyaan, 110) }}</td>
                            <td>
                                @if($s->jenis === 'essay')
                                    <span class="badge es">Essay</span>
                                @else
                                    <span class="badge pg">Pilihan ganda</span>
                                @endif
                            </td>
                            <td>
                                @if($s->jenis === 'essay')
                                    {{ $s->jawaban_essay }}
                                @else
                                    {{ $huruf[$s->jawaban_benar] ?? '-' }}.
                                    {{ \Illuminate\Support\Str::limit($s->pilihan[$s->jawaban_benar] ?? '', 40) }}
                                @endif
                            </td>
                            <td class="aksi">
                                <a class="btn terang kecil" href="{{ route('guru.soal.edit', $s) }}">Ubah</a>
                                <form method="POST" action="{{ route('guru.soal.destroy', $s) }}"
                                      onsubmit="return confirm('Hapus soal nomor {{ $i + 1 }}? Soal yang dihapus tidak bisa dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn merah kecil">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
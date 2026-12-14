@extends('guru.layout')

@section('judul', 'Kelola Soal Latihan')

{{-- Gaya (CSS) khusus halaman ini --}}
@push('gaya')
<style>
/* ==========================================================
   Gaya halaman Kelola Soal Latihan (panel guru)
   Warna dasar (--green, --line, dll.) diambil dari layout guru.
   ========================================================== */

/* ---------- Bagian atas halaman ---------- */
.kepala {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 20px;
}
/* teks judul boleh menyempit dan turun baris, supaya tombol tetap di kanan */
.kepala > div:first-child {
    flex: 1 1 320px;
}
.tombol-atas {
    display: flex;
    align-items: flex-start;
    flex: none;
    gap: 8px;
}
.info {
    background: #fbf6ea;
    border: 1px solid #f0e2c0;
    border-radius: 12px;
    padding: 10px 14px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 600;
    color: #7a5b1c;
}

/* ---------- Dua kolom: bab (kiri) dan soal (kanan) ---------- */
.dua-kolom {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 22px;
    align-items: start;
}

/* ---------- Daftar bab di kiri ---------- */
.daftar-bab {
    position: sticky;
    top: 20px;
}
.daftar-bab h3 {
    font-size: 13px;
    color: var(--muted);
    margin: 0 10px 8px;
}
.bab {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 12px;
    margin-bottom: 4px;
    border-radius: 12px;
    color: var(--text);
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
}
.bab:hover {
    background: #e9eee6;
}
.bab .jumlah {
    font-size: 12px;
    color: var(--muted);
}
/* bab yang sedang dibuka */
.bab.aktif {
    background: var(--green);
    color: #fff;
}
.bab.aktif .jumlah {
    color: var(--gold);
}

/* ---------- Judul bagian soal ---------- */
.judul-bab {
    font-size: 20px;
    font-weight: 900;
    color: var(--green-dark);
}
.ringkasan {
    font-size: 13px;
    font-weight: 700;
    color: var(--muted);
    margin: 3px 0 14px;
}

/* ---------- Kolom cari dan tombol filter ---------- */
.alat {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
}
.kolom-cari {
    flex: 1;
    max-width: 380px;
    padding: 10px 14px;
    border: 1.5px solid var(--line);
    border-radius: 12px;
    font: 600 14px 'Nunito', sans-serif;
}
.kolom-cari:focus {
    outline: none;
    border-color: var(--green);
}
.filter {
    display: flex;
    background: #e9eee6;
    border-radius: 12px;
    padding: 4px;
}
.filter button {
    border: 0;
    background: none;
    padding: 7px 14px;
    border-radius: 9px;
    cursor: pointer;
    font: 800 13px 'Nunito', sans-serif;
    color: var(--muted);
}
/* tombol filter yang sedang dipilih */
.filter button.dipilih {
    background: #fff;
    color: var(--green-dark);
}

/* ---------- Daftar soal ---------- */
.kotak-soal {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    overflow: hidden;
}
.soal {
    border-top: 1px solid var(--line);
}
.soal:first-child {
    border-top: 0;
}
.soal-atas {
    display: flex;
    gap: 12px;
    padding: 14px 16px;
}
.soal-atas:hover {
    background: #fafcf9;
}
.nomor {
    width: 28px;
    flex: none;
    font-size: 13px;
    font-weight: 900;
    color: var(--muted);
}
.teks {
    flex: 1;
    min-width: 0;
}

/* tombol berisi pertanyaan (diklik untuk lihat detail) */
.pertanyaan {
    display: block;
    width: 100%;
    padding: 0;
    border: 0;
    background: none;
    text-align: left;
    cursor: pointer;
    font: 700 14px 'Nunito', sans-serif;
    color: var(--text);
    line-height: 1.5;
}

/* baris kunci jawaban di bawah pertanyaan */
.kunci {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 6px;
    font-size: 13px;
    font-weight: 700;
}
.huruf-kunci {
    width: 22px;
    height: 22px;
    border-radius: 7px;
    background: var(--green);
    color: #fff;
    display: grid;
    place-items: center;
    font-size: 12px;
    font-weight: 900;
}

/* tombol Ubah dan Hapus */
.aksi {
    display: flex;
    gap: 6px;
    align-items: flex-start;
}
.aksi form {
    margin: 0;
}

/* ---------- Detail soal (tersembunyi sampai diklik) ---------- */
.detail {
    display: none;
    padding: 0 16px 16px 56px;
}
.soal.terbuka .detail {
    display: block;
}
.pilihan {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    max-width: 720px;
}
.opsi-detail {
    display: flex;
    gap: 10px;
    padding: 9px 12px;
    border: 1.5px solid var(--line);
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
}
.opsi-detail b {
    width: 22px;
    height: 22px;
    flex: none;
    border-radius: 6px;
    background: #eef1ec;
    color: var(--muted);
    display: grid;
    place-items: center;
    font-size: 12px;
}
/* pilihan yang jadi jawaban benar */
.opsi-detail.benar {
    border-color: #8fbf98;
    background: #f1f8f1;
}
.opsi-detail.benar b {
    background: var(--green);
    color: #fff;
}
.kata-kunci span {
    display: inline-block;
    margin: 6px 6px 0 0;
    padding: 3px 10px;
    border-radius: 99px;
    background: var(--green-light);
    color: var(--green);
    font-size: 12px;
    font-weight: 800;
}

/* pesan kalau hasil pencarian kosong */
.tidak-ada {
    display: none;
    padding: 30px;
    text-align: center;
    color: var(--muted);
    font-weight: 700;
}

/* ---------- Layar kecil (HP / tablet) ---------- */
@media (max-width: 1000px) {
    .dua-kolom {
        grid-template-columns: 1fr;
    }
    .daftar-bab {
        position: static;
    }
    .pilihan {
        grid-template-columns: 1fr;
    }
    .detail {
        padding-left: 16px;
    }
}
</style>
@endpush

@section('isi')

    {{-- Siapkan data kecil yang dipakai di bawah --}}
    @php
        $huruf  = ['A', 'B', 'C', 'D'];
        $jumlahPG    = $daftar->where('jenis', 'pilihan_ganda')->count();
        $jumlahEssay = $daftar->where('jenis', 'essay')->count();
    @endphp

    {{-- ===== Bagian atas: judul dan tombol ===== --}}
    <div class="kepala">
        <div>
            <h1>Kelola Soal Latihan</h1>
            <p class="sub">Dapat Melakukan Pengubah Soal Melalui Halaman Ini.</p>
        </div>
        <div class="tombol-atas">
            <a class="btn terang" href="{{ route('agroloka.soal.mulai', $bab) }}" target="_blank">▶ Pratinjau tampilan siswa</a>
            <a class="btn" href="{{ route('guru.soal.create', ['bab' => $bab]) }}">+ Tambah soal</a>
        </div>
    </div>

    <div class="info">
        Tombol "Pratinjau tampilan siswa" membuka latihan seperti yang dilihat siswa.
        Kamu tetap login sebagai guru, dan nilai dari pratinjau tidak ikut direkap.
    </div>

    {{-- ===== Pesan sukses / gagal dari controller ===== --}}
    @if(session('sukses')) <div class="alert ok">{{ session('sukses') }}</div> @endif
    @if(session('galat'))  <div class="alert err">{{ session('galat') }}</div> @endif

    <div class="dua-kolom">

        {{-- ===== KIRI: daftar bab ===== --}}
        <nav class="daftar-bab">
            <h3>Pilih bab</h3>
            @foreach($babAll as $kode => $b)
                <a class="bab {{ $kode === $bab ? 'aktif' : '' }}"
                   href="{{ route('guru.soal.index', ['bab' => $kode]) }}">
                    <span>{{ $b['judul'] }}</span>
                    <span class="jumlah">{{ $jumlah[$kode] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        {{-- ===== KANAN: daftar soal ===== --}}
        <section>
            <div class="judul-bab">Bab {{ $bab }}: {{ $babAll[$bab]['judul'] }}</div>
            <p class="ringkasan">
                {{ $daftar->count() }} soal · {{ $jumlahPG }} pilihan ganda · {{ $jumlahEssay }} essay
            </p>

            @if($daftar->isEmpty())
                {{-- Kalau belum ada soal --}}
                <div class="kotak-soal">
                    <div class="kosong">Belum ada soal di bab ini. Siswa akan memakai soal cadangan dari config.</div>
                </div>
            @else
                {{-- Kolom cari dan filter --}}
                <div class="alat">
                    <input type="text" id="kolomCari" class="kolom-cari"
                           placeholder="Cari pertanyaan atau jawaban..." oninput="saringSoal()">
                    <div class="filter">
                        <button type="button" class="dipilih" id="f-semua"  onclick="pilihFilter('semua')">Semua</button>
                        <button type="button" id="f-pilihan_ganda" onclick="pilihFilter('pilihan_ganda')">Pilihan ganda</button>
                        <button type="button" id="f-essay" onclick="pilihFilter('essay')">Essay</button>
                    </div>
                </div>

                <div class="kotak-soal">
                    @foreach($daftar as $i => $s)
                        @php
                            // Ambil teks jawaban benar (beda untuk essay dan pilihan ganda)
                            if ($s->jenis === 'essay') {
                                $jawabanBenar = $s->jawaban_essay;
                            } else {
                                $jawabanBenar = $s->pilihan[$s->jawaban_benar] ?? '';
                            }
                            // Gabungan teks untuk fitur cari (huruf kecil semua)
                            $teksCari = strtolower($s->pertanyaan . ' ' . $jawabanBenar);
                        @endphp

                        <div class="soal" data-jenis="{{ $s->jenis }}" data-cari="{{ $teksCari }}">

                            <div class="soal-atas">
                                <div class="nomor">{{ $i + 1 }}</div>

                                <div class="teks">
                                    {{-- Klik pertanyaan untuk buka / tutup detail --}}
                                    <button type="button" class="pertanyaan" onclick="bukaTutup(this)">
                                        {{ \Illuminate\Support\Str::limit($s->pertanyaan, 140) }}
                                    </button>

                                    <div class="kunci">
                                        @if($s->jenis === 'essay')
                                            <span class="badge es">Essay</span>
                                        @else
                                            <span class="huruf-kunci">{{ $huruf[$s->jawaban_benar] ?? '-' }}</span>
                                        @endif
                                        <span>{{ \Illuminate\Support\Str::limit($jawabanBenar, 70) }}</span>
                                    </div>
                                </div>

                                {{-- Tombol Ubah dan Hapus --}}
                                <div class="aksi">
                                    <a class="btn terang kecil" href="{{ route('guru.soal.edit', $s) }}">Ubah</a>
                                    <form method="POST" action="{{ route('guru.soal.destroy', $s) }}"
                                          onsubmit="return confirm('Hapus soal nomor {{ $i + 1 }}? Soal yang dihapus tidak bisa dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn merah kecil">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            {{-- Detail (muncul kalau pertanyaan diklik) --}}
                            <div class="detail">
                                @if($s->jenis === 'essay')
                                    <div class="kata-kunci">
                                        <small>Kata kunci penilaian:</small><br>
                                        @forelse($s->kata_kunci ?? [] as $kata)
                                            <span>{{ $kata }}</span>
                                        @empty
                                            <small>Belum ada kata kunci.</small>
                                        @endforelse
                                    </div>
                                @else
                                    <div class="pilihan">
                                        @foreach($s->pilihan as $n => $teksPilihan)
                                            <div class="opsi-detail {{ $n === $s->jawaban_benar ? 'benar' : '' }}">
                                                <b>{{ $huruf[$n] ?? '?' }}</b>
                                                <span>{{ $teksPilihan }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                        </div>
                    @endforeach

                    <div class="tidak-ada" id="tidakAda">Tidak ada soal yang cocok dengan pencarian.</div>
                </div>
            @endif
        </section>
    </div>
@endsection

@push('skrip')
<script>
    // Filter yang sedang aktif: 'semua', 'pilihan_ganda', atau 'essay'
    var filterAktif = 'semua';

    // Buka atau tutup detail satu soal
    function bukaTutup(tombol) {
        var kotakSoal = tombol.closest('.soal');
        kotakSoal.classList.toggle('terbuka');
    }

    // Dipanggil saat tombol filter ditekan
    function pilihFilter(jenis) {
        filterAktif = jenis;

        // pindahkan tanda "dipilih" ke tombol yang baru
        document.getElementById('f-semua').classList.remove('dipilih');
        document.getElementById('f-pilihan_ganda').classList.remove('dipilih');
        document.getElementById('f-essay').classList.remove('dipilih');
        document.getElementById('f-' + jenis).classList.add('dipilih');

        saringSoal();
    }

    // Tampilkan hanya soal yang cocok dengan kata pencarian dan filter
    function saringSoal() {
        var kata = document.getElementById('kolomCari').value.toLowerCase();
        var semuaSoal = document.querySelectorAll('.soal');
        var jumlahTampil = 0;

        for (var i = 0; i < semuaSoal.length; i++) {
            var soal = semuaSoal[i];

            var cocokJenis = (filterAktif === 'semua' || soal.dataset.jenis === filterAktif);
            var cocokKata  = soal.dataset.cari.indexOf(kata) !== -1;

            if (cocokJenis && cocokKata) {
                soal.style.display = '';
                jumlahTampil++;
            } else {
                soal.style.display = 'none';
            }
        }

        // tampilkan pesan kalau tidak ada yang cocok
        var pesan = document.getElementById('tidakAda');
        pesan.style.display = (jumlahTampil === 0) ? 'block' : 'none';
    }
</script>
@endpush
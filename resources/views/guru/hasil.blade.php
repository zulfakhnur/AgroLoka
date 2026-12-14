@extends('guru.layout')

@section('judul', 'Hasil Belajar')

@push('gaya')
<style>
    .ringkas { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px; margin-bottom: 16px; }
    .ringkas .kotak { background: #fff; border: 1px solid var(--line); border-radius: 14px; padding: 14px 16px; }
    .ringkas small { display: block; color: var(--muted); font-weight: 700; font-size: 12px; }
    .ringkas strong { font-size: 24px; font-weight: 900; color: var(--green-dark); }

    .saring { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; margin-bottom: 14px; }
    .saring label { display: block; font-size: 12px; font-weight: 800; color: var(--muted); margin-bottom: 4px; }
    .saring select, .saring input[type=text] { width: auto; min-width: 210px; }

    .badge.lulus { background: var(--green-light); color: var(--green); }
    .badge.belum { background: var(--red-light); color: var(--red); }

    .halaman { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px;
               margin-top: 14px; font-weight: 700; color: var(--muted); font-size: 14px; }
    .btn.mati { opacity: .4; pointer-events: none; }
    .catatan { font-size: 13px; color: var(--muted); font-weight: 600; margin: -4px 0 18px; }
</style>
@endpush

@section('isi')
    <h1>Hasil Belajar</h1>
    <p class="sub">Nilai latihan dan evaluasi seluruh siswa.</p>

    {{-- Tombol ekspor: selalu memuat SELURUH data, tidak terpengaruh penyaringan di bawah --}}
    <div class="bar">
        <div>
            <a class="btn" href="{{ route('guru.nilai.ekspor') }}">📥 Unduh Rekap Lengkap (Excel)</a>
            <a class="btn terang" href="{{ route('guru.latihan.ekspor') }}">Nilai Latihan (Excel)</a>
            <a class="btn terang" href="{{ route('guru.evaluasi.ekspor') }}">Nilai Evaluasi (Excel)</a>
        </div>
    </div>
    <p class="catatan">File Excel memuat seluruh data, bukan hanya yang sedang ditampilkan di tabel.</p>

    {{-- Tab --}}
    <div class="tabs">
        <a href="{{ route('guru.hasil', ['tab' => 'latihan']) }}" class="{{ $tab === 'latihan' ? 'aktif' : '' }}">Nilai Latihan</a>
        <a href="{{ route('guru.hasil', ['tab' => 'evaluasi']) }}" class="{{ $tab === 'evaluasi' ? 'aktif' : '' }}">Nilai Evaluasi</a>
    </div>

    {{-- Ringkasan --}}
    <div class="ringkas">
        <div class="kotak"><small>{{ $tab === 'latihan' ? 'Percobaan tercatat' : 'Evaluasi selesai' }}</small><strong>{{ number_format($ringkas['percobaan']) }}</strong></div>
        <div class="kotak"><small>Siswa</small><strong>{{ number_format($ringkas['siswa']) }}</strong></div>
        <div class="kotak"><small>Rata-rata nilai</small><strong>{{ number_format($ringkas['rata'], 1) }}</strong></div>
        @if($tab === 'evaluasi')
            <div class="kotak"><small>Lulus</small><strong>{{ number_format($ringkas['lulus']) }}</strong></div>
        @endif
    </div>

    {{-- Penyaringan --}}
    <form method="GET" action="{{ route('guru.hasil') }}" class="saring">
        <input type="hidden" name="tab" value="{{ $tab }}">

        @if($tab === 'latihan')
            <div>
                <label for="bab">Sub bab</label>
                <select name="bab" id="bab">
                    <option value="">Semua sub bab</option>
                    @foreach($daftarBab as $kode => $judul)
                        <option value="{{ $kode }}" @selected($bab === (string) $kode)>{{ (int) $kode }}. {{ $judul }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        <div>
            <label for="q">Cari siswa</label>
            <input type="text" name="q" id="q" value="{{ $q }}" placeholder="Nama atau email">
        </div>

        <button type="submit" class="btn">Terapkan</button>
        <a class="btn terang" href="{{ route('guru.hasil', ['tab' => $tab]) }}">Reset</a>
    </form>

    {{-- Tabel --}}
    <div class="card">
        <table>
            @if($tab === 'latihan')
                <thead>
                    <tr>
                        <th>No</th><th>Nama</th><th>Email</th><th>Sub Bab</th>
                        <th>Nilai</th><th>Benar</th><th>Selesai</th><th>Durasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $h)
                        @php
                            $menit = ($h->waktu_mulai && $h->waktu_selesai)
                                ? round($h->waktu_mulai->diffInSeconds($h->waktu_selesai, true) / 60, 1)
                                : null;
                        @endphp
                        <tr>
                            <td>{{ $data->firstItem() + $loop->index }}</td>
                            <td>{{ $h->user->name ?? '-' }}</td>
                            <td>{{ $h->user->email ?? '-' }}</td>
                            <td>{{ (int) $h->bab }}. {{ config("agroloka_soal.{$h->bab}.judul", '-') }}</td>
                            <td><strong>{{ number_format((float) $h->nilai, 1) }}</strong></td>
                            <td>{{ $h->jumlah_benar }}/{{ $h->jumlah_soal }}</td>
                            <td>{{ $h->waktu_selesai?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>{{ $menit !== null ? $menit . ' mnt' : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="kosong">Belum ada nilai latihan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            @else
                <thead>
                    <tr>
                        <th>No</th><th>Nama</th><th>Email</th><th>Evaluasi</th>
                        <th>Nilai</th><th>Benar</th><th>Status</th><th>Selesai</th><th>Durasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $p)
                        @php $lulus = $p->nilai >= ($p->evaluasi->batas_lulus ?? 70); @endphp
                        <tr>
                            <td>{{ $data->firstItem() + $loop->index }}</td>
                            <td>{{ $p->user->name ?? '-' }}</td>
                            <td>{{ $p->user->email ?? '-' }}</td>
                            <td>{{ $p->evaluasi->judul ?? '-' }}</td>
                            <td><strong>{{ number_format((float) $p->nilai, 1) }}</strong></td>
                            <td>{{ $p->jumlah_benar }}/{{ $p->jumlah_soal }}</td>
                            <td><span class="badge {{ $lulus ? 'lulus' : 'belum' }}">{{ $lulus ? 'Lulus' : 'Belum lulus' }}</span></td>
                            <td>{{ $p->waktu_selesai?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>{{ round(($p->durasi_detik ?? 0) / 60, 1) }} mnt</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="kosong">Belum ada evaluasi yang selesai.</td></tr>
                    @endforelse
                </tbody>
            @endif
        </table>
    </div>

    {{-- Navigasi halaman --}}
    @if($data->hasPages())
        <div class="halaman">
            <span>Halaman {{ $data->currentPage() }} dari {{ $data->lastPage() }} · {{ $data->total() }} data</span>
            <span>
                <a class="btn terang kecil {{ $data->onFirstPage() ? 'mati' : '' }}" href="{{ $data->previousPageUrl() ?? '#' }}">← Sebelumnya</a>
                <a class="btn terang kecil {{ $data->hasMorePages() ? '' : 'mati' }}" href="{{ $data->nextPageUrl() ?? '#' }}">Berikutnya →</a>
            </span>
        </div>
    @endif
@endsection
@php
    // huruf pilihan jawaban: pilihan ke-0 = A, ke-1 = B, dan seterusnya
    $huruf = ['A', 'B', 'C', 'D', 'E'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Latihan Soal: {{ $data['judul'] }} | AgroLoka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=DM+Sans:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/latihan-soal.css') }}">

    @if($tahap === 'soal')
        {{-- Waktu habis: halaman dimuat ulang otomatis, lalu server melewati soal ini --}}
        <meta http-equiv="refresh" content="{{ $sisaWaktu + 1 }};url={{ route('agroloka.soal', $nomor) }}">
    @endif
</head>
<body>
    <main class="stage">
        <div class="bg"></div>
        <div class="glow"></div>

        <a class="kembali" href="{{ route('materi.index') }}">← Kembali ke materi</a>

        {{-- Label kanan atas --}}
        <div class="pill">
            @if($tahap === 'soal' || $tahap === 'dijawab')
                Soal {{ $nomorSoal + 1 }} / {{ $jumlah }}
            @elseif($tahap === 'hasil')
                Selesai
            @else
                Materi {{ $nomor }}
            @endif
        </div>

        {{-- Maskot --}}
        <div class="m-in">
            <div class="m-react">
                <img src="{{ asset('img/latihan/maskot.png') }}" alt="Pak Tani, maskot AgroLoka">
            </div>
        </div>


        {{-- ============ TAHAP 0: TERKUNCI (belum menekan Ayo Latihan) ============ --}}
        @if($tahap === 'terkunci')

            <section class="panel pop">
                <p class="dialog">
                    Latihan ini masih terkunci. Baca dulu seluruh materinya bersama Pak Tani,
                    lalu klik tombol "Ayo Latihan".
                </p>
                <div class="aksi">
                    <a class="btn" href="{{ route('materi.index') }}">Ke Daftar Materi</a>
                </div>
            </section>


        {{-- ============ TAHAP 1: SAPAAN ============ --}}
        @elseif($tahap === 'sapaan')

            <section class="panel pop">
                <p class="dialog">{{ $data['sapaan'] }}</p>

                <form method="POST" action="{{ route('agroloka.soal.lanjut', $nomor) }}" class="aksi">
                    @csrf
                    <button type="submit" class="btn" autofocus>Lanjut ▶</button>
                </form>
            </section>


        {{-- ============ TAHAP 2: SOAL (belum dijawab) ============ --}}
        @elseif($tahap === 'soal')

            <section class="panel pop">

                {{-- Pemberitahuan kalau soal sebelumnya dilewati karena waktu habis --}}
                @if($dilewati > 0)
                    <div class="info-waktu">
                        ⏰ Waktu habis!
                        {{ $dilewati > 1 ? $dilewati . ' soal dilewati.' : 'Soal sebelumnya dilewati.' }}
                    </div>
                @endif

                {{-- Hitung mundur (murni CSS, sisa waktu dihitung server) --}}
                <div class="waktu" role="timer" style="--sisa: {{ $sisaWaktu }}s">
                    <div class="waktu-bar"><i style="width: {{ $persenWaktu }}%"></i></div>
                    <span class="waktu-angka" style="--detik: {{ $sisaWaktu }}"></span>
                </div>

                <h2 class="tanya">{{ $nomorSoal + 1 }}. {{ $soal['tanya'] }}</h2>

                @if($jenis === 'essay')

                    {{-- Soal isian singkat: siswa mengetik jawabannya --}}
                    <form method="POST" action="{{ route('agroloka.soal.jawab', $nomor) }}" class="isian-form">
                        @csrf
                        <input type="hidden" name="nomor_soal" value="{{ $nomorSoal }}">
                        <input type="text" name="jawaban_teks" class="isian" maxlength="100"
                               placeholder="Ketik jawaban singkatmu..." autocomplete="off" autofocus required>

                        @error('jawaban_teks')
                            <div class="galat">{{ $message }}</div>
                        @enderror

                        <div class="aksi">
                            <button type="submit" class="btn">Kirim jawaban ▶</button>
                        </div>
                    </form>

                    <div class="hint">Isian singkat: ketik jawabanmu, lalu tekan Enter</div>

                @else

                    {{-- Soal pilihan ganda: siswa mengklik satu pilihan --}}
                    <form method="POST" action="{{ route('agroloka.soal.jawab', $nomor) }}">
                        @csrf
                        <input type="hidden" name="nomor_soal" value="{{ $nomorSoal }}">
                        <ul class="opsi">
                            @foreach($soal['pilihan'] as $i => $teks)
                                <li>
                                    <button type="submit" name="pilihan" value="{{ $i }}" class="opt">
                                        <span class="huruf"><span>{{ $huruf[$i] }}</span></span>
                                        <span class="lbl">{{ $teks }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </form>

                    <div class="hint">Klik salah satu jawaban</div>

                @endif
            </section>


        {{-- ============ TAHAP 3: SUDAH DIJAWAB (pembahasan) ============ --}}
        @elseif($tahap === 'dijawab')

            <section class="panel">
                <h2 class="tanya">{{ $nomorSoal + 1 }}. {{ $soal['tanya'] }}</h2>

                @if($jenis === 'essay')

                    {{-- Soal isian singkat: tampilkan jawaban siswa (dan kunci kalau salah) --}}
                    <div class="jawaban-siswa {{ $benar ? 'benar' : 'salah' }}">
                        <span class="label">Jawabanmu</span>
                        <strong>{{ $jawabanSiswa }}</strong>

                        @unless($benar)
                            <span class="label">Kunci jawaban</span>
                            <strong>{{ $soal['kunci'] ?? '' }}</strong>
                        @endunless
                    </div>

                @else

                    {{-- Soal pilihan ganda: warnai pilihan --}}
                    <ul class="opsi">
                        @foreach($soal['pilihan'] as $i => $teks)
                            <li>
                                <button type="button" disabled
                                        class="opt {{ $i === $soal['jawaban'] ? 'benar' : ($i === $jawabanSiswa ? 'salah' : 'redup') }}">
                                    <span class="huruf"><span>{{ $huruf[$i] }}</span></span>
                                    <span class="lbl">{{ $teks }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                @endif

                <div class="umpan tampil {{ $benar ? '' : 'salah' }}">
                    @if($benar)
                        Tepat sekali! Pengetahuanmu tentang lahan keren banget. {{ $soal['pembahasan'] }}
                    @elseif($jenis === 'essay')
                        Wah, belum tepat. {{ $soal['pembahasan'] }}
                        Jangan menyerah, ayo coba lagi!
                    @else
                        Wah, belum tepat. Jawaban yang benar adalah {{ $huruf[$soal['jawaban']] }}
                        ({{ $soal['pilihan'][$soal['jawaban']] }}). {{ $soal['pembahasan'] }}
                        Jangan menyerah, ayo coba lagi!
                    @endif
                </div>

                <form method="POST" action="{{ route('agroloka.soal.lanjut', $nomor) }}" class="aksi">
                    @csrf
                    <button type="submit" class="btn" autofocus>
                        {{ $terakhir ? 'Lihat nilai ▶' : 'Lanjut ▶' }}
                    </button>
                </form>
            </section>


        {{-- ============ TAHAP 4: HASIL (tanpa tombol ulangi) ============ --}}
        @else

            <section class="panel hasil pop">
                @if($dilewati > 0)
                    <div class="info-waktu">⏰ Waktu habis di soal terakhir.</div>
                @endif

                <div class="kecil">Latihan selesai</div>
                <h2>{{ $predikat['judul'] }}</h2>

                <div class="skor-baris">
                    <div class="skor-angka">{{ $skor }}/{{ $jumlah }}</div>

                    <div class="skor-info">
                        <b>Nilai {{ $persen }}%</b>
                        <div class="bar"><i style="width: {{ $persen }}%"></i></div>
                        <small>{{ $skor }} dari {{ $jumlah }} jawaban benar</small>
                    </div>
                </div>

                @if($tidakDijawab > 0)
                    <p class="pesan">⏰ {{ $tidakDijawab }} soal tidak sempat dijawab karena waktu habis.</p>
                @endif

                <p class="pesan">{{ $predikat['pesan'] }}</p>
                <p class="pesan">
                    Mau mencoba lagi? Baca kembali materinya sampai selesai,
                    lalu klik tombol "Ayo Latihan".
                </p>

                <div class="aksi">
                    <a class="btn" href="{{ route('materi.index') }}">Kembali ke materi</a>
                </div>
            </section>

        @endif
    </main>
</body>
</html>
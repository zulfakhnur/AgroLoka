<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru | AgroLoka</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f3e9;
            color: #354438;
            font-family: 'Nunito', sans-serif;
        }

        .main {
            margin-left: 270px;
            padding: 35px;
            min-height: 100vh;
        }

        .heading {
            margin-bottom: 28px;
        }

        .heading small {
            color: #8b6245;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        .heading h1 {
            margin: 8px 0;
            color: #244b32;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px;
        }

        .heading p {
            color: #748071;
            margin: 0;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fffdf7;
            padding: 22px;
            border-radius: 18px;
            border: 1px solid #e9e3d5;
            box-shadow: 0 6px 20px rgba(37, 70, 43, .05);
        }

        .stat-card span {
            color: #788475;
            font-size: 13px;
            font-weight: 800;
        }

        .stat-card strong {
            display: block;
            margin-top: 8px;
            color: #285c3a;
            font-size: 30px;
        }

        .panel {
            background: #fffdf7;
            border: 1px solid #e9e3d5;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 6px 20px rgba(37, 70, 43, .05);
        }

        .panel h2 {
            margin: 0 0 18px;
            color: #244b32;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 21px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            color: #526451;
            font-size: 13px;
            font-weight: 900;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dfe5d8;
            border-radius: 10px;
            background: #fff;
            color: #354438;
            font: inherit;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #54865b;
            box-shadow: 0 0 0 3px rgba(84,134,91,.12);
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 11px 17px;
            border: 0;
            border-radius: 10px;
            background: #285c3a;
            color: white;
            font: inherit;
            font-weight: 900;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #19452b;
        }

        .btn-danger {
            background: #a74438;
        }

        .btn-danger:hover {
            background: #85352c;
        }

        .btn-cream {
            background: #e8c88c;
            color: #244b32;
        }

        .btn-cream:hover {
            background: #f0d9ad;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .alert-success {
            background: #e2f1df;
            color: #285c3a;
        }

        .alert-error {
            background: #f9e5e1;
            color: #9a382e;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #eee9dd;
            text-align: left;
            vertical-align: top;
            font-size: 13px;
        }

        th {
            background: #f1f4e9;
            color: #365b3c;
            font-weight: 900;
        }

        td {
            color: #586657;
        }

        .question-card {
            padding: 20px;
            border: 1px solid #e6e7d9;
            border-radius: 15px;
            margin-bottom: 18px;
            background: #fff;
        }

        .question-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
        }

        .question-top strong {
            color: #285c3a;
        }

        .option-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 12px 0;
        }

        .question-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 14px;
        }

        .pagination {
            margin-top: 18px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .pagination a, .pagination span {
            color: #285c3a;
            font-weight: 800;
            text-decoration: none;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 900px) {
            .main {
                margin-left: 0;
                padding: 75px 18px 25px;
            }
        }

        @media(max-width: 600px) {
            .stats, .form-grid, .option-grid {
                grid-template-columns: 1fr;
            }

            .heading h1 {
                font-size: 25px;
            }

            .panel {
                padding: 18px;
            }
        }
    </style>
</head>
<body>

@include('layouts.partials.sidebar')

<main class="main">

    <header class="heading">
        <small>AGROLOKA • AREA PENGELOLAAN</small>
        <h1>Dashboard Guru</h1>
        <p>Selamat datang, {{ auth()->user()->name }}. Kelola akun siswa, soal kuis, dan hasil belajar.</p>
    </header>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:20px">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="stats">
        <div class="stat-card">
            <span>Jumlah Siswa</span>
            <strong>{{ $jumlahSiswa }}</strong>
        </div>

        <div class="stat-card">
            <span>Jumlah Soal Kuis</span>
            <strong>{{ $jumlahSoal }}</strong>
        </div>

        <div class="stat-card">
            <span>Hasil Kuis Tersimpan</span>
            <strong>{{ $jumlahHasil }}</strong>
        </div>

        <div class="stat-card">
            <span>Rata-rata Nilai</span>
            <strong>{{ number_format($rataRataNilai, 1) }}</strong>
        </div>
    </section>

    <section class="panel" id="daftar-siswa">
        <h2>Daftarkan Akun Siswa</h2>

        <form action="{{ route('guru.siswa.tambah') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="name">Nama Lengkap Siswa</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="field">
                    <label for="email">Email Sekolah</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi Awal</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <div class="field full">
                    <button class="btn" type="submit">+ Daftarkan Siswa</button>
                </div>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Data Siswa Terdaftar</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Email</th>
                        <th>Tanggal Terdaftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $index => $item)
                        <tr>
                            <td>{{ $siswa->firstItem() + $index }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->created_at?->format('d-m-Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada siswa yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $siswa->links() }}</div>
    </section>

    <section class="panel" id="kelola-soal">
        <h2>Kelola Soal Kuis</h2>

        @forelse ($daftarSoal as $soal)
            <form class="question-card" action="{{ route('guru.soal.perbarui', $soal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="question-top">
                    <strong>Bab {{ $soal->bab }} • Soal {{ $soal->nomor_soal }}</strong>
                </div>

                <div class="field">
                    <label>Pertanyaan</label>
                    <textarea name="pertanyaan" required>{{ $soal->pertanyaan }}</textarea>
                </div>

                <div class="option-grid">
                    @foreach (['A', 'B', 'C', 'D'] as $index => $huruf)
                        <div class="field">
                            <label>Pilihan {{ $huruf }}</label>
                            <input
                                type="text"
                                name="pilihan[]"
                                value="{{ $soal->pilihan[$index] ?? '' }}"
                                required
                            >
                        </div>
                    @endforeach
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label>Kunci Jawaban</label>
                        <select name="jawaban_benar" required>
                            @foreach (['A', 'B', 'C', 'D'] as $index => $huruf)
                                <option value="{{ $index }}" @selected((int) $soal->jawaban_benar === $index)>
                                    {{ $huruf }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Pembahasan</label>
                        <input type="text" name="pembahasan" value="{{ $soal->pembahasan }}">
                    </div>
                </div>

                <div class="question-actions">
                    <button type="submit" class="btn">Simpan Perubahan</button>
                </div>
            </form>
        @empty
            <p>Belum ada soal di dalam bank soal kuis.</p>
        @endforelse
    </section>

    <section class="panel" id="hasil-belajar">
        <div class="question-top">
            <h2 style="margin:0">Hasil Belajar Siswa</h2>

            <a href="{{ route('guru.nilai.ekspor') }}" class="btn btn-cream">
                ↓ Ekspor Nilai CSV
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Email</th>
                        <th>Bab</th>
                        <th>Benar</th>
                        <th>Jumlah Soal</th>
                        <th>Nilai</th>
                        <th>Waktu Selesai</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hasilBelajar as $index => $hasil)
                        <tr>
                            <td>{{ $hasilBelajar->firstItem() + $index }}</td>
                            <td>{{ $hasil->user->name ?? 'Siswa tidak ditemukan' }}</td>
                            <td>{{ $hasil->user->email ?? '-' }}</td>
                            <td>Bab {{ $hasil->bab }}</td>
                            <td>{{ $hasil->jumlah_benar }}</td>
                            <td>{{ $hasil->jumlah_soal }}</td>
                            <td><strong>{{ number_format($hasil->nilai, 1) }}</strong></td>
                            <td>{{ $hasil->waktu_selesai?->format('d-m-Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Belum ada hasil kuis siswa yang tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $hasilBelajar->links() }}</div>
    </section>

</main>
</body>
</html>

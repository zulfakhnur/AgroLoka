<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - AgroLoka</title>
</head>
<body style="font-family:Arial;background:#edf5e9;padding:30px">
    <h1>AgroLoka</h1>
    <h2>Selamat datang, {{ $guru->name }}!</h2>
    <p>Dashboard Pengelolaan Guru</p>

    <h3>Data Siswa</h3>
    <p>Jumlah siswa terdaftar: {{ $jumlahSiswa }}</p>

    <h3>Pengelolaan Pembelajaran</h3>
    <ul>
        <li><a href="#">Kelola materi</a></li>
        <li><a href="#">Kelola subbab</a></li>
        <li><a href="#">Kelola pertanyaan kuis</a></li>
        <li><a href="#">Kelola latihan</a></li>
        <li><a href="#">Kelola evaluasi</a></li>
        <li><a href="#">Lihat hasil belajar siswa</a></li>
        <li><a href="#">Lihat peringkat siswa</a></li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>

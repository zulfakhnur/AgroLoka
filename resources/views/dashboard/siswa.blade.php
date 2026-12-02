<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - AgroLoka</title>
</head>
<body style="font-family:Arial;background:#edf5e9;padding:30px">
    <h1>AgroLoka</h1>
    <h2>Selamat datang, {{ $siswa->name }}!</h2>
    <p>Dashboard Pembelajaran Siswa</p>

    <nav>
        <a href="#">Materi Pembelajaran</a> |
        <a href="#">Kuis</a> |
        <a href="#">Latihan</a> |
        <a href="#">Permainan</a> |
        <a href="#">Evaluasi</a> |
        <a href="#">Peringkat</a>
    </nav>

    <h3>Mulai Perjalanan Belajarmu!</h3>
    <p>Pelajari pengolahan tanah tanaman sayuran melalui materi,
       latihan, kuis, dan permainan edukatif.</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Panel Guru') | AgroLoka</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #244b32; --green-dark: #183a25; --green-light: #eaf2e9;
            --gold: #e8c88c; --text: #26372b; --muted: #849087; --line: #e2e8df;
            --red: #b3261e; --red-light: #fdecea;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Nunito', sans-serif; background: #f5f7f3; color: var(--text); }

        .sidebar {
            width: 260px; height: 100vh; position: fixed; left: 0; top: 0;
            background: var(--green); color: #fff; padding: 27px 19px;
            display: flex; flex-direction: column; z-index: 100;
        }
        .brand { padding: 0 8px 24px; border-bottom: 1px solid rgba(255,255,255,.15); font-size: 22px; font-weight: 900; }
        .brand small { display: block; font-size: 12px; font-weight: 600; opacity: .7; margin-top: 2px; }
        .menu-label { font-size: 11px; letter-spacing: 1px; opacity: .55; margin: 24px 8px 8px; font-weight: 800; }
        .menu a, .logout button {
            display: flex; align-items: center; gap: 10px; width: 100%;
            padding: 12px 14px; border-radius: 12px; color: #fff; text-decoration: none;
            font: 700 14px 'Nunito', sans-serif; background: none; border: 0; cursor: pointer; margin-bottom: 4px;
        }
        .menu a:hover, .logout button:hover { background: rgba(255,255,255,.1); }
        .menu a.active { background: var(--gold); color: var(--green-dark); }

        .main { margin-left: 260px; padding: 34px 38px 50px; max-width: 1180px; }
        h1 { font-size: 26px; font-weight: 900; color: var(--green-dark); }
        .sub { color: var(--muted); font-weight: 600; margin: 4px 0 22px; }

        .tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
        .tabs a {
            padding: 10px 16px; border-radius: 12px; background: #fff; border: 1px solid var(--line);
            color: var(--text); text-decoration: none; font-weight: 800; font-size: 14px;
        }
        .tabs a small { color: var(--muted); font-weight: 700; margin-left: 4px; }
        .tabs a.aktif { background: var(--green); color: #fff; border-color: var(--green); }
        .tabs a.aktif small { color: var(--gold); }

        .bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px; }
        .btn {
            display: inline-block; padding: 10px 18px; border-radius: 12px; border: 0; cursor: pointer;
            background: var(--green); color: #fff; font: 800 14px 'Nunito', sans-serif; text-decoration: none;
        }
        .btn:hover { background: var(--green-dark); }
        .btn.terang { background: var(--green-light); color: var(--green); }
        .btn.merah { background: var(--red-light); color: var(--red); }
        .btn.kecil { padding: 7px 12px; font-size: 13px; }

        .alert { padding: 12px 16px; border-radius: 12px; font-weight: 700; margin-bottom: 14px; }
        .alert.ok { background: var(--green-light); color: var(--green); }
        .alert.err { background: var(--red-light); color: var(--red); }
        .alert ul { margin-left: 18px; }

        .card { background: #fff; border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 12px; letter-spacing: .5px; color: var(--muted); padding: 12px 16px; background: #fafbf9; }
        td { padding: 13px 16px; border-top: 1px solid var(--line); vertical-align: top; font-size: 14px; font-weight: 600; }
        td.aksi { white-space: nowrap; }
        td.aksi form { display: inline; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 12px; font-weight: 800; }
        .badge.pg { background: #e6eefb; color: #2a5db0; }
        .badge.es { background: #fdf1de; color: #9a6410; }
        .kosong { padding: 30px; text-align: center; color: var(--muted); font-weight: 700; }

        .form-card { background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 26px; max-width: 760px; }
        label.judul { display: block; font-weight: 800; font-size: 14px; margin: 18px 0 6px; }
        label.judul small { color: var(--muted); font-weight: 600; }
        input[type=text], textarea, select {
            width: 100%; padding: 11px 13px; border: 1.5px solid var(--line); border-radius: 12px;
            font: 600 14px 'Nunito', sans-serif; color: var(--text); background: #fff;
        }
        input[type=text]:focus, textarea:focus, select:focus { outline: none; border-color: var(--green); }
        textarea { min-height: 90px; resize: vertical; }
        .opsi { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .opsi .huruf { width: 32px; height: 32px; flex: none; border-radius: 10px; background: var(--green-light);
            color: var(--green); display: grid; place-items: center; font-weight: 900; }
        .opsi input[type=radio] { width: 20px; height: 20px; flex: none; accent-color: var(--green); }
        .petunjuk { font-size: 13px; color: var(--muted); font-weight: 600; margin-top: 4px; }
        .form-aksi { display: flex; gap: 10px; margin-top: 26px; }

        @media (max-width: 900px) {
            .sidebar { position: static; width: 100%; height: auto; }
            .main { margin-left: 0; padding: 22px 16px; }
            .card { overflow-x: auto; }
        }
    </style>
    @stack('gaya')
</head>
<body>

<aside class="sidebar">
    <div class="brand">AgroLoka <small>Panel Guru</small></div>

    <div class="menu-label">MENU</div>
    <nav class="menu">
        <a href="{{ route('guru.dashboard') }}" class="{{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">📊 Dashboard Guru</a>
        <a href="{{ route('guru.siswa') }}" class="{{ request()->routeIs('guru.siswa') ? 'active' : '' }}">👥 Data Siswa</a>
        <a href="{{ route('guru.soal.index') }}" class="{{ request()->routeIs('guru.soal.*') ? 'active' : '' }}">📝 Kelola Soal Latihan</a>
        <a href="{{ route('guru.soal-evaluasi.index') }}" class="{{ request()->routeIs('guru.soal-evaluasi.*') ? 'active' : '' }}">🧪 Kelola Soal Evaluasi</a>
        <a href="{{ route('guru.hasil') }}" class="{{ request()->routeIs('guru.hasil') ? 'active' : '' }}">📈 Hasil Belajar</a>
    </nav>

    <div class="menu-label">AKUN</div>
    <div class="logout">
        <form action="{{ route('keluar') }}" method="POST">
            @csrf
            <button type="submit">🚪 Keluar dari Akun</button>
        </form>
    </div>
</aside>

<main class="main">
    @yield('isi')
</main>

@stack('skrip')
</body>
</html>
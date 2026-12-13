<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - AgroLoka</title>
    @livewireStyles

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6ef;
            color: #344238;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #244b35;
            color: white;
            padding: 25px 18px;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 25px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            font-size: 30px;
        }

        .brand h2 {
            font-size: 22px;
        }

        .brand small,
        .profile small {
            display: block;
            margin-top: 5px;
            color: #d4e1d4;
            font-size: 12px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 8px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #e4c58b;
            color: #244b35;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            font-weight: bold;
        }

        .menu-label {
            font-size: 11px;
            color: #b8cbb9;
            margin: 25px 8px 12px;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #edf4ed;
            text-decoration: none;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #416b4e;
            color: white;
        }

        .menu-icon {
            width: 23px;
            text-align: center;
        }

        .logout button {
            width: 100%;
            border: 0;
            border-radius: 8px;
            padding: 12px;
            text-align: left;
            background: #416b4e;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .main {
            margin-left: 260px;
            padding: 35px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 27px;
            color: #244b35;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #718075;
            font-size: 14px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(0,0,0,.05);
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

@include('dashboard.partials.sidebar')

<main class="main">
    <div class="page-header">
        <h1>Data Siswa</h1>
        <p>Kelola dan pantau informasi siswa yang terdaftar di AgroLoka.</p>
    </div>

    <div class="content-card">
        <livewire:guru.data-siswa />
    </div>
</main>

@livewireScripts
</body>
</html>

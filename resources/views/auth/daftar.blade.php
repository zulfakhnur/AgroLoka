<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | AgroLoka</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #F5EEDC;
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            color: #263D2D;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            min-height: 680px;
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            background: #FFFCF4;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(39, 69, 45, .12);
        }

        .visual {
            background: #285C3A;
            padding: 55px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .brand span {
            color: #D5C69B;
        }

        .visual-content {
            position: relative;
            z-index: 2;
        }

        .visual-content small {
            color: #D8DDBD;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .visual-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: 43px;
            line-height: 1.2;
            margin: 20px 0;
        }

        .visual-content p {
            color: #E2EBDD;
            line-height: 1.8;
            max-width: 360px;
        }

        .plant {
            position: absolute;
            right: -25px;
            bottom: 100px;
            font-size: 190px;
            opacity: .18;
        }

        .visual-footer {
            color: #D8DDBD;
            font-size: 13px;
        }

        .form-area {
            padding: 45px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            color: #8B6245;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            color: #285C3A;
            margin: 12px 0;
        }

        .description {
            color: #777D70;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input,
        select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #DDDCCF;
            border-radius: 12px;
            background: #FAF9F2;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus {
            border-color: #285C3A;
            box-shadow: 0 0 0 3px rgba(40, 92, 58, .1);
        }

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            background: #285C3A;
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            margin-top: 8px;
        }

        .btn:hover {
            background: #19452B;
            transform: translateY(-2px);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 20px 0;
            color: #929589;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #E5E2D7;
        }

        .google-btn {
            width: 100%;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: 1px solid #DDDCCF;
            border-radius: 12px;
            background: #FFFFFF;
            color: #333333;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: .2s;
        }

        .google-btn:hover {
            background: #F7F7F4;
            border-color: #B8B8AD;
            transform: translateY(-2px);
        }

        .google-btn svg {
            width: 20px;
            height: 20px;
        }

        .login {
            text-align: center;
            margin-top: 22px;
            font-size: 13px;
            color: #777D70;
        }

        .login a {
            color: #285C3A;
            font-weight: 800;
            text-decoration: none;
        }

        .error {
            background: #FCE8E5;
            color: #A93226;
            padding: 12px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        @media (max-width: 760px) {
            .container {
                grid-template-columns: 1fr;
            }

            .visual {
                min-height: 260px;
                padding: 30px;
            }

            .visual-content h1 {
                font-size: 30px;
            }

            .form-area {
                padding: 35px 25px;
            }

            .plant {
                font-size: 120px;
                bottom: 10px;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <section class="visual">
        <a href="{{ route('beranda') }}" class="brand">Agro<span>Loka.</span></a>

        <div class="visual-content">
            <small>GABUNG BERSAMA AGROLOKA</small>
            <h1>Mulai Perjalanan Belajarmu!</h1>
            <p>
                Bangun pengetahuan pertanian, pahami pengolahan tanah,
                dan jadilah generasi yang peduli terhadap masa depan pertanian.
            </p>
        </div>

        <div class="visual-footer">
            © {{ date('Y') }} AgroLoka · Belajar untuk pertanian berkelanjutan.
        </div>

        <div class="plant">🌿</div>
    </section>

    <section class="form-area">
        <span class="eyebrow">RUANG BELAJAR AGROLOKA</span>
        <h2>Buat Akun Baru</h2>
        <p class="description">Lengkapi informasi berikut untuk bergabung.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('daftar.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" required>
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                >
            </div>

            <button type="submit" class="btn">
                Daftar Sekarang →
            </button>
        </form>

        <div class="divider">ATAU DAFTAR DENGAN</div>

        <a href="{{ route('google.redirect') }}" class="google-btn">
            <svg viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.01 13.22l7.98 6.19C11.91 13.72 17.4 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.25 5.48-4.71 7.18l7.19 5.59c4.2-3.88 6.56-9.6 6.56-17.24z"/>
                <path fill="#FBBC05" d="M9.99 28.59A14.4 14.4 0 0 1 9.22 24c0-1.59.27-3.12.77-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.88.93 7.55 2.01 10.78l7.98-6.19z"/>
                <path fill="#34A853" d="M24 48c6.47 0 11.91-2.13 15.88-5.79l-7.19-5.59c-2 1.35-4.56 2.15-8.69 2.15-6.6 0-12.09-4.22-14.01-10.09l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>
            Daftar dengan Google
        </a>

        <div class="login">
            Sudah memiliki akun?
            <a href="{{ route('masuk') }}">Masuk di sini</a>
        </div>
    </section>

</div>

</body>
</html>

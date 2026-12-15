<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | AgroLoka</title>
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
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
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
            right: -30px;
            bottom: 100px;
            font-size: 190px;
            opacity: .18;
        }

        .visual-footer {
            color: #D8DDBD;
            font-size: 13px;
        }

        .form-area {
            padding: 55px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-area .eyebrow {
            color: #8B6245;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .form-area h2 {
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
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 15px 17px;
            border: 1px solid #DDDCCF;
            border-radius: 12px;
            background: #FAF9F2;
            font-family: inherit;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus {
            border-color: #285C3A;
            box-shadow: 0 0 0 3px rgba(40, 92, 58, .1);
        }

        .forgot {
            display: block;
            text-align: right;
            margin-top: -5px;
            margin-bottom: 18px;
            color: #285C3A;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .forgot:hover {
            text-decoration: underline;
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
        }

        .btn:hover {
            background: #19452B;
            transform: translateY(-2px);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 22px 0;
            color: #99998C;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #E4E1D5;
        }

        .google-btn {
            width: 100%;
            padding: 14px;
            border: 1px solid #DDDCCF;
            border-radius: 12px;
            background: #FFFFFF;
            color: #343A35;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: .2s;
        }

        .google-btn:hover {
            background: #F7F7F2;
            border-color: #285C3A;
        }

        .google-icon {
            width: 19px;
            height: 19px;
        }

        .register {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #777D70;
        }

        .register a {
            color: #285C3A;
            font-weight: 800;
            text-decoration: none;
        }

        .alert {
            background: #FCE8E5;
            color: #A93226;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        @media (max-width: 760px) {
            .container {
                grid-template-columns: 1fr;
            }

            .visual {
                min-height: 270px;
                padding: 30px;
            }

            .visual-content h1 {
                font-size: 30px;
            }

            .visual-footer {
                margin-top: 30px;
            }

            .form-area {
                padding: 40px 28px;
            }

            .plant {
                font-size: 120px;
                bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <section class="visual">
            <a href="{{ route('beranda') }}" class="brand">Agro<span>Loka.</span></a>

            <div class="visual-content">
                <small>SELAMAT DATANG DI AGROLOKA</small>
                <h1>Menumbuhkan<br>Pengetahuan,<br>Merawat Masa Depan.</h1>
                <p>Jelajahi dunia pertanian dan pelajari teknik pengolahan tanah melalui pengalaman belajar yang menarik.</p>
            </div>

            <div class="visual-footer">
                &copy; {{ date('Y') }} AgroLoka &middot; Belajar untuk pertanian berkelanjutan.
            </div>

            <div class="plant">🌿</div>
        </section>

        <section class="form-area">
            <span class="eyebrow">RUANG BELAJAR AGROLOKA</span>
            <h2>Selamat Datang!</h2>
            <p class="description">Masuk ke akunmu untuk melanjutkan pembelajaran.</p>

            @if (session('success'))
                <div class="alert" style="background:#E5EDDF;color:#285C3A">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('status'))
                <div class="alert" style="background:#E5EDDF;color:#285C3A">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('masuk.proses') }}" method="POST">
                @csrf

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
                        placeholder="Masukkan kata sandi"
                        required
                    >
                </div>

                <a href="{{ route('password.request') }}" class="forgot">
                    Lupa Password?
                </a>

                <button type="submit" class="btn">
                    Masuk ke AgroLoka →
                </button>
            </form>

            <div class="divider">ATAU</div>

            <a href="{{ route('google.redirect') }}" class="google-btn">
                <svg class="google-icon" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.76 7.18l7.73 6C44.42 37.94 46.98 31.75 46.98 24.55z"/>
                    <path fill="#FBBC05" d="M10.53 28.59A14.4 14.4 0 0 1 9.75 24c0-1.59.27-3.13.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.52 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.15 1.45-4.92 2.3-8.18 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                Masuk dengan Google
            </a>

            <div class="register">
                Belum memiliki akun?
                <a href="{{ route('daftar') }}">Daftar Sekarang</a>
            </div>
        </section>
    </div>
</body>
</html>

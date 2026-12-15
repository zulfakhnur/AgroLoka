<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Password | AgroLoka</title>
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
            max-width: 1000px;
            min-height: 580px;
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
            font-size: 42px;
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
            right: -20px;
            bottom: 100px;
            font-size: 180px;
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

        .eyebrow {
            color: #8B6245;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #285C3A;
            margin: 15px 0;
        }

        .description {
            color: #777D70;
            font-size: 14px;
            line-height: 1.8;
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
        }

        input:focus {
            border-color: #285C3A;
            box-shadow: 0 0 0 3px rgba(40, 92, 58, .1);
        }

        .btn {
            width: 100%;
            padding: 16px;
            margin-top: 8px;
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

        .alert {
            background: #FCE8E5;
            color: #A93226;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .back {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #777D70;
        }

        .back a {
            color: #285C3A;
            font-weight: 800;
            text-decoration: none;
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
                <small>PEMULIHAN AKUN AGROLOKA</small>
                <h1>Buat Kata<br>Sandi Baru.</h1>
                <p>Atur kata sandi baru agar kamu dapat kembali melanjutkan pembelajaran di AgroLoka.</p>
            </div>

            <div class="visual-footer">
                &copy; {{ date('Y') }} AgroLoka &middot; Belajar untuk pertanian berkelanjutan.
            </div>

            <div class="plant">🌿</div>
        </section>

        <section class="form-area">
            <span class="eyebrow">KEAMANAN AKUN</span>
            <h2>Atur Ulang Password</h2>
            <p class="description">
                Masukkan kata sandi baru untuk akun AgroLoka kamu.
            </p>

            @if ($errors->any())
                <div class="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $email) }}"
                        required
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi baru"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit" class="btn">
                    Simpan Kata Sandi Baru
                </button>
            </form>

            <div class="back">
                <a href="{{ route('masuk') }}">Kembali ke halaman masuk</a>
            </div>
        </section>
    </div>
</body>
</html>

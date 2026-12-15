<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | AgroLoka</title>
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
            min-height: 560px;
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
            padding: 60px;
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
            margin-bottom: 30px;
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
            margin-top: 22px;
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
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .success {
            background: #E5EDDF;
            color: #285C3A;
        }

        .error {
            background: #FCE8E5;
            color: #A93226;
            margin-top: 8px;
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
                <h1>Kembali<br>Belajar dan<br>Bertumbuh.</h1>
                <p>Jangan khawatir. Kami akan membantu mengirimkan tautan untuk mengatur ulang kata sandi akunmu.</p>
            </div>

            <div class="visual-footer">
                &copy; {{ date('Y') }} AgroLoka &middot; Belajar untuk pertanian berkelanjutan.
            </div>

            <div class="plant">🌿</div>
        </section>

        <section class="form-area">
            <span class="eyebrow">BANTUAN AKUN</span>
            <h2>Lupa Password?</h2>
            <p class="description">
                Masukkan alamat email yang terdaftar di AgroLoka.
                Kami akan mengirimkan tautan untuk membuat kata sandi baru.
            </p>

            @if (session('status'))
                <div class="alert success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autofocus
                >

                <button type="submit" class="btn">
                    Kirim Tautan Reset Password
                </button>
            </form>

            <div class="back">
                Ingat kata sandi?
                <a href="{{ route('masuk') }}">Kembali ke halaman masuk</a>
            </div>
        </section>
    </div>
</body>
</html>

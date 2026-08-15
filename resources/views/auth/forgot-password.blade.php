<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - {{ $appSettings->nama_desa ?? 'Website Desa' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-box {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: var(--radius, 20px);
            box-shadow: var(--shadow, 0 18px 45px rgba(24, 56, 34, 0.15));
            border: 1px solid var(--line, rgba(35, 107, 56, 0.22));
            padding: 36px 32px;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .auth-icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: rgba(35, 107, 56, 0.1);
            color: var(--primary, #236b38);
            display: grid;
            place-items: center;
            font-size: 1.4rem;
            margin: 0 auto 12px;
        }

        .auth-header h1 {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--ink, #1f2d1f);
            margin: 0;
        }

        .auth-header p {
            font-size: 0.88rem;
            color: var(--muted, #66735f);
            margin: 6px 0 0 0;
            line-height: 1.5;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.08);
            border: 1px solid rgba(220, 38, 38, 0.25);
            color: #dc2626;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .alert-status {
            background: rgba(35, 107, 56, 0.08);
            border: 1px solid rgba(35, 107, 56, 0.25);
            color: #236b38;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .auth-field {
            margin-bottom: 20px;
        }

        .auth-field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--ink, #1f2d1f);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-group {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted, #66735f);
            font-size: 0.95rem;
        }

        .auth-input {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1px solid var(--line, rgba(35, 107, 56, 0.22));
            border-radius: 12px;
            font-size: 0.95rem;
            color: var(--ink, #1f2d1f);
            background: #fff;
            transition: all 0.2s ease;
        }

        .auth-input:focus {
            outline: none;
            border-color: var(--primary, #236b38);
            box-shadow: 0 0 0 3px rgba(35, 107, 56, 0.15);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: var(--primary, #236b38);
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 8px 20px rgba(35, 107, 56, 0.25);
        }

        .btn-submit:hover {
            background: #1b542c;
            transform: translateY(-1px);
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 24px;
            font-size: 0.85rem;
            color: var(--muted, #66735f);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: var(--primary, #236b38);
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h1>Lupa Password?</h1>
                <p>Masukkan alamat email akun admin Anda. Kami akan mengirikan tautan reset password ke email tersebut.
                </p>
            </div>

            @if (session('status'))
                <div class="alert-status">
                    <i class="fa-solid fa-paper-plane mr-1.5"></i> {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <strong class="block mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Permintaan
                        Gagal:</strong>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="auth-field">
                    <label for="email">Alamat Email Admin</label>
                    <div class="input-group">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input id="email" class="auth-input" type="email" name="email"
                            value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <button class="btn-submit" type="submit">
                    <i class="fa-solid fa-paper-plane"></i>
                    <span>Kirim Tautan Reset Password</span>
                </button>
            </form>

            <a class="back-link" href="{{ route('login') }}">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Halaman Login</span>
            </a>
        </div>
    </div>
</body>

</html>

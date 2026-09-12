<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - {{ $appSettings->nama_desa ?? 'Website Desa' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <style>
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-box {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: var(--radius, 20px);
            box-shadow: var(--shadow, 0 18px 45px rgba(24, 56, 34, 0.15));
            border: 1px solid var(--line, rgba(35, 107, 56, 0.22));
            padding: 36px 32px;
        }

        .login-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 28px;
        }

        .login-brand-mark {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: var(--primary, #236b38);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-size: 1.4rem;
            font-weight: 800;
            margin-bottom: 12px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .login-brand-logo {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .login-brand h1 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--ink, #1f2d1f);
            margin: 0;
            line-height: 1.2;
        }

        .login-brand p {
            font-size: 0.88rem;
            color: var(--muted, #66735f);
            margin: 4px 0 0 0;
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

        .login-field {
            margin-bottom: 18px;
        }

        .login-field label {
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

        .login-input {
            width: 100%;
            padding: 12px 42px 12px 40px;
            border: 1px solid var(--line, rgba(35, 107, 56, 0.22));
            border-radius: 12px;
            font-size: 0.95rem;
            color: var(--ink, #1f2d1f);
            background: #fff;
            transition: all 0.2s ease;
        }

        .login-input:focus {
            outline: none;
            border-color: var(--primary, #236b38);
            box-shadow: 0 0 0 3px rgba(35, 107, 56, 0.15);
        }

        .password-toggle-btn {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--muted, #66735f);
            cursor: pointer;
            font-size: 0.95rem;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .password-toggle-btn:hover {
            color: var(--primary, #236b38);
        }

        .login-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.85rem;
            margin-bottom: 24px;
        }

        .login-flex label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--muted, #66735f);
        }

        .forgot-link {
            color: var(--primary, #236b38);
            font-weight: 700;
            font-size: 0.82rem;
            text-decoration: none;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 14px;
            background: var(--primary, #236b38);
            color: #ffffff;
            font-size: 1rem;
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
    <div class="login-wrapper">
        <div class="login-box">
            <div class="login-brand">
                @if ($appSettings?->logo)
                    <img class="login-brand-logo" src="{{ asset('images/' . $appSettings->logo) }}"
                        alt="Logo {{ $appSettings->nama_desa }}">
                @else
                    <div class="login-brand-mark">DS</div>
                @endif
                <h1>{{ $appSettings->nama_desa ?? 'Desa Marindal 2' }}</h1>
                <p>Masuk ke Panel Administrasi Website</p>
            </div>

            @if (session('status'))
                <div class="alert-status">
                    <i class="fa-solid fa-circle-check mr-1.5"></i> {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error">
                    <strong class="block mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Login Gagal:</strong>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="login-field">
                    <label for="email">Alamat Email</label>
                    <div class="input-group">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input id="email" class="login-input" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="faqiharif4@gmail.com">
                    </div>
                </div>

                <div class="login-field">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input id="password" class="login-input" type="password" name="password" required placeholder="••••••••">
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password', 'password-toggle-icon')" aria-label="Tampilkan Password">
                            <i id="password-toggle-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="login-flex">
                    <label>
                        <input type="checkbox" name="remember" style="accent-color: var(--primary);">
                        <span>Ingat Saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>
                    @endif
                </div>

                <button class="btn-submit" type="submit">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk ke Panel Admin</span>
                </button>
            </form>

            <a class="back-link" href="{{ route('home') }}">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Halaman Utama</span>
            </a>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>

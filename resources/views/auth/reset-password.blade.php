<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Atur Ulang Password - {{ $appSettings->nama_desa ?? 'Website Desa' }}</title>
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

        .auth-field {
            margin-bottom: 18px;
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
            padding: 12px 42px 12px 40px;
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
            margin-top: 24px;
        }

        .btn-submit:hover {
            background: #1b542c;
            transform: translateY(-1px);
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h1>Atur Ulang Password</h1>
                <p>Silakan buat password baru untuk akun admin Anda.</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <strong class="block mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Gagal Reset Password:</strong>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="auth-field">
                    <label for="email">Alamat Email</label>
                    <div class="input-group">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input id="email" class="auth-input" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus placeholder="faqiharif4@gmail.com">
                    </div>
                </div>

                <div class="auth-field">
                    <label for="password">Password Baru</label>
                    <div class="input-group">
                        <i class="fa-solid fa-key input-icon"></i>
                        <input id="password" class="auth-input" type="password" name="password" required placeholder="Minimal 8 karakter">
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password', 'password-icon')" aria-label="Tampilkan Password">
                            <i id="password-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="auth-field">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <div class="input-group">
                        <i class="fa-solid fa-check-double input-icon"></i>
                        <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required placeholder="Ulangi password baru">
                        <button type="button" class="password-toggle-btn" onclick="togglePassword('password_confirmation', 'confirm-icon')" aria-label="Tampilkan Konfirmasi Password">
                            <i id="confirm-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button class="btn-submit" type="submit">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Password Baru</span>
                </button>
            </form>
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

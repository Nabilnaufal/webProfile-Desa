<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email - {{ $appSettings->nama_desa ?? 'Website Desa' }}</title>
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
            max-width: 480px;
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
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: rgba(35, 107, 56, 0.12);
            color: var(--primary, #236b38);
            display: grid;
            place-items: center;
            font-size: 1.6rem;
            margin: 0 auto 14px;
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
            margin: 8px 0 0 0;
            line-height: 1.5;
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

        .actions-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid rgba(35, 107, 56, 0.1);
        }

        .btn-submit {
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            background: var(--primary, #236b38);
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(35, 107, 56, 0.2);
        }

        .btn-submit:hover {
            background: #1b542c;
            transform: translateY(-1px);
        }

        .btn-logout {
            padding: 12px 18px;
            border: 1px solid rgba(220, 38, 38, 0.25);
            border-radius: 12px;
            background: rgba(220, 38, 38, 0.06);
            color: #dc2626;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background: rgba(220, 38, 38, 0.12);
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <div class="auth-header">
                <div class="auth-icon">
                    <i class="fa-solid fa-envelope-circle-check"></i>
                </div>
                <h1>Verifikasi Email Anda</h1>
                <p>
                    Terima kasih telah masuk. Harap lakukan verifikasi email dengan mengeklik link verifikasi yang telah kami kirimkan ke email <strong>{{ auth()->user()?->email }}</strong>.
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="alert-status">
                    <i class="fa-solid fa-paper-plane mr-1.5"></i> Link verifikasi baru telah dikirimkan ke alamat email Anda.
                </div>
            @endif

            <div class="actions-group">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button class="btn-submit" type="submit">
                        <i class="fa-solid fa-rotate"></i>
                        <span>Kirim Ulang Email</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-logout" type="submit">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Keluar / Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Hotspot — Matuy Hotspot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-950: #121A2D;
            --brand-900: #173360;
            --brand-800: #2A4966;
            --brand-700: #0055A2;
            --brand-400: #3DC2EA;
            --brand-200: #91E2F2;
            --brand-100: #C9ECE0;
            --danger-600: #C03945;
            --danger-100: #FCE7E8;
            --neutral-950: #111827;
            --neutral-700: #374151;
            --neutral-500: #6B7280;
            --neutral-300: #D1D5DB;
            --neutral-100: #F3F6FA;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--brand-950);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background-image:
                radial-gradient(circle at 15% 15%, rgba(0,85,162,0.4) 0%, transparent 50%),
                radial-gradient(circle at 85% 85%, rgba(61,194,234,0.15) 0%, transparent 45%);
        }

        .shell {
            width: 100%;
            max-width: 420px;
        }

        /* Brand header */
        .brand {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
        }
        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--brand-700);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 0 1px rgba(61,194,234,0.2), 0 8px 24px rgba(0,85,162,0.4);
        }
        .brand-icon svg { width: 26px; height: 26px; }
        .brand-text .name {
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
        }
        .brand-text .sub {
            color: var(--brand-200);
            opacity: .65;
            font-size: 12px;
            margin-top: 2px;
        }

        /* Card */
        .card {
            background: #fff;
            border-radius: 20px;
            padding: 32px 28px;
            box-shadow: 0 24px 60px rgba(0,0,0,.4), 0 0 0 1px rgba(255,255,255,.05);
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--brand-950);
            margin-bottom: 4px;
        }
        .subtitle {
            font-size: 13px;
            color: var(--neutral-500);
            margin-bottom: 28px;
        }

        /* Error banner */
        .error-banner {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            background: var(--danger-100);
            border: 1px solid rgba(192,57,69,.25);
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--neutral-950);
        }
        .error-banner svg { width: 16px; height: 16px; color: var(--danger-600); flex-shrink: 0; margin-top: 1px; }

        /* Form */
        .form-group { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--neutral-700);
            margin-bottom: 6px;
        }
        .input-wrap { position: relative; }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            font-size: 14px;
            font-family: inherit;
            border: 1px solid var(--neutral-300);
            border-radius: 10px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
            color: var(--neutral-950);
        }
        input:focus {
            border-color: var(--brand-700);
            box-shadow: 0 0 0 3px rgba(0,85,162,.15);
        }
        .toggle-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: var(--neutral-500);
            display: flex;
            align-items: center;
        }
        .toggle-pw:hover { color: var(--brand-700); }
        .toggle-pw svg { width: 16px; height: 16px; }
        input[type="password"] { padding-right: 40px; }

        /* Submit */
        .btn-login {
            width: 100%;
            height: 50px;
            border: none;
            border-radius: 10px;
            background: var(--brand-700);
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background .15s, transform .1s;
            margin-top: 4px;
        }
        .btn-login:hover { background: var(--brand-800); }
        .btn-login:active { transform: scale(.98); }

        /* Help */
        .help {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--neutral-100);
            font-size: 12px;
            color: var(--neutral-500);
            text-align: center;
            line-height: 1.6;
        }

        /* Bottom note */
        .note {
            margin-top: 20px;
            text-align: center;
            font-size: 11px;
            color: rgba(255,255,255,.3);
        }
        .note a {
            color: var(--brand-400);
            text-decoration: none;
        }
        .note a:hover { text-decoration: underline; }

        /* Status link strip */
        .status-strip {
            margin-top: 16px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .status-strip p { font-size: 12px; color: rgba(255,255,255,.55); }
        .status-strip a {
            font-size: 12px;
            font-weight: 600;
            color: var(--brand-400);
            text-decoration: none;
            white-space: nowrap;
        }
        .status-strip a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="shell">

        <!-- Brand -->
        <div class="brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                     stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13a10 10 0 0 1 14 0"/>
                    <path d="M8.5 16.5a5 5 0 0 1 7 0"/>
                    <path d="M2 8.82a15 15 0 0 1 20 0"/>
                    <line x1="12" y1="20" x2="12.01" y2="20"/>
                </svg>
            </div>
            <div class="brand-text">
                <p class="name">Matuy Hotspot</p>
                <p class="sub">Jaringan Wi-Fi Kelompok TKJ &amp; RPL</p>
            </div>
        </div>

        <!-- Login card -->
        <div class="card">
            <h1>Login Hotspot</h1>
            <p class="subtitle">Masukkan username dan password Wi-Fi yang diberikan oleh administrator.</p>

            {{-- Pesan error simulasi (pada router sungguhan ini dari MikroTik) --}}
            @if(session('portal_error'))
            <div class="error-banner">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                {{ session('portal_error') }}
            </div>
            @endif

            <form method="POST" action="{{ route('portal.login.submit') }}">
                @csrf
                @if($errors->any())
                <div class="error-banner">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
                @endif

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                           value="{{ old('username') }}"
                           placeholder="username hotspot kamu"
                           autocomplete="username"
                           required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password"
                               placeholder="password hotspot"
                               autocomplete="current-password"
                               required>
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Tampilkan password">
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">Hubungkan ke Hotspot</button>
            </form>

            <p class="help">
                Belum punya akun atau lupa password?<br>
                Hubungi administrator jaringan kelompok untuk mendapatkan akses.
            </p>
        </div>

        <!-- Link ke halaman status (jika sudah terhubung) -->
        <div class="status-strip">
            <p>Sudah terhubung sebelumnya?</p>
            <a href="{{ route('portal.status') }}">Lihat status koneksi →</a>
        </div>

        <p class="note">
            Halaman admin? <a href="{{ route('login') }}">Login administrator</a>
        </p>

    </div>

    <script>
        const btn = document.getElementById('togglePw');
        const inp = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        const eyeOpen = '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>';
        const eyeOff  = '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/>';
        btn.addEventListener('click', () => {
            const show = inp.type === 'password';
            inp.type = show ? 'text' : 'password';
            icon.innerHTML = show ? eyeOff : eyeOpen;
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>
</body>
</html>

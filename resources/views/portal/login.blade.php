<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Hotspot — Smart Hotspot</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}">
    <style>
        /* Captive portal mobile-first: satu kolom, tanpa dependensi eksternal. */
        :root {
            --brand-950: #121A2D; --brand-900: #173360; --brand-800: #2A4966;
            --brand-700: #0055A2; --brand-400: #3DC2EA; --brand-200: #91E2F2;
            --danger-600: #C03945; --danger-100: #FCE7E8;
            --neutral-950: #111827; --neutral-500: #6B7280; --neutral-300: #D1D5DB; --neutral-100: #F3F6FA;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Inter, system-ui, -apple-system, sans-serif;
            background: var(--brand-950); min-height: 100vh; display: flex;
            align-items: center; justify-content: center; padding: 16px;
            background-image: radial-gradient(circle at 20% 10%, #1d3a5f 0%, transparent 45%),
                              radial-gradient(circle at 85% 90%, #10333d 0%, transparent 40%);
        }
        .shell { width: 100%; max-width: 420px; }
        .brand { display: flex; gap: 12px; align-items: center; justify-content: center; margin-bottom: 24px; }
        .brand-icon { width: 44px; height: 44px; border-radius: 10px; background: var(--brand-700); display: flex; align-items: center; justify-content: center; }
        .brand-icon svg { width: 24px; height: 24px; }
        .brand-name { color: #fff; font-size: 17px; font-weight: 700; line-height: 1.2; }
        .brand-sub { color: var(--brand-200); opacity: .7; font-size: 12px; }
        .card { background: #fff; border-radius: 20px; padding: 28px 24px; box-shadow: 0 20px 50px rgba(0,0,0,.35); }
        h1 { font-size: 22px; font-weight: 700; color: var(--brand-950); }
        .sub { font-size: 13px; color: var(--neutral-500); margin: 4px 0 24px; }
        label { display: block; font-size: 12px; font-weight: 500; color: var(--neutral-950); margin: 0 0 6px; }
        .field { position: relative; margin-bottom: 16px; }
        input {
            width: 100%; height: 46px; padding: 0 12px; font-size: 14px;
            border: 1px solid var(--neutral-300); border-radius: 10px; outline: none;
        }
        input:focus { border-color: var(--brand-700); box-shadow: 0 0 0 3px rgba(0,85,162,.18); }
        .btn {
            width: 100%; height: 48px; border: 0; border-radius: 10px; cursor: pointer;
            background: var(--brand-700); color: #fff; font-size: 14px; font-weight: 600;
        }
        .btn:hover { background: var(--brand-800); }
        .hint { text-align: center; font-size: 12px; color: var(--neutral-500); margin-top: 16px; line-height: 1.5; }
        .note { text-align: center; font-size: 11px; color: var(--brand-200); opacity: .6; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="shell">
        <div class="brand">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13a10 10 0 0 1 14 0"/><path d="M8.5 16.5a5 5 0 0 1 7 0"/><path d="M2 8.82a15 15 0 0 1 20 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>
                </svg>
            </div>
            <div>
                <p class="brand-name">Smart Hotspot</p>
                <p class="brand-sub">Jaringan Wi-Fi Kelompok</p>
            </div>
        </div>

        <div class="card">
            <h1>Login Hotspot</h1>
            <p class="sub">Masukkan username dan password Wi-Fi Anda.</p>

            <form method="post" action="to-router-login">
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" autocomplete="username" placeholder="username hotspot" required>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" placeholder="password hotspot" required>
                </div>
                <button type="submit" class="btn">Hubungkan</button>
            </form>

            <p class="hint">
                Tidak bisa masuk? Hubungi administrator jaringan kelompok untuk mendapatkan atau memperbaiki akun hotspot Anda.
            </p>
        </div>

        <p class="note">Autentikasi dilakukan oleh MikroTik. Halaman ini hanya pratinjau desain aplikasi.</p>
    </div>
</body>
</html>

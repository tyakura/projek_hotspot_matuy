<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Koneksi — Smart Hotspot</title>
    <style>
        :root {
            --brand-950: #121A2D; --brand-900: #173360; --brand-700: #0055A2;
            --brand-400: #3DC2EA; --brand-200: #91E2F2;
            --success-600: #16845B; --success-100: #DDF5EA;
            --neutral-950: #111827; --neutral-700: #374151; --neutral-500: #6B7280;
            --neutral-200: #E5E7EB; --neutral-100: #F3F6FA;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Inter, system-ui, -apple-system, sans-serif;
            background: var(--brand-950); min-height: 100vh; padding: 16px;
            background-image: radial-gradient(circle at 20% 10%, #1d3a5f 0%, transparent 45%),
                              radial-gradient(circle at 85% 90%, #10333d 0%, transparent 40%);
        }
        .shell { max-width: 420px; margin: 32px auto 0; }
        .hero { text-align: center; margin-bottom: 20px; }
        .hero svg { width: 40px; height: 40px; color: var(--brand-400); margin-bottom: 8px; }
        h1 { color: #fff; font-size: 20px; font-weight: 700; }
        .card { background: #fff; border-radius: 20px; padding: 24px; box-shadow: 0 20px 50px rgba(0,0,0,.35); }
        .status-pill {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px;
            background: var(--success-100); color: var(--success-600); border-radius: 999px;
            font-size: 13px; font-weight: 600; margin-bottom: 20px;
        }
        .status-pill span.dot { width: 8px; height: 8px; border-radius: 999px; background: var(--success-600); }
        .row { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; border-bottom: 1px solid var(--neutral-200); font-size: 14px; }
        .row:last-of-type { border-bottom: 0; }
        .row .k { color: var(--neutral-500); font-size: 12px; font-weight: 500; }
        .row .v { color: var(--neutral-950); font-weight: 600; font-variant-numeric: tabular-nums; }
        .btn-logout {
            width: 100%; height: 46px; margin-top: 20px; border: 0; border-radius: 10px; cursor: pointer;
            background: #C03945; color: #fff; font-size: 14px; font-weight: 600;
        }
        .note { text-align: center; font-size: 11px; color: var(--brand-200); opacity: .6; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="shell">
        <div class="hero">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 13a10 10 0 0 1 14 0"/><path d="M8.5 16.5a5 5 0 0 1 7 0"/><path d="M2 8.82a15 15 0 0 1 20 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>
            </svg>
            <h1>Status Koneksi</h1>
        </div>

        <div class="card">
            <span class="status-pill"><span class="dot"></span> Terhubung ke hotspot</span>

            <div class="row"><span class="k">Username</span><span class="v">username Anda</span></div>
            <div class="row"><span class="k">IP address</span><span class="v">10.5.50.x</span></div>
            <div class="row"><span class="k">Uptime</span><span class="v">—</span></div>
            <div class="row"><span class="k">Sisa waktu</span><span class="v">—</span></div>
            <div class="row"><span class="k">Penggunaan data</span><span class="v">—</span></div>

            <button class="btn-logout" type="button" onclick="confirmLogout()">Keluar dari hotspot</button>
        </div>

        <p class="note">Halaman versi MikroTik menampilkan data sesi Anda secara langsung. Ini pratinjau desain.</p>
    </div>

    <script>
        function confirmLogout() {
            if (confirm('Keluar dari hotspot sekarang?')) {
                alert('Pada portal MikroTik yang sesungguhnya, tombol ini mengarah ke $(link-logout).');
            }
        }
    </script>
</body>
</html>

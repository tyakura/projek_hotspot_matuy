<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Koneksi — Matuy Hotspot</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-950: #121A2D;
            --brand-700: #0055A2;
            --brand-400: #3DC2EA;
            --brand-200: #91E2F2;
            --success-600: #16845B;
            --success-100: #DDF5EA;
            --danger-600: #C03945;
            --warning-600: #B7791F;
            --warning-100: #FFF2D6;
            --neutral-950: #111827;
            --neutral-700: #374151;
            --neutral-500: #6B7280;
            --neutral-200: #E5E7EB;
            --neutral-100: #F3F6FA;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--brand-950);
            min-height: 100vh;
            padding: 20px 16px 40px;
            background-image:
                radial-gradient(circle at 15% 15%, rgba(0,85,162,0.4) 0%, transparent 50%),
                radial-gradient(circle at 85% 85%, rgba(61,194,234,0.15) 0%, transparent 45%);
        }

        .shell {
            max-width: 420px;
            margin: 24px auto 0;
        }

        /* Brand */
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
            margin-bottom: 24px;
        }
        .brand-icon {
            width: 40px; height: 40px;
            background: var(--brand-700);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-icon svg { width: 22px; height: 22px; }
        .brand-name { color: #fff; font-size: 16px; font-weight: 700; }
        .brand-sub { color: var(--brand-200); opacity: .6; font-size: 11px; }

        /* Card */
        .card {
            background: #fff;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,.35);
        }

        /* Status pill */
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            background: var(--success-100);
            color: var(--success-600);
        }
        .status-pill .dot {
            width: 8px; height: 8px;
            border-radius: 999px;
            background: var(--success-600);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: .4; }
        }

        /* Info rows */
        .rows { margin-bottom: 20px; }
        .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--neutral-200);
        }
        .row:last-child { border-bottom: none; }
        .row .k {
            font-size: 12px;
            font-weight: 500;
            color: var(--neutral-500);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .row .k svg { width: 14px; height: 14px; }
        .row .v {
            font-size: 14px;
            font-weight: 600;
            color: var(--neutral-950);
            font-variant-numeric: tabular-nums;
            text-align: right;
        }
        .row .v.muted { color: var(--neutral-500); font-weight: 400; font-size: 13px; }

        /* Remaining time warning */
        .time-warning {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: var(--warning-100);
            border: 1px solid rgba(183,121,31,.2);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12px;
            color: var(--warning-600);
            margin-bottom: 16px;
        }
        .time-warning svg { width: 15px; height: 15px; flex-shrink: 0; margin-top: 1px; }

        /* Logout button */
        .btn-logout {
            width: 100%;
            height: 46px;
            border: none;
            border-radius: 10px;
            background: var(--danger-600);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: opacity .15s;
        }
        .btn-logout:hover { opacity: .9; }

        /* Bottom note */
        .note {
            text-align: center;
            font-size: 11px;
            color: rgba(255,255,255,.25);
            margin-top: 20px;
            line-height: 1.6;
        }
        .note a { color: var(--brand-400); text-decoration: none; }
    </style>
</head>
<body>
    <div class="shell">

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
            <div>
                <p class="brand-name">Matuy Hotspot</p>
                <p class="brand-sub">Status Koneksi</p>
            </div>
        </div>

        <div class="card">
            <span class="status-pill">
                <span class="dot"></span> Terhubung ke hotspot
            </span>

            <div class="rows">
                <div class="row">
                    <span class="k">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="5"/><path d="M20 21a8 8 0 0 0-16 0"/>
                        </svg>
                        Username
                    </span>
                    <span class="v">{{ $session['user'] ?? '—' }}</span>
                </div>
                <div class="row">
                    <span class="k">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="8" rx="2"/>
                            <rect x="2" y="14" width="20" height="8" rx="2"/>
                            <line x1="6" y1="6" x2="6.01" y2="6"/>
                            <line x1="6" y1="18" x2="6.01" y2="18"/>
                        </svg>
                        IP Address
                    </span>
                    <span class="v">{{ $session['address'] ?? '—' }}</span>
                </div>
                <div class="row">
                    <span class="k">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        Uptime
                    </span>
                    <span class="v">{{ $session['uptime'] ?? '—' }}</span>
                </div>

                @if(!empty($session['session-time-left']))
                <div class="row">
                    <span class="k">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/>
                            <path d="M12 9v4"/><path d="M12 17h.01"/>
                        </svg>
                        Sisa waktu
                    </span>
                    <span class="v">{{ $session['session-time-left'] }}</span>
                </div>
                @endif

                <div class="row">
                    <span class="k">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <polyline points="19 12 12 19 5 12"/>
                        </svg>
                        Unduhan
                    </span>
                    <span class="v">
                        {{ $session['bytes-in-nice'] ?? \App\Services\MikrotikService::formatBytes($session['bytes-in'] ?? 0) }}
                    </span>
                </div>
                <div class="row">
                    <span class="k">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="19" x2="12" y2="5"/>
                            <polyline points="5 12 12 5 19 12"/>
                        </svg>
                        Unggahan
                    </span>
                    <span class="v">
                        {{ $session['bytes-out-nice'] ?? \App\Services\MikrotikService::formatBytes($session['bytes-out'] ?? 0) }}
                    </span>
                </div>

                @if(!empty($session['mac-address']))
                <div class="row">
                    <span class="k">MAC Address</span>
                    <span class="v muted">{{ $session['mac-address'] }}</span>
                </div>
                @endif
            </div>

            @if(isset($unavailable) && $unavailable)
            <div style="background:var(--neutral-100);border-radius:10px;padding:14px;text-align:center;margin-bottom:16px;">
                <p style="font-size:13px;color:var(--neutral-500);">Data tidak tersedia — MikroTik tidak terhubung.</p>
            </div>
            @endif

            <button class="btn-logout" onclick="document.getElementById('logoutForm').submit()">
                Keluar dari hotspot
            </button>
        <form method="POST" action="{{ route('portal.logout') }} ">
            @csrf
            <button type="submit">Logout</button>
        </form>
        </div>

        <p class="note">
            Data diambil langsung dari router MikroTik.<br>
            <a href="{{ route('portal.login') }}">← Kembali ke login</a>
        </p>
    </div>
</body>
</html>

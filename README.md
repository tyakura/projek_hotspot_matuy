# Smart Hotspot Management System

Aplikasi web administrator untuk pengelolaan hotspot MikroTik (proyek gabungan XI TKJ & RPL).
Dibangun sesuai **PRD.md**, **ERD.md**, dan **DESIGN.md**.

## Arsitektur

```
[ Ponsel/WiFi ] ⇄ [ MikroTik hAP lite (captive portal + sumber data) ]
                        │  MikroTik API (port 8728, hanya dari server)
                        ▼
[ Laravel (Debian Server) ] ⇄ [ Dashboard Admin (browser) ]
        │
        └─ PostgreSQL/MySQL/SQLite: admin, log aktivitas (bukan data router)
```

- **MikroTik adalah sumber utama data.** Akun hotspot dan sesi aktif selalu
  dibaca/diubah langsung melalui API. Jika router tidak terjangkau, aplikasi
  menampilkan status error — tidak pernah data dummy.
- Database aplikasi hanya menyimpan `users` (admin), `hotspot_user_records`
  (metadata referensi opsional), dan `admin_action_logs`.
- Kredensial API MikroTik hanya berada di `.env` (backend), tidak pernah
  di HTML/JS.

## Fitur

| Kode | Fitur |
|---|---|
| ADM-01 | Login admin (hash bcrypt, sesi) |
| ADM-02 | Dashboard ringkasan (akun, aktif, trafik) |
| ADM-03 | Daftar pengguna aktif dari `/ip/hotspot/active` |
| ADM-04 | Detail sesi (username, IP, MAC, uptime, sisa waktu, trafik) |
| ADM-05 | CRUD akun hotspot via `/ip/hotspot/user` |
| ADM-06 | Batas durasi (`limit-uptime`, format `1h`, `30m`, `1d`) |
| ADM-07 | Disconnect sesi via `/ip/hotspot/active/remove` + verifikasi |
| ADM-08 | Status integrasi MikroTik di dashboard |
| FR-14 | Log aktivitas admin (tanpa password) |
| CAP-01–04 | Captive portal di `public/hotspot/` (login, status, redirect, error, logout) |

## Cara menjalankan (development)

```bash
composer install
cp .env.example .env        # lalu isi MIKROTIK_*
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed  # admin: admin@hotspot.local / admin123 (ubah via .env)
npm install && npm run build
php artisan serve           # http://localhost:8000
```

Variabel `.env` penting:

```
MIKROTIK_HOST=192.168.88.1     # IP router dari sisi server
MIKROTIK_API_PORT=8728
MIKROTIK_USERNAME=apiuser      # user API khusus (buat di Winbox)
MIKROTIK_PASSWORD=...
ADMIN_EMAIL / ADMIN_PASSWORD   # akun admin awal seeder
```

## Konfigurasi MikroTik (tim TKJ)

1. Aktifkan Hotspot Server (IP > Hotspot), HTML directory: `hotspot`.
2. Aktifkan layanan API: `/ip service enable api`, dan batasi `address`
   hanya ke IP Debian Server. **Jangan buka 8728 ke internet.**
3. Buat user API: `/user add name=apiuser group=read write password=...`.
4. Unggah captive portal: seret isi `public/hotspot/` ke folder `hotspot`
   di Winbox > Files (lihat `public/hotspot/README.txt`).
5. Buat profile hotspot (mis. `1jam`: `rate-limit`/`shared-users`) sesuai
   kebutuhan durasi; akun dibuat dari aplikasi admin.

## Deployment (Debian + Nginx + Cloudflare Tunnel)

```bash
# di Debian (Bridged Adapter, dapat menjangkau IP MikroTik)
sudo apt install php8.3-fpm php8.3-sqlite3 php8.3-mbstring php8.3-xml nginx
git clone <repo> /var/www/hotspot && cd /var/www/hotspot
composer install --no-dev --optimize-autoloader
cp .env.example .env  # APP_ENV=production, APP_DEBUG=false, isi MIKROTIK_*
php artisan key:generate && php artisan migrate --seed
npm ci && npm run build
# Nginx: root -> public/, try_files URI /index.php
cloudflared tunnel --url http://localhost:80   # domain publik kelompok
```

## Struktur kode penting

```
app/Services/Mikrotik/RouterOsClient.php  — klien API RouterOS (PHP murni)
app/Services/MikrotikService.php          — sesi aktif, CRUD akun, disconnect
app/Models/AdminActionLog.php            — log tindakan admin
app/Models/HotspotUserRecord.php          — metadata referensi
app/Http/Controllers/…                    — Auth, Dashboard, Session, Account, Log
resources/views/…                         — Blade + Tailwind v4 (DESIGN.md)
public/hotspot/                           — captive portal untuk router
```

## Pengujian singkat

1. Login admin → dashboard menampilkan status koneksi MikroTik.
2. `Akun hotspot` → tambah akun (mis. `tes01`, durasi `1h`) → verifikasi
   muncul di Winbox `/ip hotspot user`.
3. Sambungkan ponsel ke Wi-Fi → captive portal login `tes01` →
   halaman status muncul.
4. `Pengguna aktif` → putuskan sesi → ponsel terputus.
5. `Log aktivitas` mencatat setiap aksi di atas.
# web_hotspot_taya_maliq
# web_hotspot_taya_maliq

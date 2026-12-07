CAPTIVE PORTAL — SMART HOTSPOT MANAGEMENT SYSTEM
=================================================

Folder ini berisi halaman captive portal yang dijalankan oleh MikroTik
(HTML login, status, redirect, error, logout, dan md5.js untuk CHAP).

CARA UNGGAH KE ROUTER
---------------------
1. Buka Winbox, sambungkan ke RouterBoard (RB941-2nD-TC / hAP lite).
2. Buka menu Files.
3. Cari folder "hotspot" di daftar file (dibuat otomatis saat hotspot
   aktif: IP > Hotspot Server > server1 > HTML Directory).
4. Seret (drag & drop) SEMUA file di folder ini ke dalam folder hotspot,
   atau gunakan FTP:
     ftp <IP-ROUTER>  (user: admin)
     cd hotspot
     put login.html md5.js status.html redirect.html error.html logout.html
5. Uji: sambungkan ponsel ke Wi-Fi hotspot, captive portal akan memakai
   login.html ini.

VARIABEL TEMPLATE MIKROTIK YANG DIPAKAI
--------------------------------------
login.html   : $(link-login-only), $(chap-id), $(chap-challenge),
               $(link-orig), $(username), $(error)
status.html  : $(username), $(ip), $(uptime), $(session-time-left),
               $(bytes-in-nice), $(bytes-out-nice), $(link-logout)
redirect.html: $(link-redirect)
error.html   : $(error), $(link-login)
logout.html  : $(username), $(uptime), $(bytes-in-nice),
               $(bytes-out-nice), $(link-login)

Jika suatu variabel tidak tersedia pada versi RouterOS yang dipakai,
baris terkait tidak akan berisi data valid — jangan menggantinya dengan
data rekaan.

KONFIGURASI MIKROTIK YANG DIPERLUKAN
------------------------------------
- IP > Hotspot Server: aktif, HTML Directory = hotspot (default).
- Login By: HTTPS CHAP / HTTP CHAP (md5.js menangani CHAP).
- /ip service api: aktif, address dibatasi hanya IP Debian Server
  (jangan buka port 8728 ke internet publik).
- Buat user API khusus untuk aplikasi (mis. "apiuser") dengan password kuat.

Login pengguna hotspot TETAP divalidasi oleh MikroTik, bukan oleh
aplikasi web.

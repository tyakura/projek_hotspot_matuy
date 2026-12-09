SMART HOTSPOT MATUY — MIKROTIK HTML PORTAL (CHAP PATCH)
======================================================

ISI FOLDER
----------
login.html    Halaman login RouterOS HotSpot
alogin.html   Pengalihan setelah login berhasil ke halaman status
md5.js        Fungsi MD5 yang dipakai HTTP-CHAP
status.html   Halaman status pengguna yang sudah login
logout.html   Halaman setelah logout
error.html    Halaman kesalahan fatal
redirect.html Halaman pengalihan

INSTALASI AMAN
--------------
1. Backup folder HTML HotSpot router saat ini.
2. Ekstrak ZIP di komputer.
3. Upload ISI folder hotspot-matuy ini ke folder HotSpot yang dipakai server profile,
   atau upload folder ini dan atur HTML Directory ke hotspot-matuy.
4. Jangan membuat folder bersarang hotspot-matuy/hotspot-matuy.
5. Periksa IP > Hotspot > Server Profiles > HTML Directory.
6. Pastikan alogin.html dan status.html berada di folder HTML Directory yang sama.
7. Uji dengan satu akun HotSpot lokal yang valid.

PERBAIKAN CHAP
--------------
Nilai $(chap-id) dan $(chap-challenge) dipakai langsung di literal JavaScript.
RouterOS menampilkan challenge dalam bentuk byte escape; bila nilainya dipindah
ke atribut HTML terlebih dahulu, escape tersebut dapat diperlakukan sebagai teks
biasa dan menghasilkan hash yang salah. Patch ini mengikuti mekanisme CHAP RouterOS.

CATATAN
-------
- Gunakan http-chap atau https sesuai konfigurasi router.
- Jangan aktifkan PAP untuk jaringan yang tidak tepercaya.
- Jika login masih invalid, periksa Log MikroTik dan cocokkan User > Server,
  MAC Address, status disabled, profile, dan Use RADIUS.
- Folder ini tidak menggantikan file Laravel .blade.php.

PENGALIHAN SETELAH LOGIN
------------------------
- login.html mengisi parameter dst dengan $(link-status).
- popup diatur false agar status dibuka di tab/jendela yang sama.
- alogin.html mengarahkan browser ke $(link-status) setelah autentikasi sukses.
- Dengan demikian, pengguna diarahkan ke halaman status, bukan URL awal yang diminta.

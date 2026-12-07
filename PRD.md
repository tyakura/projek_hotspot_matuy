# PRD.md
# SMART HOTSPOT MANAGEMENT SYSTEM

**Versi:** 1.0  
**Jenis proyek:** Proyek gabungan kelas XI TKJ & RPL  
**Target pengerjaan:** Maksimal 2 hari

---

## 1. Ringkasan Produk

Smart Hotspot Management System adalah sistem pengelolaan jaringan hotspot MikroTik yang terintegrasi dengan aplikasi web administrator dan captive portal untuk pengguna.

Sistem terdiri dari tiga bagian utama:

1. **Infrastruktur jaringan hotspot:** MikroTik RouterBoard menjadi pusat autentikasi dan sumber data akun serta sesi hotspot.
2. **Aplikasi web administrator:** digunakan admin untuk memantau pengguna aktif, mengelola akun hotspot, mengatur batas durasi akses, dan memutus sesi pengguna.
3. **Captive portal pengguna:** halaman login hotspot yang menggunakan autentikasi MikroTik, kemudian mengarahkan pengguna ke halaman informasi/status koneksi.

Aplikasi web berkomunikasi dengan MikroTik melalui MikroTik API. Data sesi yang ditampilkan harus berasal dari perangkat MikroTik yang sebenarnya, bukan data dummy.

## 2. Latar Belakang dan Masalah

Pengelolaan hotspot membutuhkan cara untuk:
- Mengautentikasi pengguna Wi-Fi melalui akun hotspot.
- Mengetahui siapa saja yang sedang terhubung.
- Mengelola akun hotspot dan batas waktu akses.
- Mengakhiri sesi pengguna ketika diperlukan.
- Menyediakan tampilan web yang mudah dipahami oleh administrator dan pengguna.

Sistem ini menggabungkan konfigurasi jaringan dari tim TKJ dengan aplikasi dan UI/UX dari tim RPL.

## 3. Tujuan Produk

- Menyediakan hotspot MikroTik yang dapat digunakan melalui captive portal.
- Menyediakan dashboard administrator berbasis web.
- Menampilkan data pengguna dan sesi aktif yang bersumber dari MikroTik.
- Memungkinkan admin membuat, melihat, mengubah, dan menghapus akun hotspot.
- Memungkinkan admin mengatur durasi akses dan memutus sesi.
- Menampilkan informasi koneksi setelah pengguna berhasil login.
- Menjalankan aplikasi pada Debian Server dan membuatnya dapat diakses melalui domain publik kelompok.

## 4. Pengguna dan Hak Akses

### 4.1 Administrator

Administrator menggunakan halaman login khusus admin. Administrator dapat:
- Melihat ringkasan hotspot.
- Melihat daftar pengguna aktif.
- Melihat informasi sesi pengguna.
- Mengelola akun hotspot.
- Mengatur durasi atau batas penggunaan.
- Memutus sesi pengguna yang sedang aktif.

### 4.2 Pengguna Hotspot

Pengguna hotspot:
- Menghubungkan perangkat ke Wi-Fi.
- Membuka captive portal yang ditampilkan MikroTik.
- Login menggunakan akun hotspot.
- Mendapatkan akses jaringan setelah autentikasi berhasil.
- Melihat halaman informasi/status koneksi setelah login.

Halaman pengguna dan halaman administrator harus dipisahkan.

## 5. Ruang Lingkup Fitur

### 5.1 Fitur Administrator

| ID | Fitur | Deskripsi | Prioritas |
|---|---|---|---|
| ADM-01 | Login admin | Admin masuk menggunakan akun aplikasi | Wajib |
| ADM-02 | Dashboard | Menampilkan ringkasan kondisi hotspot | Wajib |
| ADM-03 | Pengguna aktif | Menampilkan sesi aktif dari MikroTik | Wajib |
| ADM-04 | Detail sesi | Menampilkan informasi koneksi yang tersedia | Wajib |
| ADM-05 | CRUD akun hotspot | Membuat, melihat, mengubah, dan menghapus akun pada MikroTik melalui API | Wajib |
| ADM-06 | Batas durasi | Mengatur batas durasi atau penggunaan akun | Wajib |
| ADM-07 | Disconnect pengguna | Memutus sesi aktif melalui MikroTik API | Wajib |
| ADM-08 | Status integrasi | Memberi informasi jika koneksi aplikasi ke MikroTik gagal | Disarankan |

Informasi sesi yang ditampilkan mengikuti data yang tersedia dari MikroTik:
- Username.
- IP address.
- MAC address.
- Waktu login.
- Uptime.
- Sisa waktu, jika tersedia.
- Total upload dan download.
- Kecepatan upload dan download, jika tersedia.
- Status koneksi.

Jangan menampilkan informasi perangkat yang tidak disediakan oleh sumber data, seperti model atau nama perangkat, seolah-olah data tersebut benar.

### 5.2 Fitur Captive Portal

| ID | Fitur | Deskripsi | Prioritas |
|---|---|---|---|
| CAP-01 | Halaman login | Halaman login yang digunakan oleh mekanisme captive portal MikroTik | Wajib |
| CAP-02 | Autentikasi | Kredensial diverifikasi oleh MikroTik | Wajib |
| CAP-03 | Redirect | Setelah login berhasil, pengguna diarahkan ke halaman status/informasi | Wajib |
| CAP-04 | Informasi koneksi | Menampilkan informasi koneksi yang tersedia untuk pengguna | Wajib |

Captive portal bukan halaman login administrator. Autentikasi pengguna hotspot tetap dilakukan oleh MikroTik.

### 5.3 Fitur Durasi Akses

- Admin dapat menentukan batas durasi penggunaan akun.
- Mekanisme pembatasan dijalankan oleh konfigurasi atau mekanisme yang didukung MikroTik.
- Setelah batas durasi tercapai, sesi harus berakhir dan akun mengikuti aturan penggunaan ulang yang ditentukan saat konfigurasi.
- Pengujian harus memastikan perilaku akun setelah sesi berakhir, termasuk apakah akun dapat login kembali sebelum masa akses berakhir.

Dokumen proyek menyebut penggunaan `limit-uptime` atau mekanisme expiry lain sebagai kemungkinan implementasi. Mekanisme final ditentukan saat konfigurasi MikroTik.

## 6. Alur Penggunaan

### 6.1 Alur Pengguna Hotspot

1. Pengguna menghubungkan perangkat ke jaringan Wi-Fi kelompok.
2. MikroTik mengarahkan pengguna ke captive portal.
3. Pengguna memasukkan username dan password hotspot.
4. MikroTik memvalidasi akun.
5. Jika valid, MikroTik memberikan akses jaringan.
6. Pengguna diarahkan ke halaman informasi/status koneksi.

### 6.2 Alur Administrator

1. Admin membuka domain publik aplikasi.
2. Admin login melalui halaman administrator.
3. Aplikasi backend menghubungi MikroTik melalui API.
4. Dashboard mengambil dan menampilkan data aktual dari MikroTik.
5. Admin dapat mengelola akun, mengatur durasi, atau memutus sesi.
6. Backend mengirim perubahan ke MikroTik melalui API.
7. Hasil perubahan diverifikasi dengan membaca kembali data dari MikroTik.

## 7. Kebutuhan Fungsional

- **FR-01:** Sistem menyediakan autentikasi administrator.
- **FR-02:** Sistem menyediakan dashboard hotspot.
- **FR-03:** Sistem mengambil daftar sesi aktif langsung dari MikroTik.
- **FR-04:** Sistem menampilkan detail sesi sesuai data yang tersedia.
- **FR-05:** Admin dapat membuat akun hotspot melalui aplikasi.
- **FR-06:** Admin dapat melihat dan mengubah akun hotspot.
- **FR-07:** Admin dapat menghapus akun hotspot.
- **FR-08:** Admin dapat mengatur batas durasi penggunaan akun.
- **FR-09:** Admin dapat memutus sesi pengguna aktif.
- **FR-10:** Captive portal menerima login pengguna hotspot.
- **FR-11:** MikroTik memvalidasi kredensial pengguna hotspot.
- **FR-12:** Pengguna yang berhasil login diarahkan ke halaman status.
- **FR-13:** Sistem menampilkan kegagalan koneksi/API dengan pesan yang jelas.
- **FR-14:** Aksi penting administrator dicatat untuk kebutuhan riwayat dan pemeriksaan.

## 8. Kebutuhan Non-Fungsional

### Keamanan
- Kredensial MikroTik hanya disimpan dan digunakan di sisi backend/server.
- Jangan pernah menaruh username/password API MikroTik di JavaScript, HTML, atau browser.
- Batasi akses API MikroTik hanya dari server yang membutuhkan.
- Jangan membuka port API MikroTik ke internet publik.
- Lindungi halaman administrator dengan autentikasi.
- Simpan password admin dalam bentuk hash.
- Rahasiakan kredensial server, database, dan MikroTik.

### Kinerja dan Keandalan
- Dashboard harus menampilkan data terbaru yang berhasil diambil dari MikroTik.
- Jika MikroTik tidak dapat dijangkau, aplikasi harus menampilkan status error atau data tidak tersedia, bukan menggantinya dengan data dummy.
- Aksi perubahan harus memberikan umpan balik berhasil/gagal.
- Sistem harus stabil selama demonstrasi proyek.

### Kemudahan Penggunaan
- Tampilan admin dan captive portal harus jelas dan responsif.
- Navigasi, form, tombol, status, dan notifikasi harus mudah dipahami.
- Bagian yang relevan harus dapat digunakan melalui browser ponsel.

## 9. Rancangan Teknologi

Teknologi yang disebut atau diperbolehkan dalam dokumen proyek:

| Bagian | Teknologi |
|---|---|
| Router hotspot | MikroTik RouterBoard RB941-2nD-TC (hAP lite) |
| Backend web | Laravel |
| Frontend | Blade + Tailwind CSS atau pendekatan frontend yang disepakati |
| Database aplikasi | PostgreSQL atau MySQL |
| Integrasi router | MikroTik API |
| Server | Debian Server pada VirtualBox |
| Web server | Nginx atau web server sejenis |
| Publikasi aplikasi | Cloudflare Tunnel |
| Desain UI/UX | Figma |
| Editor | Google Antigravity atau VS Code |

**Catatan arsitektur:** MikroTik merupakan sumber utama data akun hotspot dan sesi aktif. Database aplikasi digunakan untuk data internal aplikasi, seperti akun administrator dan log aktivitas. Jika aplikasi menyimpan salinan metadata akun hotspot, salinan tersebut tidak boleh dianggap lebih berwenang daripada data pada MikroTik.

Cloudflare Tunnel digunakan untuk mempublikasikan aplikasi web. Tunnel tidak otomatis menghubungkan Debian dengan MikroTik. Koneksi backend ke MikroTik tetap harus tersedia melalui jaringan lokal atau jalur jaringan yang dikonfigurasi.

## 10. Batasan Proyek

Tidak termasuk dalam target proyek:
- Sistem pembayaran atau billing.
- Aplikasi mobile khusus.
- Analitik lanjutan yang kompleks.
- Penggantian data MikroTik dengan data dummy.
- Pengelolaan jaringan di luar kebutuhan hotspot proyek.

## 11. Kebutuhan Infrastruktur

### Perangkat dan perangkat lunak
- MikroTik RouterBoard RB941-2nD-TC (hAP lite).
- Laptop/PC.
- Debian Server ISO dan VirtualBox.
- Kabel Ethernet Cat5e/Cat6.
- Koneksi internet.
- Ponsel untuk pengujian Wi-Fi dan captive portal.
- Winbox.
- Browser.
- Figma.
- VS Code atau Google Antigravity.
- Switch dan ponsel tambahan jika tersedia.

### Rekomendasi VM Debian
- RAM: 2–4 GB.
- CPU: 2 core.
- Storage: 25–40 GB.
- Network Adapter: Bridged Adapter.
- Web server: Nginx atau sejenisnya.
- Database: PostgreSQL atau MySQL.

Pastikan Debian dapat menjangkau alamat IP MikroTik melalui jaringan yang sesuai.

## 12. Pembagian Tugas

### Tim TKJ
- Mengonfigurasi MikroTik dan hotspot.
- Memastikan konektivitas MikroTik, Debian, dan perangkat pengujian.
- Mengatur user/profile/session/durasi pada MikroTik.
- Mengelola Debian Server.
- Membantu integrasi dan pengujian jaringan.

### Tim RPL
- Mengembangkan aplikasi web administrator.
- Membuat dashboard dan daftar pengguna aktif.
- Membuat fitur CRUD akun, durasi, dan disconnect.
- Mengintegrasikan backend Laravel dengan MikroTik API.
- Membuat captive portal dan halaman status.
- Membantu deployment dan pengujian.

### UI/UX bersama
- Menentukan alur pengguna.
- Membuat wireframe.
- Menentukan warna, tipografi, komponen, dan layout.
- Membuat desain di Figma.
- Setiap anggota berkontribusi pada minimal satu bagian UI.
- Melakukan review terhadap implementasi.

## 13. Kriteria Penerimaan dan Pengujian

### Pengujian jaringan
- [ ] Perangkat dapat terhubung ke Wi-Fi hotspot.
- [ ] Captive portal muncul.
- [ ] Login hotspot berhasil untuk akun yang valid.
- [ ] Akun mengikuti konfigurasi akses yang ditentukan.
- [ ] Batas durasi bekerja.
- [ ] Disconnect mengakhiri sesi.
- [ ] Perilaku login ulang sesuai aturan akun yang ditetapkan.

### Pengujian aplikasi admin
- [ ] Admin dapat login.
- [ ] Dashboard menampilkan data aktual MikroTik.
- [ ] Daftar pengguna aktif sesuai sesi pada MikroTik.
- [ ] Informasi sesi sesuai data yang tersedia.
- [ ] CRUD akun mengubah data pada MikroTik.
- [ ] Pengaturan durasi diterapkan pada MikroTik.
- [ ] Disconnect benar-benar memutus sesi pada MikroTik.
- [ ] Aplikasi menangani kegagalan koneksi API dengan jelas.

### Pengujian UI/UX dan deployment
- [ ] Tampilan admin dan pengguna konsisten dengan desain.
- [ ] Navigasi, form, tombol, dan notifikasi berfungsi.
- [ ] Halaman relevan dapat dibuka melalui browser ponsel.
- [ ] Aplikasi berjalan pada Debian.
- [ ] Aplikasi dapat diakses melalui domain publik kelompok.
- [ ] Koneksi Debian ke MikroTik tersedia selama demonstrasi.
- [ ] Setiap anggota dapat menjelaskan kontribusinya.

## 14. Deliverables

1. MikroTik hotspot yang telah dikonfigurasi.
2. Aplikasi web administrator yang berjalan pada Debian dan dapat diakses melalui domain publik.
3. Integrasi MikroTik API dengan data aktual.
4. Captive portal dan halaman status setelah login.
5. Desain UI/UX atau wireframe.
6. Source code dan konfigurasi.
7. Dokumentasi singkat arsitektur, alur, fitur, cara menjalankan, dan cara menguji.
8. Screenshot atau video pengujian.
9. Materi presentasi dan demonstrasi.

## 15. Risiko dan Antisipasi

| Risiko | Dampak | Antisipasi |
|---|---|---|
| Debian tidak dapat menjangkau MikroTik | Data dan aksi API gagal | Periksa IP, adapter jaringan, routing, dan firewall |
| API MikroTik tidak aktif/terblokir | Integrasi gagal | Periksa layanan API dan pembatasan akses |
| Data sesi tidak tersedia | Dashboard tidak lengkap | Sesuaikan tampilan dengan field yang benar-benar disediakan |
| Tunnel aktif tetapi API gagal | Website publik bisa dibuka tetapi router tidak terhubung | Uji koneksi Debian ke MikroTik secara terpisah |
| Waktu pengerjaan hanya 2 hari | Fitur berisiko tidak selesai | Prioritaskan fitur wajib dan uji alur utama lebih dahulu |

## 16. Prioritas Pengerjaan 2 Hari

### Hari 1
- Konfigurasi dasar MikroTik dan captive portal.
- Menyiapkan Debian dan konektivitas ke MikroTik.
- Membuat struktur Laravel dan database aplikasi.
- Membuat login admin, layout, dan dashboard awal.
- Menyusun wireframe UI/UX.

### Hari 2
- Integrasi MikroTik API.
- Menyelesaikan daftar sesi, CRUD akun, durasi, dan disconnect.
- Menyelesaikan captive portal dan halaman status.
- Deployment melalui Cloudflare Tunnel.
- Pengujian end-to-end, dokumentasi, dan persiapan demo.

Urutan ini adalah usulan pembagian waktu agar fitur inti selesai lebih dahulu. Sesuaikan dengan kondisi perangkat dan pembagian kerja kelompok.

## 17. Hal yang Perlu Diputuskan Saat Implementasi

- Apakah database aplikasi menggunakan PostgreSQL atau MySQL.
- Metode autentikasi admin dan kebijakan pembuatan akun admin.
- Mekanisme final pembatasan durasi dan masa berlaku akun di MikroTik.
- Field status koneksi yang benar-benar tersedia dari versi RouterOS/perangkat.
- Apakah metadata akun hotspot perlu disimpan sebagai salinan di database aplikasi atau cukup dikelola langsung melalui MikroTik.
- Domain publik dan konfigurasi Cloudflare Tunnel kelompok.

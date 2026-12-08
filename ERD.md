ERD.md
SMART HOTSPOT MANAGEMENT SYSTEM
Versi: 1.0
Database aplikasi: PostgreSQL atau MySQL
Sumber data hotspot: MikroTik RouterBoard melalui MikroTik API
1. Prinsip Perancangan Data
Sistem memiliki dua kelompok data:
1. Data internal aplikasi, disimpan pada database Laravel, misalnya akun administrator dan log aktivitas.
2. Data hotspot, dikelola oleh MikroTik. Akun hotspot dan sesi aktif harus dibaca atau diubah melalui MikroTik API.
MikroTik adalah sumber utama (source of truth) untuk akun hotspot dan sesi aktif. Database aplikasi tidak boleh menjadi pengganti data router.

Karena sesi aktif bersifat aktual dan berasal dari MikroTik, sesi tidak wajib disimpan permanen dalam database aplikasi. Dashboard dapat mengambilnya langsung dari API ketika diperlukan.
2. Entitas Database Aplikasi
ERD inti yang disarankan untuk versi proyek ini terdiri dari:
- admins: akun administrator aplikasi.
- hotspot_user_records: metadata opsional/salinan referensi akun hotspot yang dikelola aplikasi.
- admin_action_logs: catatan tindakan administrator.
hotspot_user_records bersifat opsional. Jika tim memilih untuk tidak menyimpan metadata akun hotspot di database aplikasi, fitur pengelolaan akun dapat langsung membaca dan menulis ke MikroTik, sementara ERD inti cukup menggunakan admins dan admin_action_logs.
3. ERD
```mermaid
erDiagram
    ADMINS ||--o{ ADMIN_ACTION_LOGS : performs
    ADMINS ||--o{ HOTSPOT_USER_RECORDS : manages

    ADMINS {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        timestamp created_at
        timestamp updated_at
    }

    HOTSPOT_USER_RECORDS {
        bigint id PK
        bigint created_by FK
        varchar username UK
        varchar profile_name
        varchar limit_uptime
        timestamp valid_until
        varchar sync_status
        timestamp last_synced_at
        timestamp created_at
        timestamp updated_at
    }

    ADMIN_ACTION_LOGS {
        bigint id PK
        bigint admin_id FK
        varchar action
        varchar target_username
        text description
        varchar result
        timestamp created_at
    }
```
4. Detail Tabel
4.1 admins
Menyimpan akun administrator untuk masuk ke aplikasi web. Tabel ini terpisah dari akun hotspot pengguna.
Kolom	Tipe data	Keterangan
id	BIGINT, PK	ID admin
name	VARCHAR(100)	Nama admin
email	VARCHAR(150), UNIQUE	Email/login admin
password	VARCHAR(255)	Password yang sudah di-hash
created_at	TIMESTAMP	Waktu data dibuat
updated_at	TIMESTAMP	Waktu data diperbarui


Catatan:
- Password tidak boleh disimpan dalam bentuk teks biasa.
- Akun admin digunakan oleh Laravel, bukan untuk login Wi-Fi.
4.2 hotspot_user_records
Menyimpan metadata referensi akun hotspot jika tim membutuhkan catatan lokal di aplikasi. Akun sebenarnya tetap dikelola pada MikroTik.
Kolom	Tipe data	Keterangan
id	BIGINT, PK	ID record lokal
created_by	BIGINT, FK	Admin yang membuat/mencatat data
username	VARCHAR(100), UNIQUE	Username akun pada MikroTik
profile_name	VARCHAR(100), NULL	Nama profile hotspot jika digunakan
limit_uptime	VARCHAR(50), NULL	Batas uptime sesuai format yang diterapkan
valid_until	TIMESTAMP, NULL	Waktu akhir akses jika mekanisme expiry digunakan
sync_status	VARCHAR(30)	Status sinkronisasi dengan MikroTik
last_synced_at	TIMESTAMP, NULL	Waktu terakhir sinkronisasi
created_at	TIMESTAMP	Waktu record dibuat
updated_at	TIMESTAMP	Waktu record diperbarui


Aturan:
- username harus cocok dengan username pada MikroTik.
- Kolom ini bukan sumber autentikasi.
- Perubahan akun harus dikirim ke MikroTik melalui backend.
- sync_status dapat berisi nilai seperti synced, pending, atau failed.
- limit_uptime dan valid_until digunakan sesuai mekanisme durasi yang benar-benar dipilih tim. Tidak semua mekanisme perlu digunakan bersamaan.
- Jika data lokal berbeda dengan MikroTik, status router menjadi acuan dan aplikasi perlu melakukan sinkronisasi atau menampilkan peringatan.
4.3 admin_action_logs
Mencatat tindakan penting yang dilakukan administrator.
Kolom	Tipe data	Keterangan
id	BIGINT, PK	ID log
admin_id	BIGINT, FK	Admin yang melakukan tindakan
action	VARCHAR(50)	Jenis tindakan, misalnya create_user, update_user, delete_user, set_duration, disconnect_user
target_username	VARCHAR(100), NULL	Username hotspot yang menjadi target
description	TEXT, NULL	Keterangan tindakan
result	VARCHAR(30)	Hasil tindakan, misalnya success atau failed
created_at	TIMESTAMP	Waktu tindakan


Catatan:
- Log membantu admin dan tim memeriksa tindakan yang telah dilakukan.
- Jangan menyimpan password hotspot atau kredensial API ke dalam log.
5. Relasi Antarentitas
Relasi	Kardinalitas	Penjelasan
admins → admin_action_logs	1 : N	Satu admin dapat memiliki banyak catatan aktivitas
admins → hotspot_user_records	1 : N	Satu admin dapat membuat/mencatat banyak metadata akun hotspot


target_username pada admin_action_logs disimpan sebagai referensi teks, bukan foreign key, karena akun hotspot dikelola oleh MikroTik dan dapat dihapus langsung dari router.
6. Data yang Tidak Disimpan sebagai Tabel Utama
6.1 Active Hotspot Sessions
Sesi aktif diambil langsung dari MikroTik API. Contoh field yang dapat ditampilkan jika tersedia:
Field tampilan	Sumber
Username	MikroTik active session
IP address	MikroTik active session
MAC address	MikroTik active session
Login time	Data sesi MikroTik, jika tersedia
Uptime	MikroTik active session
Remaining time	Data MikroTik, jika tersedia
Total upload/download	Counter trafik MikroTik
Upload/download speed	Data trafik yang tersedia atau hasil pengukuran aplikasi yang valid
Connection status	Status sesi MikroTik


Sesi aktif tidak perlu dibuat sebagai tabel permanen untuk kebutuhan dashboard dasar. Backend dapat mengambil data saat halaman dashboard dimuat atau saat dilakukan refresh.
6.2 Password Hotspot
Password akun hotspot berada pada pengelolaan akun MikroTik. Jangan menyalin password ke tabel lokal kecuali ada kebutuhan yang benar-benar disetujui dan rancangan keamanan yang jelas. Untuk proyek ini, lebih aman agar backend mengirim kredensial ke MikroTik saat pembuatan/perubahan akun tanpa menyimpannya sebagai salinan di database aplikasi.
6.3 Informasi Perangkat
Jangan membuat kolom model perangkat atau nama perangkat jika informasi tersebut tidak tersedia dari MikroTik. Tampilkan hanya informasi yang benar-benar didukung oleh data sumber.
7. Alur Data
7.1 Admin membuat akun hotspot
1. Admin mengisi form akun di web.
2. Laravel memvalidasi input.
3. Backend mengirim perintah pembuatan akun ke MikroTik API.
4. Backend memeriksa hasil dari MikroTik.
5. Jika fitur metadata lokal digunakan, aplikasi menyimpan atau memperbarui hotspot_user_records.
6. Aplikasi mencatat tindakan pada admin_action_logs.
7.2 Admin melihat pengguna aktif
1. Admin membuka dashboard.
2. Laravel meminta daftar sesi aktif ke MikroTik API.
3. MikroTik mengembalikan data sesi.
4. Laravel mengirim data aktual ke halaman dashboard.
5. Jika API gagal, aplikasi menampilkan status tidak tersedia atau pesan error. Jangan menggantinya dengan data dummy.
7.3 Admin memutus sesi
1. Admin memilih pengguna aktif.
2. Laravel mengirim perintah disconnect ke MikroTik API.
3. MikroTik mengakhiri sesi pengguna.
4. Backend memeriksa ulang daftar sesi.
5. Hasil tindakan dicatat ke admin_action_logs.
7.4 Pengguna login melalui captive portal
1. Perangkat pengguna diarahkan ke halaman captive portal MikroTik.
2. Pengguna memasukkan username dan password.
3. MikroTik memvalidasi akun.
4. Jika berhasil, MikroTik memberikan akses jaringan.
5. Pengguna diarahkan ke halaman status.
6. Halaman status menampilkan informasi koneksi yang tersedia.
Alur captive portal tidak menggunakan tabel admins. Akun hotspot juga bukan akun administrator aplikasi.
8. Aturan Integritas Data
- Email admin harus unik.
- Username pada hotspot_user_records harus unik jika tabel opsional tersebut digunakan.
- created_by mengacu pada admins.id.
- admin_id pada log mengacu pada admins.id.
- Password admin wajib di-hash.
- Kredensial API MikroTik tidak boleh disimpan pada tabel log.
- Perubahan akun hotspot harus dikonfirmasi oleh respons MikroTik.
- Status sinkronisasi lokal harus menunjukkan apakah perubahan berhasil diterapkan.
- Data sesi aktif harus berasal dari MikroTik, bukan data contoh yang disimpan di database.
9. Catatan Implementasi Laravel
Contoh model yang dapat dibuat:
- Admin atau menggunakan model autentikasi Laravel yang disesuaikan.
- HotspotUserRecord jika metadata lokal diperlukan.
- AdminActionLog.
Integrasi MikroTik sebaiknya ditempatkan pada service backend tersendiri, misalnya:
app/
├── Models/
│   ├── Admin.php
│   ├── HotspotUserRecord.php
│   └── AdminActionLog.php
├── Services/
│   └── MikrotikService.php
└── Http/
    └── Controllers/
        ├── DashboardController.php
        ├── HotspotUserController.php
        └── ActiveSessionController.php
MikrotikService bertanggung jawab untuk:
- Mengambil daftar user hotspot.
- Membuat dan memperbarui akun.
- Menghapus akun.
- Mengatur batas durasi.
- Mengambil sesi aktif.
- Memutus sesi.
- Menangani error koneksi dan respons API.
Nama folder dan controller di atas merupakan usulan struktur, bukan ketentuan dari dokumen proyek.
10. Keputusan yang Perlu Dikonfirmasi
Sebelum migration database dibuat, kelompok perlu menetapkan:
1. PostgreSQL atau MySQL.
2. Apakah hotspot_user_records benar-benar dibutuhkan atau aplikasi akan sepenuhnya membaca/menulis akun langsung ke MikroTik.
3. Mekanisme durasi yang akan dipakai pada MikroTik.
4. Apakah log aktivitas perlu menyimpan detail tambahan, misalnya ringkasan perubahan sebelum dan sesudah.
Rekomendasi untuk target dua hari: mulai dengan admins dan admin_action_logs. Tambahkan hotspot_user_records hanya jika memang diperlukan untuk metadata atau sinkronisasi aplikasi. Jangan menyimpan sesi aktif sebagai data permanen sebelum ada kebutuhan yang jelas.
11. Pembagian Tanggung Jawab TKJ dan RPL
Pengembangan sistem dilakukan oleh dua tim, yaitu TKJ dan RPL. Keduanya memiliki tanggung jawab berbeda tetapi saling terhubung dalam proses integrasi MikroTik dengan aplikasi Laravel.
11.1 Tanggung Jawab TKJ: Konfigurasi MikroTik
TKJ bertanggung jawab menyiapkan perangkat MikroTik dan jaringan agar dapat diakses oleh aplikasi Laravel melalui MikroTik API.

Tugas TKJ:
1. Mengonfigurasi RouterBoard dan jaringan hotspot.
2. Mengaktifkan layanan MikroTik API.
3. Membuat akun khusus untuk akses API.
4. Menentukan alamat IP dan port API.
5. Mengatur firewall agar akses API dibatasi hanya untuk server Laravel.
6. Mengatur hotspot user, profile, dan ketentuan durasi akses pada MikroTik.
7. Memastikan server Debian dapat terhubung ke MikroTik.
8. Membantu pengujian koneksi API bersama tim RPL.
11.2 Tanggung Jawab RPL: Pengembangan Integrasi Laravel
RPL bertanggung jawab mengembangkan aplikasi web Laravel dan membuat backend yang berkomunikasi dengan MikroTik API.

Tugas RPL:
1. Membuat aplikasi web admin menggunakan Laravel.
2. Membuat autentikasi administrator.
3. Membuat dashboard untuk menampilkan informasi hotspot.
4. Membuat MikrotikService.php pada folder app/Services/.
5. Membuat fungsi untuk mengambil daftar akun hotspot dari MikroTik.
6. Membuat fungsi untuk menambah, mengubah, dan menghapus akun hotspot melalui API.
7. Membuat fungsi untuk mengambil daftar sesi pengguna aktif.
8. Membuat fungsi untuk memutus sesi pengguna.
9. Menghubungkan hasil API ke halaman dashboard.
10. Menangani kegagalan koneksi dan mencatat hasil tindakan administrator.
11.3 Alur Komunikasi Sistem
Alur komunikasi antara perangkat MikroTik dan aplikasi Laravel adalah sebagai berikut:
1. TKJ mengonfigurasi MikroTik API dan menyiapkan akses dari server.
2. RPL menyimpan konfigurasi koneksi pada file .env dan config/mikrotik.php.
3. Admin mengakses aplikasi Laravel melalui browser.
4. Controller Laravel menerima permintaan dari halaman admin.
5. Controller memanggil MikrotikService.
6. MikrotikService mengirim permintaan ke MikroTik melalui API.
7. MikroTik mengirimkan respons berupa data atau hasil tindakan.
8. Laravel memproses respons dan menampilkan hasilnya kepada admin.
9. Tindakan penting dicatat pada tabel admin_action_logs.
11.4 Struktur Integrasi pada Laravel
Contoh struktur file untuk integrasi MikroTik API:
app/
├── Models/
│   ├── Admin.php
│   ├── HotspotUserRecord.php
│   └── AdminActionLog.php
│
├── Services/
│   └── MikrotikService.php
│
└── Http/
    └── Controllers/
        ├── DashboardController.php
        ├── HotspotUserController.php
        └── ActiveSessionController.php

config/
└── mikrotik.php

routes/
└── web.php

.env
MikrotikService.php bertanggung jawab menangani komunikasi dengan MikroTik API, antara lain:
- Mengambil daftar user hotspot.
- Menambahkan akun hotspot.
- Memperbarui akun hotspot.
- Menghapus akun hotspot.
- Mengatur batas durasi akses.
- Mengambil daftar sesi aktif.
- Memutus sesi pengguna.
- Menangani error koneksi dan respons API.
File .env digunakan untuk menyimpan host, username, password, dan port API. Kredensial tersebut hanya boleh digunakan oleh backend Laravel dan tidak boleh dikirim ke browser atau disimpan dalam tabel log.
11.5 Tabel Pembagian Tugas
Pekerjaan	TKJ	RPL
Konfigurasi RouterBoard	Utama	
Konfigurasi jaringan hotspot	Utama	
Aktivasi dan pengamanan MikroTik API	Utama	
Pembuatan akun akses API pada MikroTik	Utama	
Pengembangan aplikasi Laravel		Utama
Pembuatan database aplikasi		Utama
Pembuatan MikrotikService.php		Utama
Integrasi API ke Laravel		Utama
Dashboard dan fitur manajemen admin		Utama
Pengujian koneksi MikroTik-Laravel	Bersama	Bersama
Pengujian sistem keseluruhan	Bersama	Bersama


11.6 Batas Tanggung Jawab dan Keamanan
- TKJ menyiapkan layanan API dan akses jaringan pada MikroTik.
- RPL menggunakan layanan API tersebut dari backend Laravel.
- RPL tidak perlu membuat API RouterOS sendiri. RPL membuat kode integrasi yang menjadi klien MikroTik API.
- Kredensial MikroTik tidak boleh ditulis di JavaScript, Blade, atau kode frontend.
- Akses API tidak boleh dibuka untuk publik. Batasi sumber koneksi ke server Laravel.
- Data akun hotspot dan sesi aktif tetap mengacu pada MikroTik sebagai sumber utama.
12. Keputusan Implementasi yang Perlu Dikonfirmasi
Sebelum migration database dan integrasi API dibuat, kelompok perlu menetapkan:
1. Database yang digunakan, PostgreSQL atau MySQL.
2. Apakah tabel hotspot_user_records diperlukan untuk metadata dan sinkronisasi.
3. Mekanisme durasi akses yang akan digunakan pada MikroTik.
4. Informasi koneksi MikroTik yang disiapkan oleh TKJ, seperti alamat IP, port, dan akun API.
5. Alamat IP server Laravel yang akan diizinkan mengakses MikroTik API.
Rekomendasi untuk target proyek dua hari: mulai dengan tabel admins dan admin_action_logs. Tambahkan hotspot_user_records hanya jika memang diperlukan untuk metadata atau sinkronisasi aplikasi. Integrasi API dikerjakan setelah TKJ menyiapkan akses MikroTik dan server Laravel dapat menjangkaunya.
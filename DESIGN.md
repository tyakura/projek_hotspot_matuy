# DESIGN SYSTEM
# SMART HOTSPOT MANAGEMENT SYSTEM

**Versi:** 1.0  
**Platform:** Web Administrator + Captive Portal  
**Arah visual:** Modern, clean, professional, technology-focused  
**Referensi:** Dua palet biru yang diberikan dan referensi UI aplikasi Taxi sebagai inspirasi pola layout, onboarding, form, navigasi, dan feedback.

---

## 1. Design Direction

Smart Hotspot Management System menggunakan visual yang modern dan profesional dengan dominasi warna biru. Desain harus terasa tepercaya, mudah dipahami, dan cocok untuk dashboard pengelolaan jaringan.

### Prinsip desain

1. **Clarity first** — informasi penting seperti pengguna aktif, status koneksi, dan durasi harus mudah ditemukan.
2. **Data-focused** — dashboard mengutamakan angka, tabel, status, dan informasi sesi.
3. **Consistent** — komponen, warna, jarak, dan interaksi digunakan secara konsisten.
4. **Responsive** — dashboard dapat digunakan di desktop dan tablet; halaman captive portal dirancang mobile-first.
5. **Action feedback** — setiap aksi admin memberikan status berhasil, gagal, atau sedang diproses.

### Penggunaan referensi

- Palet biru pertama dan kedua menjadi dasar warna produk.
- Referensi aplikasi Taxi digunakan untuk mempelajari struktur layar, onboarding, form login, input dengan state, tombol utama, notifikasi, dan navigasi bawah.
- Warna kuning pada aplikasi Taxi **tidak** diadopsi sebagai warna utama karena identitas visual proyek ini menggunakan palet biru.
- UI admin tidak perlu meniru tampilan aplikasi transportasi. Informasi dashboard harus lebih padat dan terstruktur sesuai kebutuhan monitoring jaringan.

---

## 2. Color System

### 2.1 Brand colors

Warna berikut diambil dari dua gambar palet yang diberikan.

| Token | Hex | Peran |
|---|---|---|
| `brand-950` | `#121A2D` | Navy sangat gelap, sidebar dan area gelap |
| `brand-900` | `#173360` | Primary dark, heading/elemen penting |
| `brand-800` | `#2A4966` | Secondary navy, panel gelap |
| `brand-700` | `#0055A2` | Primary action |
| `brand-500` | `#4D92A6` | Teal blue, elemen pendukung |
| `brand-400` | `#3DC2EA` | Accent cyan |
| `brand-200` | `#91E2F2` | Highlight lembut |
| `brand-100` | `#C9ECE0` | Mint tint dari palet pertama |

### 2.2 Semantic colors

Warna status dipakai secara konsisten dan tidak menggantikan warna brand.

| Token | Hex | Penggunaan |
|---|---|---|
| `success-600` | `#16845B` | Berhasil, online, aktif |
| `success-100` | `#DDF5EA` | Latar status berhasil |
| `warning-600` | `#B7791F` | Perhatian, durasi hampir habis |
| `warning-100` | `#FFF2D6` | Latar status peringatan |
| `danger-600` | `#C03945` | Gagal, disconnect, error |
| `danger-100` | `#FCE7E8` | Latar status error |
| `info-600` | `#1769AA` | Informasi |
| `info-100` | `#E4F3FC` | Latar informasi |

### 2.3 Neutral colors

| Token | Hex | Penggunaan |
|---|---|---|
| `neutral-950` | `#111827` | Teks utama |
| `neutral-700` | `#374151` | Teks sekunder |
| `neutral-500` | `#6B7280` | Teks muted |
| `neutral-300` | `#D1D5DB` | Border |
| `neutral-200` | `#E5E7EB` | Divider |
| `neutral-100` | `#F3F6FA` | Background halaman |
| `neutral-50` | `#F8FAFC` | Surface lembut |
| `white` | `#FFFFFF` | Card dan surface utama |

### 2.4 Color usage

- Primary button: `brand-700` dengan teks putih.
- Sidebar: `brand-950` atau `brand-900`.
- Active navigation: `brand-800`, dengan indikator `brand-400`.
- Link dan focus ring: `brand-700`.
- Accent dan grafik: `brand-400` atau `brand-500`.
- Page background: `neutral-100`.
- Card background: `white`.
- Status koneksi harus menggunakan semantic colors dan tetap disertai label teks atau ikon.

Jangan menggunakan cyan sebagai teks kecil di atas putih. Gunakan `brand-700` atau `brand-900` untuk teks agar tetap terbaca.

---

## 3. Typography

**Font utama:** Inter  
**Fallback:** system-ui, sans-serif

| Style | Ukuran | Weight | Line height | Penggunaan |
|---|---:|---:|---:|---|
| Display | 32 px | 700 | 40 px | Angka utama dashboard |
| H1 | 28 px | 700 | 36 px | Judul halaman |
| H2 | 22 px | 600 | 30 px | Judul section |
| H3 | 18 px | 600 | 26 px | Judul card |
| Body | 14 px | 400 | 22 px | Teks utama |
| Body small | 13 px | 400 | 20 px | Deskripsi dan tabel |
| Label | 12 px | 500 | 16 px | Label input dan metadata |
| Button | 14 px | 600 | 20 px | Teks tombol |

### Aturan tipografi

- Gunakan sentence case untuk judul dan label.
- Hindari terlalu banyak font weight dalam satu halaman.
- Angka statistik boleh menggunakan ukuran besar dan `font-variant-numeric: tabular-nums`.
- Teks bantuan dan error harus tetap terbaca, minimal 12–13 px.

---

## 4. Spacing, Radius, dan Elevation

### 4.1 Spacing scale

Gunakan kelipatan 4 px.

| Token | Nilai |
|---|---:|
| `space-1` | 4 px |
| `space-2` | 8 px |
| `space-3` | 12 px |
| `space-4` | 16 px |
| `space-5` | 20 px |
| `space-6` | 24 px |
| `space-8` | 32 px |
| `space-10` | 40 px |
| `space-12` | 48 px |
| `space-16` | 64 px |

### 4.2 Border radius

| Token | Nilai | Penggunaan |
|---|---:|---|
| `radius-sm` | 6 px | Badge kecil |
| `radius-md` | 10 px | Input dan tombol |
| `radius-lg` | 14 px | Card |
| `radius-xl` | 20 px | Panel besar |
| `radius-full` | 999 px | Avatar dan pill |

### 4.3 Shadow

- `shadow-sm`: border/shadow sangat halus untuk card.
- `shadow-md`: dropdown dan popover.
- `shadow-lg`: modal atau dialog di atas halaman.

Utamakan border tipis dibanding shadow yang terlalu kuat.

---

## 5. Layout System

### 5.1 Admin dashboard

Target utama adalah desktop, dengan dukungan tablet dan mobile.

**Desktop**
- Sidebar kiri: 248 px.
- Topbar: tinggi 64–72 px.
- Konten utama: padding 24–32 px.
- Lebar konten mengikuti viewport, dengan jarak antar-card 16–24 px.
- Tabel pengguna aktif menjadi komponen utama halaman monitoring.

**Tablet**
- Sidebar dapat diperkecil menjadi icon rail atau dibuka melalui tombol menu.
- Statistik menggunakan grid dua kolom.
- Tabel boleh memiliki horizontal scroll terkontrol.

**Mobile**
- Sidebar berubah menjadi drawer.
- Statistik satu atau dua kolom sesuai lebar layar.
- Tabel menampilkan kolom terpenting atau berubah menjadi list/card.
- Aksi utama tetap mudah dijangkau.

### 5.2 Captive portal

Captive portal dirancang **mobile-first** karena pengguna umumnya membukanya dari ponsel setelah tersambung ke Wi-Fi.

- Satu kolom dengan lebar konten maksimal sekitar 420 px.
- Logo/nama jaringan berada di bagian atas.
- Form login berada di tengah card.
- Tombol login lebar penuh.
- Pesan error ditampilkan dekat field yang bermasalah.
- Halaman status menampilkan status koneksi, username, IP, uptime, dan informasi lain jika tersedia.
- Hindari elemen dekoratif yang mengganggu proses login.

---

## 6. Iconography

**Rekomendasi:** Lucide Icons.

Aturan:
- Gunakan outline icon dengan stroke konsisten.
- Ukuran 16 px untuk tabel dan input.
- Ukuran 20 px untuk navigasi dan tombol.
- Ukuran 24 px untuk empty state atau ilustrasi kecil.
- Hindari mencampur icon outline dan filled tanpa alasan.
- Icon harus didampingi label untuk aksi penting.

Icon yang disarankan:
- Dashboard: `layout-dashboard`
- Pengguna: `users`
- Sesi aktif: `wifi`
- Akun hotspot: `user-round`
- Durasi: `clock`
- Disconnect: `wifi-off`
- Pengaturan: `settings`
- Log aktivitas: `history`
- Berhasil: `check-circle`
- Error: `alert-circle`

---

## 7. Component Library

### 7.1 Buttons

| Variant | Tampilan | Penggunaan |
|---|---|---|
| Primary | Background `brand-700`, teks putih | Simpan, Login, Buat akun |
| Secondary | Background putih, border neutral | Batal, Kembali |
| Tertiary/Ghost | Transparan | Aksi ringan |
| Danger | Background `danger-600`, teks putih | Hapus, Disconnect |
| Icon button | Ikon dalam area klik | Refresh, menu, detail |

Ukuran:
- Small: tinggi 32 px.
- Medium: tinggi 40 px.
- Large: tinggi 48 px.

State:
- Default, hover, focus, active, disabled, loading.
- Tombol loading tidak boleh memicu pengiriman berulang.
- Aksi destruktif harus menggunakan konfirmasi.

### 7.2 Text fields

Anatomi:
- Label.
- Input.
- Leading/trailing icon bila dibutuhkan.
- Helper text atau error text.

Ukuran standar:
- Tinggi 44 px.
- Padding horizontal 12 px.
- Radius 10 px.
- Border 1 px.

State:
- Default.
- Focus.
- Filled.
- Error.
- Disabled.

Field password menyediakan tombol tampil/sembunyikan password. Jangan menampilkan password secara default.

### 7.3 Cards

- Background putih.
- Border `neutral-200`.
- Radius 14 px.
- Padding 20–24 px.
- Shadow ringan bila diperlukan.

Jenis card:
- Statistic card.
- Active session card.
- Chart card.
- Quick action card.
- Information card.

### 7.4 Status badges

| Status | Warna | Contoh label |
|---|---|---|
| Online/Active | Success | Aktif |
| Offline | Neutral | Offline |
| Warning | Warning | Hampir habis |
| Failed | Danger | Gagal |
| Syncing | Info | Sinkronisasi |

Jangan mengandalkan warna saja. Selalu tampilkan label status.

### 7.5 Data table

Kolom tabel pengguna aktif yang disarankan:
- Username.
- IP address.
- MAC address.
- Uptime.
- Upload/Download.
- Status.
- Aksi.

Aturan:
- Header tabel memiliki kontras yang jelas.
- Baris memiliki tinggi sekitar 52–60 px.
- Teks panjang dapat dipotong dengan tooltip atau detail view.
- Aksi disconnect menggunakan tombol danger atau menu aksi dengan dialog konfirmasi.
- Sediakan loading, empty, dan error state.

### 7.6 Modal/Dialog

Digunakan untuk:
- Konfirmasi disconnect.
- Konfirmasi hapus akun.
- Form tambah/edit akun jika ruang halaman terbatas.

Dialog konfirmasi harus menyebut tindakan dan targetnya secara jelas.

Contoh:
**Putuskan koneksi pengguna?**  
Pengguna `username` akan dikeluarkan dari sesi hotspot aktif.

Tombol: `Batal` dan `Putuskan koneksi`.

### 7.7 Toast/Notification

- Success: tindakan berhasil.
- Error: tindakan gagal.
- Warning: perhatian dibutuhkan.
- Info: informasi tambahan.

Notifikasi harus singkat dan menjelaskan hasil tindakan. Untuk error API, berikan pesan yang membantu tanpa membocorkan kredensial atau detail sensitif.

### 7.8 Empty state

Contoh saat tidak ada pengguna aktif:
- Ikon Wi-Fi.
- Judul: `Belum ada pengguna aktif`.
- Deskripsi: `Pengguna yang berhasil terhubung akan muncul di sini.`

### 7.9 Loading state

Gunakan skeleton untuk card dan tabel ketika data sedang dimuat. Untuk aksi tombol, gunakan spinner kecil dan label proses.

### 7.10 Pagination dan filter

- Search berdasarkan username atau IP jika data tersedia.
- Filter status jika diperlukan.
- Pagination untuk daftar akun yang panjang.
- Tombol refresh untuk mengambil data terbaru dari MikroTik.

---

## 8. Screen Specifications

### 8.1 Admin Login

Elemen:
- Logo/nama sistem.
- Heading `Masuk ke Dashboard`.
- Input email/username.
- Input password.
- Tombol `Masuk`.
- Pesan validasi.
- Informasi singkat bahwa halaman ini khusus administrator.

Jangan mencampur login admin dengan login captive portal.

### 8.2 Dashboard

Susunan:
1. Topbar dengan judul halaman dan identitas admin.
2. Ringkasan statistik.
3. Grafik penggunaan jaringan jika data yang dibutuhkan tersedia.
4. Tabel pengguna aktif.
5. Status koneksi ke MikroTik dan waktu pembaruan data.

Statistik yang disarankan:
- Total akun hotspot.
- Pengguna aktif saat ini.
- Total upload.
- Total download.

Tampilkan hanya statistik yang dapat dihitung dari data aktual. Jika suatu data tidak tersedia, jangan menampilkan angka rekaan.

### 8.3 Active Users

Elemen:
- Judul `Pengguna Aktif`.
- Search.
- Tombol refresh.
- Tabel sesi aktif.
- Detail sesi.
- Aksi disconnect.

### 8.4 Hotspot Accounts

Elemen:
- Judul `Akun Hotspot`.
- Tombol `Tambah Akun`.
- Search username.
- Tabel akun.
- Form tambah/edit.
- Pengaturan profile dan batas durasi sesuai dukungan konfigurasi MikroTik.

### 8.5 User Captive Portal Login

Elemen:
- Nama jaringan atau identitas kelompok.
- Heading `Login Hotspot`.
- Input username.
- Input password.
- Tombol `Hubungkan`.
- Pesan kesalahan login.
- Bantuan singkat jika pengguna tidak dapat masuk.

### 8.6 User Connection Status

Elemen:
- Status koneksi.
- Username.
- IP address.
- MAC address jika boleh ditampilkan.
- Uptime.
- Sisa waktu jika tersedia.
- Penggunaan data jika tersedia.
- Tombol logout jika alur MikroTik mendukungnya.

---

## 9. Interaction Patterns

### Form
- Validasi dilakukan di frontend untuk kenyamanan dan backend untuk keamanan.
- Error ditampilkan dekat field.
- Setelah submit, tombol menunjukkan loading.
- Jika gagal, input yang sudah diisi tidak hilang tanpa alasan.

### Disconnect
1. Admin memilih pengguna.
2. Sistem menampilkan dialog konfirmasi.
3. Admin mengonfirmasi.
4. Backend mengirim perintah ke MikroTik.
5. Sistem memeriksa ulang sesi.
6. Toast menampilkan hasil.

### CRUD akun
- Setelah create/update/delete, backend harus memastikan hasil pada MikroTik.
- UI menampilkan keberhasilan hanya setelah menerima hasil yang sesuai.
- Jika API gagal, tampilkan error dan jangan mengklaim data telah berubah.

### Refresh data
- Tampilkan waktu terakhir data berhasil diperbarui.
- Saat API gagal, beri tanda bahwa data tidak dapat diperbarui.
- Jangan menyamarkan data lama sebagai data real-time.

---

## 10. Accessibility

- Pastikan kontras teks dan background memadai.
- Semua input memiliki label.
- Semua tombol dapat digunakan dengan keyboard.
- Focus state terlihat jelas.
- Status tidak dibedakan hanya dengan warna.
- Ukuran area klik idealnya minimal 40–44 px.
- Gunakan heading secara berurutan.
- Hindari teks terlalu kecil pada informasi penting.

---

## 11. Responsive Breakpoints

Breakpoint rekomendasi:

| Nama | Lebar |
|---|---:|
| Mobile | < 640 px |
| Tablet | 640–1023 px |
| Desktop | 1024–1279 px |
| Wide desktop | ≥ 1280 px |

Gunakan breakpoint sebagai panduan, bukan batas kaku. Komponen harus menyesuaikan ruang yang tersedia.

---

## 12. Tailwind CSS Token Starter

Contoh token warna untuk dikonfigurasi ke Tailwind CSS:

```js
// tailwind.config.js
export default {
  theme: {
    extend: {
      colors: {
        brand: {
          950: "#121A2D",
          900: "#173360",
          800: "#2A4966",
          700: "#0055A2",
          500: "#4D92A6",
          400: "#3DC2EA",
          200: "#91E2F2",
          100: "#C9ECE0",
        },
        success: {
          600: "#16845B",
          100: "#DDF5EA",
        },
        warning: {
          600: "#B7791F",
          100: "#FFF2D6",
        },
        danger: {
          600: "#C03945",
          100: "#FCE7E8",
        },
        info: {
          600: "#1769AA",
          100: "#E4F3FC",
        },
      },
      fontFamily: {
        sans: ["Inter", "system-ui", "sans-serif"],
      },
      borderRadius: {
        md: "10px",
        lg: "14px",
        xl: "20px",
      },
    },
  },
};
```

Jika proyek menggunakan Laravel dengan Vite dan Tailwind versi terbaru, sesuaikan cara deklarasi theme dengan versi Tailwind yang terpasang. Snippet ini adalah token awal, bukan konfigurasi universal untuk semua versi.

---

## 13. Design QA Checklist

### Visual
- [ ] Warna brand digunakan konsisten.
- [ ] Typography dan hierarchy jelas.
- [ ] Spacing konsisten mengikuti skala.
- [ ] Komponen menggunakan radius dan border yang seragam.
- [ ] Icon berasal dari satu keluarga icon.

### Functionality
- [ ] Semua tombol memiliki aksi yang jelas.
- [ ] Semua form memiliki validasi.
- [ ] Loading, empty, success, dan error state tersedia.
- [ ] Aksi destruktif memiliki konfirmasi.
- [ ] Data dashboard berasal dari MikroTik.

### Responsive
- [ ] Admin dashboard nyaman di desktop.
- [ ] Layout tetap dapat digunakan di tablet.
- [ ] Captive portal nyaman di ponsel.
- [ ] Tabel tidak merusak layout layar kecil.

### Accessibility
- [ ] Kontras memadai.
- [ ] Label input tersedia.
- [ ] Focus state terlihat.
- [ ] Status memiliki teks selain warna.

---

## 14. Design System Summary

Identitas visual Smart Hotspot Management System:

- **Primary:** `#0055A2`
- **Dark navy:** `#121A2D`
- **Secondary navy:** `#173360`
- **Accent cyan:** `#3DC2EA`
- **Soft cyan:** `#91E2F2`
- **Mint tint:** `#C9ECE0`
- **Font:** Inter
- **Icon:** Lucide
- **Radius utama:** 10–14 px
- **Admin layout:** sidebar + topbar + dashboard cards + data table
- **Captive portal:** mobile-first, satu kolom, form sederhana
- **Visual character:** clean, reliable, modern, data-focused
